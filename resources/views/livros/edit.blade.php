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
                            <div class="form-field">
                                <label for="titulo" class="form-label fw-medium">Título</label>
                                <input type="text" id="titulo" name="titulo" class="form-control"
                                    placeholder="Ex: Dom Casmurro" required value="{{$livro->titulo}}">
                            </div>

                            <div class="row g-3">
                                <div class="col-12 sm:col-8">
                                    <div class="form-field">
                                        <label for="categoria" class="form-label fw-medium">Categoria</label>
                                        <input type="text" id="categoria" name="categoria" class="form-control"
                                            placeholder="Ex: Literatura Brasileira" value="{{$livro->categoria}}">
                                    </div>
                                </div>

                                <div class="col-12 sm:col-4">
                                    <div class="form-field">
                                        <label for="quantidade" class="form-label fw-medium">Quantidade</label>
                                        <input type="number" id="quantidade" name="quantidade" class="form-control"
                                            min="0" placeholder="0" value="{{$livro->quantidade}}">
                                    </div>
                                </div>
                            </div>

                            <div class="form-field">
                                <label for="autor" class="form-label fw-medium">Autor</label>
                                <input type="text" id="autor" name="autor" class="form-control"
                                    placeholder="Ex: Machado de Assis" value="{{$livro->autor}}">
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
