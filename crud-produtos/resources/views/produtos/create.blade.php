<h1>Novo Produto</h1>
        <form action="{{ route('produtos.store') }}" method="POST">
            @csrf
            <input type="text" name="nome" placeholder="Nome">
            <textarea name="descricao" placeholder="Descrição"></textarea>
            <input type="number" step="0.01" name="preco" placeholder="Preço">
            <button type="submit">Salvar</button>
        </form>