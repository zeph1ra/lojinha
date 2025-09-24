<h1>Editar Produto</h1>
        <form action="{{ route('produtos.update', $produto) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="text" name="nome" value="{{ $produto->nome }}">
            <textarea name="descricao">{{ $produto->descricao }}</textarea>
            <input type="number" step="0.01" name="preco" value="{{ $produto->preco }}">
            <button type="submit">Atualizar</button>
        </form>