<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.6.0/css/iziToast.min.css"
        integrity="sha512-wXIFI+Ajz/ohfe2oPk2WoxLBYXl9gBcHT9NGy6MlgZ8ZyMeDeCkrnvRMnosBfgNs9nvyW35N8mntq1cePYCHcA=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <title>Bib_livros</title>
</head>

<body class="container">
    @if (Auth::user())
        <header>
            <nav class="navbar md:navbar-expand bg-1">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#">Biblioteca</a>
                    <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer"
                        data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon" aria-hidden="true"></span>
                    </button>
                    <dialog class="drawer drawer-end" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
                        <div class="drawer-header">
                            <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="drawer"
                                aria-label="Close"></button>
                        </div>
                        <div class="drawer-body mb-2 md:mb-0">
                            <ul class="nav navbar-nav me-auto">
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page" href="/">Inicio</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/livros">Livros</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/clientes">Clientes</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/reservas">Reservas</a>
                                </li>
                                
                            </ul>
                        </div>
                    </dialog>
                </div>
            </nav>
        </header>
    @endif

    <main class="py-5">
        {{ $slot }}
    </main>

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.6.0/js/iziToast.min.js"
        integrity="sha512-q35LEMfvrAR5UpASzouXIeDtRkGGfE8PIreAqROfVTN1uXa7X/jrOJaPMsWiSk6YN1f5mRJknMPpIR039zHMaA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    @if (Session::has('sucesso'))
        <script>
            iziToast.success({
                title: 'Sucesso',
                message: {{ Js::from(Session::get('sucesso')) }},
            });
        </script>
    @endif

    @if (Session::has('falha'))
        <script>
            iziToast.error({
                title: 'Falha',
                message: {{ Js::from(Session::get('falha')) }},
            });
        </script>
    @endif

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <script>
                iziToast.error({
                    title: 'Falha',
                    message: {{ Js::from($error) }}
                });
            </script>
        @endforeach
    @endif

    {{ $scripts ?? null }}
</body>

</html>
