<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 md:col-8 lg:col-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-transparent border-bottom px-4 pt-4 pb-3">
                        <h1 class="h4 mb-1 fw-semibold">Editar Item</h1>
                        <p class="text-body-secondary small mb-0">
                            Altere os dados abaixo para editar o registro.
                        </p>
                    </div>

                    <div class="card-body p-4">
                        <form action="" method="POST" class="d-grid gap-3">
                            @csrf
                            @method("PUT")
                           <div class="row g-3">
                                <div class="col-12 sm:col-8">
                                    <div class="form-field">
                                        <label for="nome" class="form-label fw-medium">Nome</label>
                                        <input type="text" id="nome" name="nome" class="form-control"
                                            placeholder="Ex: João Cleber" value="{{$cliente->nome}}">
                                    </div>
                                </div>

                                <div class="col-12 sm:col-4">
                                    <div class="form-field">
                                        <label for="cpf" class="form-label fw-medium">CPF</label>
                                        <input type="text" id="cpf" name="cpf" class="form-control"
                                            min="0" placeholder="123.456.789-00" value="{{$cliente->cpf}}">
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 pt-3 border-top mt-2">
                                <button type="reset" class="btn btn-outline theme-secondary">
                                    Limpar
                                </button>
                                <button type="submit" class="btn btn-solid theme-primary px-4">
                                    Confirmar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
