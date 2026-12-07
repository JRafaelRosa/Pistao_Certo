@extends('index')

@section('titulo', 'Buscar')

@section('content')

    <form method="GET" action="{{ route('veiculos.index') }}">
        <input type="text" name="q" value="{{ $q }}" placeholder="Digite o modelo (ex: Civic)">
        <button type="submit">Buscar</button>
    </form>

    @if ($q !== '' && mb_strlen($q) < 2)
        <p>Digite pelo menos 2 caracteres para buscar.</p>
    @elseif ($q !== '' && empty($resultado))
        <p>Nenhum resultado encontrado para '{{ $q }}'{{ ($page ?? 1) > 1 ? ' nesta página' : '' }}.</p>
    @endif

    @foreach ($resultado as $veiculo)
        <hr>
        <ul>
            <li>Modelo: {{ $veiculo['modelo'] }}</li>
            <li>Ano: {{ $veiculo['ano'] }}</li>
            <li>Marca: {{ $veiculo['marca'] }}</li>
            <li>Combustível: {{ $veiculo['combustivel'] }}</li>
            <li>Preço FIPE: R$ {{ number_format($veiculo['preco'], 2, ',', '.') }}</li>
            <li>Código da FIPE: {{ $veiculo['codigo_fipe'] ?? 'Não informado' }}</li>
        </ul>

        <a href="{{ route('veiculos.show', $veiculo['id']) }}" role="button">Acessar</a>
    @endforeach

    @if (!empty($resultado) || ($page ?? 1) > 1)
        <hr>
        <div style="display: flex; gap: 1rem; align-items: center; justify-content: space-between;">
            @if (($page ?? 1) > 1)
                <a href="{{ route('veiculos.index', ['q' => $q, 'page' => ($page ?? 1) - 1]) }}" role="button" class="secondary">← Página Anterior</a>
            @else
                <span></span>
            @endif

            <span><strong>Página {{ $page ?? 1 }}</strong></span>

            @if (($temProxima ?? $tem_proxima ?? false))
                <a href="{{ route('veiculos.index', ['q' => $q, 'page' => ($page ?? 1) + 1]) }}" role="button">Próxima Página →</a>
            @else
                <span></span>
            @endif
        </div>
    @endif

@endsection
