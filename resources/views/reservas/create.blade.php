<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 md:col-8 lg:col-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-transparent border-bottom px-4 pt-4 pb-3">
                        <h1 class="h4 mb-1 fw-semibold">Cadastrar Cliente</h1>
                        <p class="text-body-secondary small mb-0">
                            Preencha os dados abaixo para adicionar um novo Cliente.
                        </p>
                    </div>

                    <div class="card-body p-4">
                        <form action="" method="POST" class="d-grid gap-3">
                            @csrf

                            <div class="col-12">
                                <div class="form-field">
                                    <label for="livro_id" class="form-label fw-medium">Livro:</label>
                                    <select id="livro_id" name="livro_id" class="form-control">
                                        <option selected>-</option>
                                        @foreach ($livros as $livro)
                                            <option value="{{$livro->id}}">{{$livro->titulo}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-field">
                                    <label for="cliente_id" class="form-label fw-medium">Cliente:</label>
                                    <select id="cliente_id" name="cliente_id" class="form-control">
                                        <option selected>-</option>

                                        @foreach ($clientes as $cliente)
                                            <option value="{{$cliente->id}}">{{$cliente->nome}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="form-field">
                                        <label for="data_reserva" class="form-label fw-medium">Data
                                            empréstimo:</label>
                                        <input type="date" id="data_reserva" name="data_reserva"
                                            class="form-control">
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-field">
                                        <label for="data_devolucao" class="form-label fw-medium">Data devolução:</label>
                                        <input type="date" id="data_devolucao" name="data_devolucao"
                                            class="form-control">
                                    </div>
                                </div>


                            </div>


                            <div class="d-flex justify-content-end gap-2 pt-3 border-top mt-2">
                                <button type="reset" class="btn btn-outline theme-secondary">
                                    Limpar
                                </button>
                                <button type="submit" class="btn btn-solid theme-primary px-4">
                                    Cadastrar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
