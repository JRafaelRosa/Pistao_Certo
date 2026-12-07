<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CalculadoraVeiculoService;
use App\Services\FipeService;

class VeiculoController extends Controller
{

    public function __construct(
        private FipeService $fipeService,
        private CalculadoraVeiculoService $calculadoraService
    ) {}

    public function index(Request $request){
        $q = trim((string) $request->query('q', ''));
        $page = max(1, (int) $request->query('page', 1));

        $busca = mb_strlen($q) >= 2 ? $this->fipeService->buscar($q, $page) :
            ['items' => [], 'tem_proxima' => false];

        $resultado = $busca['items'];
        $tem_proxima = $busca['tem_proxima'];

        return view('veiculos.index', compact('resultado', 'q', 'page', 'busca', 'tem_proxima'));
    }
    public function veiculos_show(string $id){

        $veiculo = $this->fipeService->buscarPorId($id);
        if(!$veiculo){
            abort(404);
        }
        return view('veiculos.show', compact('veiculo'));
    }

    public function calcular_preco(Request $request, string $id){

        $regras = [
            'intencao' => 'required|in:compra,venda',
            'estado' => 'required|in:novo,conservado,usado,descuidado',
            'km' => 'nullable|integer|min:0|max:999999',
            'leilao'=> 'boolean',
            'acidente'=> 'boolean',
            'documento' => 'boolean'
        ];

        $dados = $request->validate($regras);
        $dados['leilao'] = $request->boolean('leilao');
        $dados['acidente'] = $request->boolean('acidente');
        $dados['documento'] = $request->boolean('documento');

        $veiculo = $this->fipeService->buscarPorId($id);
        if(!$veiculo){
            abort(404);
        }
        $resultado = $this->calculadoraService->calcularVeiculo($veiculo['preco'],(int) $veiculo['ano'],$dados);

        return view('veiculos.show', compact('resultado', 'veiculo', 'dados'));
    }
}
