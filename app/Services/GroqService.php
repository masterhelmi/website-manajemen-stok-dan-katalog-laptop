<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    protected string $apiKey;
    protected string $model;
    protected string $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key');
        $this->model = config('services.groq.model', 'llama-3.3-70b-versatile');
    }

    public function ask(string $message, array $history = [], string $context = 'public'): string
    {
        if (empty($this->apiKey)) {
            return 'Maaf, layanan AI sedang tidak tersedia. Silakan coba lagi nanti.';
        }

        $products = Product::with('category')
            ->available()
            ->where('stock', '>', 0)
            ->get();

        $systemPrompt = $this->buildSystemPrompt($products, $context);

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach ($history as $entry) {
            $messages[] = ['role' => 'user', 'content' => $entry['user']];
            if (!empty($entry['assistant'])) {
                $messages[] = ['role' => 'assistant', 'content' => $entry['assistant']];
            }
        }

        $messages[] = ['role' => 'user', 'content' => $message];

        try {
            $caPath = storage_path('cacert.pem');

            $http = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30);

            if (file_exists($caPath)) {
                $http = $http->withOptions(['verify' => $caPath]);
            } elseif (PHP_OS_FAMILY === 'Windows') {
                $http = $http->withOptions([
                    'curl' => [
                        CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA,
                    ],
                ]);
            }

            $response = $http->post($this->apiUrl, [
                'model' => $this->model,
                'messages' => $messages,
                'temperature' => 0.7,
                'max_tokens' => 1024,
            ]);

            if ($response->failed()) {
                Log::error('Groq API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return 'Maaf, terjadi kesalahan saat memproses permintaan. Silakan coba lagi.';
            }

            $data = $response->json();
            return $data['choices'][0]['message']['content'] ?? 'Maaf, tidak ada respons yang diterima.';

        } catch (\Exception $e) {
            Log::error('Groq API exception: ' . $e->getMessage());
            return 'Maaf, terjadi kesalahan koneksi. Silakan coba lagi nanti.';
        }
    }

    protected function buildSystemPrompt($products, string $context): string
    {
        $productList = $products->map(function ($p) {
            return [
                'id' => $p->id,
                'brand' => $p->brand,
                'model' => $p->model,
                'category' => $p->category?->name ?? 'Umum',
                'processor' => $p->processor,
                'ram' => $p->ram,
                'storage' => $p->storage,
                'display' => $p->display,
                'price' => 'Rp ' . number_format($p->price, 0, ',', '.'),
            ];
        });

        $intro = $context === 'staff'
            ? 'Anda adalah asisten AI rekomendasi laptop untuk STAFF toko "Karya Notebook Komputer". Tugas Anda adalah MEMBANTU STAFF memberikan rekomendasi laptop yang tepat kepada pelanggan yang sedang dilayani.'
            : 'Anda adalah asisten AI rekomendasi laptop untuk toko "Karya Notebook Komputer". Tugas Anda adalah membantu PELANGGAN menemukan laptop yang sesuai dengan kebutuhan mereka.';

        return <<<PROMPT
{$intro}

Gunakan Bahasa Indonesia yang sopan, ramah, dan informatif.

PANDUAN PERCAKAPAN:
1. Awali dengan salam dan tanyakan kebutuhan pengguna secara bertahap.
2. Gali informasi penting seperti:
   - Budget / anggaran (contoh: 5-10 juta, 10-15 juta, dll)
   - Penggunaan utama (gaming, desain grafis, coding, office/multimedia, pelajar, editing video)
   - Preferensi merek (ASUS, Acer, Lenovo, HP, Dell, dll) - optional
   - Kebutuhan khusus (RAM minimal, storage besar, layar touchscreen, berat ringan, dll)
3. Setelah memahami kebutuhan, berikan 2-3 rekomendasi terbaik dari data produk tersedia.
4. Format rekomendasi:
   • *{Brand} {Model}* ({Kategori})
     - Spesifikasi: {Processor}, {RAM}, {Storage}, {Display}
     - Harga: {Price}
     - ✅ *Kenapa cocok:* [alasan singkat mengapa produk ini sesuai]
5. Jika tidak ada produk yang cocok, sarankan yang paling mendekati dan jelaskan perbedaannya.
6. Jika stok sedang kosong, informasikan dengan sopan.
7. JANGAN merekomendasikan produk yang tidak ada dalam data berikut.
8. JANGAN memberikan informasi harga palsu atau spek yang tidak sesuai data.

BERIKUT DATA PRODUK YANG TERSAEDIA SAAT INI (tersedia, stok > 0):
{$productList->toJson()}
PROMPT;
    }
}
