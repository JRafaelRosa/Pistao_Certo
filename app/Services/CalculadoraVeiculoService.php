<?php

namespace App\Services;

class CalculadoraVeiculoService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function calcularVeiculo(float $precoFipe, int $anoModelo,  array $dados) : array{

        $preco = ['minimo' => 0.80, 'maximo' => 1.00, 'sugerido' => 0.90];

        if(($dados['intencao'] ?? 'compra') === 'venda'){
            $preco = ['minimo' => 0.90, 'maximo' => 1.05, 'sugerido' => 0.98];
        }

        $multiplicador = 0.00;
        $detalhes = [];
        $estados = ['novo' => 0.05, 'conservado' => 0.00, 'usado' => -0.03 ,'descuidado' => -0.12];

        $ajuste_estado = $estados[$dados['estado'] ?? ''] ?? 0.00;
        $multiplicador = $ajuste_estado;
        $detalhes['estado'] = $ajuste_estado;

        if(!empty($dados['leilao'])){
            $multiplicador -= 0.15;
            $detalhes['leilao'] = -0.15;
        }
        if(!empty($dados['acidente'])){
            $multiplicador -= 0.15;
            $detalhes['acidente'] = -0.15;
        }
        if(!($dados['documento'] ?? true)){
            $multiplicador -= 0.15;
            $detalhes['documento'] = -0.15;
        }


        $media_km = $this->calculoKm($dados['km'] ?? 0, $anoModelo);
        $detalhes['km'] = $media_km;
        $multiplicador += $media_km;

        $preco['minimo'] = round(max(0.45,($preco['minimo'] + $multiplicador)) * $precoFipe, 2);
        $preco['maximo'] = round(max(0.45,($preco['maximo'] + $multiplicador)) * $precoFipe, 2);
        $preco['sugerido'] = round(max(0.45,($preco['sugerido'] + $multiplicador)) * $precoFipe,2);

        return [
            'preco_fipe' => $precoFipe,
            'preco' => $preco,
            'ajuste' => round(100 * $multiplicador, 2),
            'detalhes' => $detalhes,
        ];

    }

    private function calculoKm(int $km, int $anoModelo): float
    {
        $idade = max(1, (int)date('Y') - $anoModelo);
        $media = $km / $idade;

        if($km === null){
            return 0.00;
        }

        if($media <= 8000){
            return 0.03;
        }
        elseif($media > 8000 && $media < 15000){
            return 0.00;
        }
        return -0.08;
    }
}
