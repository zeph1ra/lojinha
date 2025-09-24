<h1>Produtos</h1>
        <a href="{{ route('produtos.create') }}">Novo Produto</a>
        <ul>
        @foreach($produtos as $produto)
            <li>
                {{ $produto->nome }} - R$ {{ $produto->preco }}
                <a href="{{ route('produtos.show', $produto) }}">Ver</a>
                <a href="{{ route('produtos.edit', $produto) }}">Editar</a>
                <form action="{{ route('produtos.destroy', $produto) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Excluir</button>
                </form>
            </li>
        @endforeach
        </ul>