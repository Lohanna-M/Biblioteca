<x-layout>

    <section class="card mx-auto" style="width: 50vw;">
        <div class="card-body">
            <form action="" method="POST" class="row gap-3">
                @csrf
                <div>
                    <label for=""> Email: </label>
                    <input type="text" name="email" class="form-control">
                </div>
                  <div>
                    <label for=""> Senha: </label>
                    <input type="password" name="password" class="form-control">
                </div>
                  <div class="text-end">
                    <button class="btn-solid theme-primary">Entrar</button>
                </div>
            </form>
        </div>
    </section>
</x-layout>
