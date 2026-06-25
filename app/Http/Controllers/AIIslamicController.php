<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class AIIslamicController extends Controller
{
    public function index()
    {
        return view('ai-islamic.index');
    }

    public function chat(Request $request)
    {
        try {
            $client = new Client();
            $message = $request->input('message', '');
            $images = [];

            // 1. Cek jika ada file yang diunggah
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                // Mengonversi gambar ke base64 agar bisa dibaca oleh model Ollama
                $imageData = base64_encode(file_get_contents($file->getRealPath()));
                $images = [$imageData];
            }

            // 2. Tentukan model (Gunakan 'llava' jika ada gambar, jika tidak gunakan 'llama3.1:8b')
            $model = !empty($images) ? 'llava' : 'llama3.1:8b';

            // 3. Kirim permintaan ke Ollama
            $response = $client->post(
                'http://127.0.0.1:11434/api/generate',
                [
                    'json' => [
                        'model' => $model,
                        'prompt' => "Kamu adalah asisten AI Islamic yang ramah dan bijak. " .
                            ($message ? "Pertanyaan: " . $message : "Jelaskan gambar ini dari sudut pandang Islam."),
                        'images' => $images, // Mengirim data gambar jika ada
                        'stream' => false
                    ]
                ]
            );

            $result = json_decode($response->getBody(), true);

            return response()->json([
                'reply' => $result['response'] ?? 'Maaf, AI tidak memberikan respon.'
            ]);
        } catch (\Exception $e) {
            // Log error untuk mempermudah debugging
            Log::error('AI Error: ' . $e->getMessage());

            return response()->json([
                'reply' => 'Maaf, saat ini AI sedang tidak dapat diakses atau terjadi kesalahan sistem.'
            ]);
        }
    }
}
