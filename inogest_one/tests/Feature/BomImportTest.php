<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use App\Models\Product;
use App\Models\BillOfMaterials;
use App\Imports\BomImport;
use App\Services\BomValidationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class BomImportTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;
    protected User $user;
    protected BomValidationService $validationService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->company = Company::factory()->create(['plan' => 'ouro']);
        $this->user = User::factory()->create([
            'company_id' => $this->company->id,
            'role' => 'admin',
        ]);
        
        $this->validationService = app(BomValidationService::class);
    }

    /** @test */
    public function it_imports_bom_from_csv()
    {
        Product::factory()->create([
            'company_id' => $this->company->id,
            'name' => 'Cenoura',
            'unit' => 'g',
            'unit_price' => 0.50,
        ]);
        
        Product::factory()->create([
            'company_id' => $this->company->id,
            'name' => 'Couve',
            'unit' => 'g',
            'unit_price' => 0.30,
        ]);
        
        $csv = "nome_do_prato,categoria,porcoes,ingrediente,quantidade,unidade,preco_unitario,preco_venda\n";
        $csv .= "Sopa de Legumes,Sopas,1,Cenoura,100,g,0.50,2.50\n";
        $csv .= "Sopa de Legumes,Sopas,1,Couve,50,g,0.30,2.50\n";
        
        $file = UploadedFile::fake()->createWithContent('bom.csv', $csv);
        
        Excel::import(
            new BomImport($this->company->id, $this->user->id),
            $file
        );
        
        $this->assertDatabaseHas('bill_of_materials', [
            'company_id' => $this->company->id,
            'name' => 'Sopa de Legumes',
            'category' => 'Sopas',
        ]);
        
        $bom = BillOfMaterials::where('name', 'Sopa de Legumes')->first();
        $this->assertEquals(2, $bom->items->count());
    }

    /** @test */
    public function it_normalizes_categories()
    {
        $csv = "nome_do_prato,categoria,porcoes,ingrediente,quantidade,unidade,preco_unitario,preco_venda\n";
        $csv .= "Teste,sopa,1,Ingrediente,100,g,1.00,5.00\n";
        
        $file = UploadedFile::fake()->createWithContent('bom.csv', $csv);
        
        Excel::import(
            new BomImport($this->company->id, $this->user->id),
            $file
        );
        
        $this->assertDatabaseHas('bill_of_materials', [
            'name' => 'Teste',
            'category' => 'Sopas',
        ]);
    }

    /** @test */
    public function it_normalizes_units()
    {
        $csv = "nome_do_prato,categoria,porcoes,ingrediente,quantidade,unidade,preco_unitario,preco_venda\n";
        $csv .= "Teste,Outros,1,Ingrediente,100,gramas,1.00,5.00\n";
        
        $file = UploadedFile::fake()->createWithContent('bom.csv', $csv);
        
        Excel::import(
            new BomImport($this->company->id, $this->user->id),
            $file
        );
        
        $bom = BillOfMaterials::where('name', 'Teste')->first();
        $this->assertEquals('g', $bom->items->first()->unit);
    }

    /** @test */
    public function it_finds_products_with_fuzzy_matching()
    {
        Product::factory()->create([
            'company_id' => $this->company->id,
            'name' => 'Batata Inglesa',
            'unit' => 'kg',
        ]);
        
        $csv = "nome_do_prato,categoria,porcoes,ingrediente,quantidade,unidade,preco_unitario,preco_venda\n";
        $csv .= "Teste,Outros,1,Batata,1,kg,2.00,10.00\n";
        
        $file = UploadedFile::fake()->createWithContent('bom.csv', $csv);
        
        Excel::import(
            new BomImport($this->company->id, $this->user->id),
            $file
        );
        
        $bom = BillOfMaterials::where('name', 'Teste')->first();
        $this->assertNotNull($bom->items->first()->product_id);
    }

    /** @test */
    public function it_validates_missing_products()
    {
        $bom = BillOfMaterials::factory()->create([
            'company_id' => $this->company->id,
        ]);
        
        $bom->items()->create([
            'company_id' => $this->company->id,
            'product_id' => null,
            'product_name' => 'Ingrediente Inexistente',
            'quantity_used' => 100,
            'unit' => 'g',
            'unit_price' => 1.00,
        ]);
        
        $errors = $this->validationService->validate($bom);
        
        $this->assertCount(1, $errors);
        $this->assertEquals('missing_product', $errors[0]['type']);
    }

    /** @test */
    public function it_validates_unit_mismatch()
    {
        $product = Product::factory()->create([
            'company_id' => $this->company->id,
            'unit' => 'kg',
        ]);
        
        $bom = BillOfMaterials::factory()->create([
            'company_id' => $this->company->id,
        ]);
        
        $bom->items()->create([
            'company_id' => $this->company->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity_used' => 100,
            'unit' => 'g',
            'unit_price' => 1.00,
        ]);
        
        $errors = $this->validationService->validate($bom);
        
        $this->assertGreaterThan(0, count($errors));
        $this->assertEquals('unit_mismatch', $errors[0]['type']);
    }

    /** @test */
    public function it_validates_negative_margin()
    {
        $bom = BillOfMaterials::factory()->create([
            'company_id' => $this->company->id,
            'total_cost' => 10.00,
            'selling_price' => 8.00,
        ]);
        
        $errors = $this->validationService->validate($bom);
        
        $criticalErrors = collect($errors)->where('severity', 'critical');
        $this->assertGreaterThan(0, $criticalErrors->count());
    }

    /** @test */
    public function it_skips_duplicate_boms()
    {
        BillOfMaterials::factory()->create([
            'company_id' => $this->company->id,
            'name' => 'Sopa Existente',
        ]);
        
        $csv = "nome_do_prato,categoria,porcoes,ingrediente,quantidade,unidade,preco_unitario,preco_venda\n";
        $csv .= "Sopa Existente,Sopas,1,Ingrediente,100,g,1.00,5.00\n";
        
        $file = UploadedFile::fake()->createWithContent('bom.csv', $csv);
        
        $importer = new BomImport($this->company->id, $this->user->id);
        Excel::import($importer, $file);
        
        $this->assertEquals(1, $importer->getSkipped());
        $this->assertEquals(0, $importer->getImported());
    }

    /** @test */
    public function it_parses_decimal_with_comma()
    {
        $csv = "nome_do_prato,categoria,porcoes,ingrediente,quantidade,unidade,preco_unitario,preco_venda\n";
        $csv .= "Teste,Outros,1,Ingrediente,\"1,5\",kg,\"2,50\",\"10,00\"\n";
        
        $file = UploadedFile::fake()->createWithContent('bom.csv', $csv);
        
        Excel::import(
            new BomImport($this->company->id, $this->user->id),
            $file
        );
        
        $bom = BillOfMaterials::where('name', 'Teste')->first();
        $this->assertEquals(1.5, $bom->items->first()->quantity_used);
        $this->assertEquals(10.00, $bom->selling_price);
    }
}
