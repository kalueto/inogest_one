<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductYieldBase;
use Illuminate\Support\Str;

class ProductYieldsBaseSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // ========== CARNES BOVINAS ==========
            ['product_name' => 'Alcatra com osso',       'product_name_dosed' => 'Bife de Alcatra',    'category' => 'bovino',  'family' => 'carnes',      'default_yield' => 65.00, 'default_portion_grams' => 250, 'sort_order' => 10],
            ['product_name' => 'Alcatra sem osso',       'product_name_dosed' => 'Bife de Alcatra',    'category' => 'bovino',  'family' => 'carnes',      'default_yield' => 85.00, 'default_portion_grams' => 250, 'sort_order' => 20],
            ['product_name' => 'Picanha',                'product_name_dosed' => 'Bife de Picanha',    'category' => 'bovino',  'family' => 'carnes',      'default_yield' => 85.00, 'default_portion_grams' => 250, 'sort_order' => 30],
            ['product_name' => 'Filé Mignon',            'product_name_dosed' => 'Bife Filé Mignon',  'category' => 'bovino',  'family' => 'carnes',      'default_yield' => 90.00, 'default_portion_grams' => 200, 'sort_order' => 40],
            ['product_name' => 'Vazia',                  'product_name_dosed' => 'Bife de Vazia',      'category' => 'bovino',  'family' => 'carnes',      'default_yield' => 75.00, 'default_portion_grams' => 250, 'sort_order' => 50],
            ['product_name' => 'Lombo',                  'product_name_dosed' => 'Bife de Lombo',      'category' => 'bovino',  'family' => 'carnes',      'default_yield' => 80.00, 'default_portion_grams' => 250, 'sort_order' => 60],
            ['product_name' => 'Costela',                'product_name_dosed' => 'Costela (dose)',      'category' => 'bovino',  'family' => 'carnes',      'default_yield' => 50.00, 'default_portion_grams' => 300, 'sort_order' => 70],
            ['product_name' => 'Dobrada',                'product_name_dosed' => 'Dobrada (dose)',      'category' => 'bovino',  'family' => 'carnes',      'default_yield' => 95.00, 'default_portion_grams' => 150, 'sort_order' => 80],
            ['product_name' => 'Pojadouro',              'product_name_dosed' => 'Bife Pojadouro',     'category' => 'bovino',  'family' => 'carnes',      'default_yield' => 70.00, 'default_portion_grams' => 250, 'sort_order' => 90],

            // ========== CARNES SUÍNAS ==========
            ['product_name' => 'Costeleta de Lombo',     'product_name_dosed' => 'Costeleta Lombo',    'category' => 'suino',   'family' => 'carnes',      'default_yield' => 85.00, 'default_portion_grams' => 250, 'sort_order' => 100],
            ['product_name' => 'Costeleta de Cachaço',   'product_name_dosed' => 'Costeleta Cachaço',  'category' => 'suino',   'family' => 'carnes',      'default_yield' => 85.00, 'default_portion_grams' => 250, 'sort_order' => 110],
            ['product_name' => 'Entremeada',             'product_name_dosed' => 'Entremeada',         'category' => 'suino',   'family' => 'carnes',      'default_yield' => 80.00, 'default_portion_grams' => 250, 'sort_order' => 120],
            ['product_name' => 'Bifana',                 'product_name_dosed' => 'Bifinhos',           'category' => 'suino',   'family' => 'carnes',      'default_yield' => 90.00, 'default_portion_grams' => 200, 'sort_order' => 130],

            // ========== AVES ==========
            ['product_name' => 'Frango Inteiro',         'product_name_dosed' => 'Frango (dose)',       'category' => 'ave',     'family' => 'aves',        'default_yield' => 55.00, 'default_portion_grams' => 370, 'sort_order' => 140],
            ['product_name' => 'Coxa de Frango',         'product_name_dosed' => 'Coxa Frango',        'category' => 'ave',     'family' => 'aves',        'default_yield' => 70.00, 'default_portion_grams' => 200, 'sort_order' => 150],
            ['product_name' => 'Peito Frango com osso',  'product_name_dosed' => 'Peito Frango',       'category' => 'ave',     'family' => 'aves',        'default_yield' => 60.00, 'default_portion_grams' => 200, 'sort_order' => 160],
            ['product_name' => 'Peito Frango sem osso',  'product_name_dosed' => 'Peito Frango',       'category' => 'ave',     'family' => 'aves',        'default_yield' => 90.00, 'default_portion_grams' => 200, 'sort_order' => 170],
            ['product_name' => 'Moelas',                 'product_name_dosed' => 'Moelas',             'category' => 'ave',     'family' => 'aves',        'default_yield' => 95.00, 'default_portion_grams' => 200, 'sort_order' => 180],
            ['product_name' => 'Asinhas de Frango',      'product_name_dosed' => 'Asinhas',            'category' => 'ave',     'family' => 'aves',        'default_yield' => 90.00, 'default_portion_grams' => 200, 'sort_order' => 190],

            // ========== FRUTOS DO MAR ==========
            ['product_name' => 'Garopa inteira',         'product_name_dosed' => 'Posta de Garopa',    'category' => 'peixe',   'family' => 'frutos_mar',  'default_yield' => 65.00, 'default_portion_grams' => 250, 'sort_order' => 200],
            ['product_name' => 'Gambas',                 'product_name_dosed' => 'Gambas',             'category' => 'marisco', 'family' => 'frutos_mar',  'default_yield' => 95.00, 'default_portion_grams' => 100, 'sort_order' => 220],
            ['product_name' => 'Mexilhões',              'product_name_dosed' => 'Mexilhões',          'category' => 'marisco', 'family' => 'frutos_mar',  'default_yield' => 90.00, 'default_portion_grams' => 100, 'sort_order' => 230],
            ['product_name' => 'Chocos',                 'product_name_dosed' => 'Chocos',             'category' => 'marisco', 'family' => 'frutos_mar',  'default_yield' => 85.00, 'default_portion_grams' => 300, 'sort_order' => 240],

            // ========== LEGUMES E HORTALIÇAS ==========
            ['product_name' => 'Cebola',                 'product_name_dosed' => 'Cebola picada',      'category' => 'legume',  'family' => 'hortalicas',  'default_yield' => 85.00, 'default_portion_grams' => 0,   'sort_order' => 260],
            ['product_name' => 'Tomate',                 'product_name_dosed' => 'Tomate picado',      'category' => 'legume',  'family' => 'hortalicas',  'default_yield' => 90.00, 'default_portion_grams' => 0,   'sort_order' => 270],
            ['product_name' => 'Alface',                 'product_name_dosed' => 'Alface limpa',       'category' => 'verdura', 'family' => 'hortalicas',  'default_yield' => 75.00, 'default_portion_grams' => 0,   'sort_order' => 280],
            ['product_name' => 'Batata',                 'product_name_dosed' => 'Batata descascada',  'category' => 'legume',  'family' => 'hortalicas',  'default_yield' => 80.00, 'default_portion_grams' => 0,   'sort_order' => 290],
            ['product_name' => 'Cenoura',                'product_name_dosed' => 'Cenoura descascada', 'category' => 'legume',  'family' => 'hortalicas',  'default_yield' => 85.00, 'default_portion_grams' => 0,   'sort_order' => 300],
            ['product_name' => 'Couve',                  'product_name_dosed' => 'Couve picada',       'category' => 'verdura', 'family' => 'hortalicas',  'default_yield' => 70.00, 'default_portion_grams' => 0,   'sort_order' => 310],
        ];

        foreach ($products as $product) {
            ProductYieldBase::updateOrCreate(
                [
                    'product_name' => $product['product_name'],
                    'category'     => $product['category'],
                ],
                array_merge($product, [
                    'id'                       => (string) Str::uuid(),
                    'default_waste_percentage' => 0,
                    'unit'                     => 'kg',
                    'is_active'                => true,
                ])
            );
        }

        $this->command->info('✅ ProductYieldsBaseSeeder: ' . count($products) . ' produtos base inseridos/actualizados.');
    }
}
