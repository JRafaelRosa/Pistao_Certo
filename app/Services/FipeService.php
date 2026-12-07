<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class FipeService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    private function formatarVeiculo(array $item, ?string $id = null): array
    {
            return [
                'id' => $item['price_id'] ?? $id,
                'marca' => $item['make_name'] ?? $item['make']['name'] ?? 'Não informado',
                'modelo' => $item['model_name'] ?? $item['model']['name'] ?? 'Não informado',
                'ano' => $item['model_year'] ?? null,
                'combustivel' => $item['fuel_name'] ?? $item['fuel']['name'] ?? 'Não informado',
                'preco' => ($item['latest_market_price_cents'] ?? $item['price_cents'] ?? 0) / 100,
                'codigo_fipe' => $item['fipe_code'] ?? null,
            ];
    }

    public function buscar(string $model, int $page = 1): array
    {
        $page = max(1, $page);
        $chave = 'fipe_buscar_' . md5(strtolower(trim($model))) . '_' . $page;
        $limit = 10;

        if (Cache::has($chave)) {
            return Cache::get($chave);
        }

        $response = Http::timeout(5)->get('https://api.fipex.com.br/v1/search', [
            'page' => $page,
            'limit'=> $limit,
            'q' => $model,
        ]);

        if(!$response->successful()) {
            return ['items' => [], 'tem_proxima' => false];
        }

       $items = $response->json('data', []);

       $data = collect($items)->map(fn($item) => $this->formatarVeiculo($item))->all();

       $veiculos =[
           'items' => $data,
           'tem_proxima' => count($data) === $limit,
       ];

        if(!empty($data)) {
            Cache::put($chave, $veiculos, now()->addHours(24));
        }

       return $veiculos;
    }

    public function buscarPorId(string $id): ?array {

        $chave = 'fipe_buscar_id_' . md5(strtolower(trim($id)));

        if (Cache::has($chave)) {
            return Cache::get($chave);
        }

        $response = Http::timeout(5)->get('https://api.fipex.com.br/v1/prices/'.trim($id));

        if(!$response->successful()) {
            return null;
        }

        $item = $response->json('data', []);

        if(empty($item)) {
           return null;
        }

        $veiculo = $this->formatarVeiculo($item, trim($id));

        Cache::put($chave, $veiculo, now()->addHours(24));

        return $veiculo;
    }

}
