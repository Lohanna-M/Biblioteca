<x-layout>
    <div class="row">
        <p>
            <a href="livros/cadastro"
                class="theme-primary underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Cadastrar novo
                livro</a>
        </p>
        @forelse ($livros as $livro)
            <section class="card" style="max-width: 320px">
                <div class="card-body">
                    <h4 class="card-title">{{ $livro->titulo }}</h4>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                        cards content.</p>
                    <div class="d-flex gap-3">
                        <form action="/livros/{{ $livro->id }}" method="post">
                            @csrf
                            @method("delete")
                            <button class="btn-solid theme-danger">Deletar
                            </button>
                        </form>
                        <a href="/livros/editar/{{ $livro->id }}" class="btn-solid theme-primary">Editar</a>
                    </div>
                </div>
            </section>
        @empty
            <small>Nenhum livro cadastrado</small>
        @endforelse
    </div>

</x-layout>
