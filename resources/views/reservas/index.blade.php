<x-layout>
    <div class="row">
        <p>
            <a href="reservas/cadastro"
                class="theme-primary underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Cadastrar nova
                reserva</a>
        </p>
        <div class="card">
            <div class="card-header">
                Reservas
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" scope="col">#</th>
                            <th class="text-center" scope="col">Cliente</th>
                            <th class="text-center" scope="col">Livro</th>
                            <th class="text-center" scope="col">Dt. reserva</th>
                            <th class="text-center" scope="col">Dt. devolução</th>
                            <th class="text-center" scope="col">Opções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservas as $reserva)
                            <tr>
                                <td>{{ $reserva->id }}</td>
                                <td>{{ $reserva->cliente->nome }}</td>
                                <td>{{ $reserva->livro->titulo }}</td>
                                <td>{{ $reserva->data_reserva->format("d/m/Y") }}</td>
                                <td>{{ $reserva->data_devolucao->format("d/m/Y") }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center" colspan="100%">Nenhuma reserva ativa!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layout>
