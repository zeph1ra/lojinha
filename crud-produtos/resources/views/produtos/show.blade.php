<h1>{{ $produto->nome }}</h1>
        <p>{{ $produto->descricao }}</p>
        <p>Preço: R$ {{ $produto->preco }}</p>
        <a href="{{ route('produtos.index') }}">Voltar</a>