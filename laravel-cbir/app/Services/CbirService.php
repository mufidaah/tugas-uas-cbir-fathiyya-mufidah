<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class CbirService
{
    /**
     * Mengirim gambar ke Python, menerima 512 fitur + warna dominan.
     */
    public function extract(string $filePath, string $fileName): array
    {
        $url = config('services.cbir.url') . '/extract';

        $response = Http::timeout(30)
            ->attach('image', file_get_contents($filePath), $fileName)
            ->post($url);

        if ($response->failed()) {
            throw new Exception('Server Python menolak gambar: ' . $response->json('message'));
        }

        $features = $response->json('features');

        if (! is_array($features) || count($features) !== 512) {
            throw new Exception('Jumlah fitur dari Python tidak sama dengan 512.');
        }

        return [
            'features' => $features,
            'dominant_colors' => $response->json('dominant_colors') ?? [],
        ];
    }

    public function extractFeatures(string $filePath, string $fileName): array
    {
        return $this->extract($filePath, $fileName)['features'];
    }

    public function cosineSimilarity(array $a, array $b): float
    {
        $dotProduct = 0;
        $normA = 0;
        $normB = 0;

        foreach ($a as $i => $nilaiA) {
            $nilaiB = $b[$i] ?? 0;

            $dotProduct += $nilaiA * $nilaiB;
            $normA += $nilaiA * $nilaiA;
            $normB += $nilaiB * $nilaiB;
        }

        if ($normA == 0 || $normB == 0) {
            return 0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}