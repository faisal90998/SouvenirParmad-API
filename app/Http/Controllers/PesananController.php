<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PesananController extends Controller
{
    private string $baseUrl =
        'https://emsifa.github.io/api-wilayah-indonesia/api';

    private function ambil(string $path): array
    {
        return Cache::remember("wilayah:{$path}", now()->addDay(), function () use ($path) {
            try {
                $res = Http::timeout(5)->retry(2, 200)->get("{$this->baseUrl}/{$path}.json");
                return $res->successful() ? $res->json() : [];
            } catch (ConnectionException $e) {
                report($e);   // tercatat di storage/logs, halaman tidak crash
                return [];
            }
        });
    }

    public function create()
    {
        $provinsi = $this->ambil('provinces');

        return view('pesan', compact('provinsi'));
    }

    public function kota($idProvinsi)
    {
        return response()->json($this->ambil("regencies/{$idProvinsi}"));
    }
}