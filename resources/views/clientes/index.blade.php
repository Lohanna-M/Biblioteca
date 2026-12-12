<x-layout>
    <div class="row">
        <p>
            <a href="clientes/cadastro"
                class="theme-primary underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Cadastrar novo
                cliente</a>
        </p>
        @forelse ($clientes as $cliente)
            <section class="card" style="max-width: 320px">
                <div class="card-body">
                    <h4 class="card-title">{{ $cliente->nome }}</h4>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                        cards content.</p>
                    <div class="d-flex gap-3">
                        <form action="/clientes/{{ $cliente->id }}" method="post">
                            @csrf
                            @method("delete")
                            <button class="btn-solid theme-danger">Deletar
                            </button>
                        </form>
                        <a href="/clientes/editar/{{ $cliente->id }}" class="btn-solid theme-primary">Editar</a>
                    </div>
                </div>
            </section>
        @empty
            <small>Nenhum cliente cadastrado</small>
        @endforelse
    </div>

</x-layout>
