<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CompanyService;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    protected CompanyService $service;

    public function __construct(CompanyService $service)
    {
        $this->service = $service;
    }

    public function create()
    {
        return view('onboarding.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company.name' => ['required', 'string', 'max:255'],
            'company.slug' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:companies,slug'],
            'admin.name'   => ['required', 'string', 'max:255'],
            'admin.email'  => ['required', 'email', 'max:255', 'unique:users,email'],
            'admin.password' => ['required', 'confirmed', 'min:8'],
        ]);

        $companyPayload = [
            'name' => $data['company']['name'],
            'slug' => $data['company']['slug'],
        ];

        $adminPayload = [
            'name' => $data['admin']['name'],
            'email' => $data['admin']['email'],
            'password' => $data['admin']['password'],
        ];

        $result = $this->service->createCompanyWithAdmin($companyPayload, $adminPayload);

        // Login the created admin
        auth()->login($result['admin']);

        return redirect()->route('dashboard');
    }
}
