@extends('index')

@section('titulo', 'Avaliar ' . $veiculo['modelo'])

@section('content')
    <a href="{{ route('veiculos.index') }}">← Voltar para a busca</a>

    <h2>{{ $veiculo['marca'] }} {{ $veiculo['modelo'] }}</h2>

    <ul>
        <li>Modelo: {{ $veiculo['modelo'] }}</li>
        <li>Ano: {{ $veiculo['ano'] }}</li>
        <li>Marca: {{ $veiculo['marca'] }}</li>
        <li>Preço FIPE: R$ {{ number_format($veiculo['preco'], 2, ',', '.') }}</li>
        <li>Combustível: {{ $veiculo['combustivel'] }}</li>
        <li>Código da FIPE: {{ $veiculo['codigo_fipe'] ?? 'Não informado' }}</li>
    </ul>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 1rem;">
            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('veiculos.calcular', $veiculo['id']) }}">
        @csrf

        <p><strong>Intenção</strong></p>
        <input type="radio" id="compra" name="intencao" value="compra" {{ old('intencao', $dados['intencao'] ?? 'compra') === 'compra' ? 'checked' : '' }} required>
        <label for="compra">Compra</label>

        <input type="radio" id="venda" name="intencao" value="venda" {{ old('intencao', $dados['intencao'] ?? '') === 'venda' ? 'checked' : '' }} required>
        <label for="venda">Venda</label>

        <p><strong>Estado de conservação</strong></p>
        <input type="radio" id="novo" name="estado" value="novo" {{ old('estado', $dados['estado'] ?? '') === 'novo' ? 'checked' : '' }} required>
        <label for="novo">Novo</label>

        <input type="radio" id="conservado" name="estado" value="conservado" {{ old('estado', $dados['estado'] ?? 'conservado') === 'conservado' ? 'checked' : '' }} required>
        <label for="conservado">Conservado</label>

        <input type="radio" id="usado" name="estado" value="usado" {{ old('estado', $dados['estado'] ?? '') === 'usado' ? 'checked' : '' }} required>
        <label for="usado">Usado</label>

        <input type="radio" id="descuidado" name="estado" value="descuidado" {{ old('estado', $dados['estado'] ?? '') === 'descuidado' ? 'checked' : '' }} required>
        <label for="descuidado">Descuidado</label>

        <p><strong>Quilometragem (opcional)</strong></p>
        <input type="number" id="km" name="km" min="0" max="999999" placeholder="Ex: 85000" value="{{ old('km', $dados['km'] ?? '') }}">

        <p><strong>Histórico e Documentação</strong></p>
        <div>
            <input type="checkbox" id="leilao" name="leilao" value="1" {{ old('leilao', $dados['leilao'] ?? false) ? 'checked' : '' }}>
            <label for="leilao">Passagem por leilão</label>
        </div>

        <div>
            <input type="checkbox" id="acidente" name="acidente" value="1" {{ old('acidente', $dados['acidente'] ?? false) ? 'checked' : '' }}>
            <label for="acidente">Histórico de sinistro / acidente</label>
        </div>

        <div>
            <input type="checkbox" id="documento" name="documento" value="1" {{ old('documento', $dados['documento'] ?? true) ? 'checked' : '' }}>
            <label for="documento">Documentação em dia</label>
        </div>

        <br>
        <button type="submit">Calcular Preço Justo</button>
    </form>

    @isset($resultado)
        <hr>
        <h3>Resultado da Avaliação</h3>
        <p><strong>Ajuste total aplicado:</strong> {{ $resultado['ajuste'] > 0 ? '+' : '' }}{{ $resultado['ajuste'] }}%</p>

        <ul>
            <li><strong>Valor Mínimo:</strong> R$ {{ number_format($resultado['preco']['minimo'], 2, ',', '.') }}</li>
            <li><strong>Valor Sugerido:</strong> R$ {{ number_format($resultado['preco']['sugerido'], 2, ',', '.') }}</li>
            <li><strong>Valor Máximo:</strong> R$ {{ number_format($resultado['preco']['maximo'], 2, ',', '.') }}</li>
        </ul>

        @php
            $rotulos = ['estado' => 'Estado', 'km' => 'Km', 'leilao' => 'Leilão', 'acidente' => 'Acidente', 'documento' => 'Documentação'];
        @endphp

        <h4>Detalhamento dos fatores</h4>
        <ul>
            @foreach ($resultado['detalhes'] as $fator => $impacto)
                <li>
                    {{ $rotulos[$fator] ?? ucfirst($fator) }}: {{ $impacto > 0 ? '+' : '' }}{{ round($impacto * 100, 2) }}%
                </li>
            @endforeach
        </ul>
    @endisset
@endsection
