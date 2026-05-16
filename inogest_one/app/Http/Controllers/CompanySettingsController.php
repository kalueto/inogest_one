<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Traits\ResolvesCompanyContext;

class CompanySettingsController extends Controller
{
    use ResolvesCompanyContext;
    /**
     * Exibir o painel de configurações da empresa
     */
    public function edit(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        $company = \App\Models\Company::find($companyId);

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'Nenhuma empresa selecionada ou associada.');
        }
        
        // Determinar se tem plano premium (Prata, Ouro, Diamante) para desbloquear Branding
        $premiumPlans = ['Prata', 'Ouro', 'Diamante', 'Pro', 'Premium'];
        $hasPremiumBranding = in_array(ucfirst($company->plan_name ?? ''), $premiumPlans) || ($company->plan_name ?? '') == 'Premium' || auth()->user()->role === 'super_admin';

        return view('company.settings', compact('company', 'hasPremiumBranding'));
    }

    /**
     * Atualizar os dados da empresa e branding (se elegível)
     */
    public function update(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        $company = \App\Models\Company::find($companyId);

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'Nenhuma empresa selecionada ou associada.');
        }
        
        $premiumPlans = ['Prata', 'Ouro', 'Diamante', 'Pro', 'Premium'];
        $hasPremiumBranding = in_array(ucfirst($company->plan_name ?? ''), $premiumPlans) || ($company->plan_name ?? '') == 'Premium' || auth()->user()->role === 'super_admin';

        // Validação Base
        $rules = [
            'name' => 'required|string|max:255',
            'nif' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
        ];

        // Validação Premium (Logo e Cores)
        if ($hasPremiumBranding) {
            $rules['logo'] = 'nullable|file|max:2048'; // Validado manualmente para contornar a falta do php_fileinfo
            $rules['primary_color'] = 'nullable|string|size:7'; // formato #RRGGBB
            $rules['secondary_color'] = 'nullable|string|size:7';
        }

        $validated = $request->validate($rules);

        // Atualizar dados básicos
        $company->name = $validated['name'];
        $company->nif = $validated['nif'] ?? null;
        $company->phone = $validated['phone'] ?? null;
        $company->email = $validated['email'] ?? null;
        $company->address = $validated['address'] ?? null;

        // Atualizar Branding apenas se tiver plano Premium
        if ($hasPremiumBranding) {
            
            // Upload de Logo
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                
                // Validação manual da extensão
                $ext = strtolower($file->getClientOriginalExtension());
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'svg'])) {
                    return redirect()->back()->withErrors(['logo' => 'A imagem deve ser num formato válido: JPG, JPEG, PNG ou SVG.'])->withInput();
                }

                // Apagar logo antigo se existir (sem usar Flysystem para evitar finfo)
                if ($company->logo) {
                    $oldPath = storage_path('app/public/' . $company->logo);
                    if (file_exists($oldPath) && is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                
                $filename = 'logo_' . $company->id . '_' . time() . '.' . $ext;
                $destinationPath = storage_path('app/public/logos');
                
                // Criar diretório se não existir
                if (!file_exists($destinationPath)) {
                    @mkdir($destinationPath, 0755, true);
                }
                
                // Guardar movendo diretamente o ficheiro (contorna o Flysystem)
                $file->move($destinationPath, $filename);
                $company->logo = 'logos/' . $filename;
            }

            // Atualizar Cores JSON
            $settings = $company->settings ?? [];
            if ($request->has('primary_color')) {
                $settings['primary_color'] = $request->input('primary_color');
            }
            if ($request->has('secondary_color')) {
                $settings['secondary_color'] = $request->input('secondary_color');
            }
            $company->settings = $settings;
        }

        $company->save();

        return redirect()->back()->with('success', 'Perfil e configurações da empresa atualizados com sucesso!');
    }
}
