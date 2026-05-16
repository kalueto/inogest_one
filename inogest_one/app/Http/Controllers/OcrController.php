<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OcrService;

class OcrController extends Controller
{
    public function index()
    {
        return view('ocr.index');
    }

    public function process(Request $request, OcrService $service)
    {
        $request->validate(['invoice' => 'required|image|max:4096']);

        // Salva temporariamente
        $path = $request->file('invoice')->store('temp_ocr');
        
        // Processa com o Service que criamos
        $data = $service->processInvoice(storage_path('app/' . $path));

        return view('ocr.index', ['data' => $data, 'image' => $path]);
    }
}