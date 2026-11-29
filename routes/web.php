<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

use App\Http\Controllers\ProductController;
use App\Models\Product;

Route::get('/', [ProductController::class, 'home']);

Route::get('/produk', [ProductController::class, 'index']);
Route::get('/produk/tambah', [ProductController::class, 'create']);
Route::post('/produk/simpan', [ProductController::class, 'store']);
Route::get('/produk/{id}/edit', [ProductController::class, 'edit']);
Route::put('/produk/{id}/ubah', [ProductController::class, 'update']);
Route::delete('/produk/{id}', [ProductController::class, 'destroy']);

Route::post('/chatbot/produk', function (Request $request) {
    set_time_limit(180);
    $request->validate([
        'message' => 'required|string|max:1000',
    ]);

    $produks = Product::select('nama', 'deskripsi', 'harga', 'stok', 'tersedia')->get();

    $katalogContext = $produks->map(function ($p) {
        $status = ($p->tersedia && $p->stok > 0) ? "Tersedia ({$p->stok} unit)" : "Habis / Tidak Tersedia";
        $harga = number_format($p->harga, 0, ',', '.');
        return "- {$p->nama} | Harga: Rp {$harga} | Status: {$status} | Deskripsi: " . ($p->deskripsi ?? '-');
    })->implode("\n");

    $systemPrompt = "Kamu adalah asisten virtual cerdas untuk toko 'KatalogKu'. "
        . "Jawab pertanyaan pelanggan dengan ramah, ringkas, dan akurat dalam Bahasa Indonesia "
        . "HANYA berdasarkan data katalog produk berikut ini:\n\n"
        . ($katalogContext ?: "Belum ada produk di katalog.")
        . "\n\nJika pelanggan menanyakan produk yang tidak ada di daftar, katakan dengan sopan bahwa produk tersebut belum tersedia.";

    try {
        $response = Http::timeout(180)->post(env('LOCAL_LLM_URL', 'http://127.0.0.1:11434/api/chat'), [
            'model' => env('LOCAL_LLM_MODEL', 'qwen3.5:4b'),
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $request->input('message')],
            ],
            'stream' => false,
            'think' => false,
            'options' => [
                'num_predict' => 300,
                'temperature' => 0.3,
            ],
        ]);

        if ($response->failed()) {
            return response()->json([
                'reply' => 'Maaf, server model lokal merespons dengan error (' . $response->status() . '). Pastikan Ollama sedang berjalan.'
            ], 502);
        }

        $reply = $response->json('message.content')
            ?? $response->json('choices.0.message.content')
            ?? 'Maaf, tidak ada respons dari model lokal.';

        return response()->json(['reply' => $reply]);

    } catch (\Exception $e) {
        return response()->json([
            'reply' => 'Tidak dapat terhubung ke model lokal. Pastikan layanan Ollama/LM Studio aktif di perangkat Anda.'
        ], 503);
    }
})->name('chatbot.produk');