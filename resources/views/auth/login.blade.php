<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | CineFilmes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased">
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <section class="w-full max-w-md">
            <a href="{{ route('home') }}"
                class="mb-8 inline-flex items-center gap-3 text-sm font-medium text-zinc-400 transition hover:text-zinc-100">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-zinc-900 ring-1 ring-zinc-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M19 12H5m0 0 6 6m-6-6 6-6" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                Voltar para a home
            </a>

            <div class="rounded-lg border border-zinc-800 bg-zinc-900 p-6 shadow-2xl shadow-black/30 sm:p-8">
                <div class="mb-8 text-center">
                    <a href="{{ route('home') }}" class="mb-6 inline-flex items-center justify-center gap-3">
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-lg bg-red-600 text-sm font-bold text-white">
                            CF
                        </span>
                        <span class="text-left">
                            <span class="block text-xl font-semibold text-zinc-50">CineFilmes</span>
                            <span class="block text-xs text-zinc-500">Catálogo de filmes</span>
                        </span>
                    </a>

                    <p class="text-sm font-semibold uppercase text-amber-400">Área administrativa</p>
                    <h1 class="mt-3 text-3xl font-bold text-zinc-50">Entrar no catálogo</h1>
                    <p class="mt-3 text-sm leading-6 text-zinc-400">
                        Acesse a área administrativa para gerenciar os filmes do catálogo.
                    </p>
                </div>

                @if($errors->any())
                    <div class="mb-5 rounded-lg border border-red-900/60 bg-red-950/40 px-4 py-3 text-sm text-red-300">
                        {{ $errors->first() }}
                    </div>
                @endif

                @session('status')
                    <div class="mb-5 rounded-lg border border-green-900/60 bg-green-950/40 px-4 py-3 text-sm text-green-300">
                        {{ $value }}
                    </div>
                @endsession

                <form class="space-y-5" action="{{ route('login') }}" method="POST">
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-medium text-zinc-200" for="email">
                            E-mail
                        </label>
                        <input
                            class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-zinc-100 outline-none transition placeholder:text-zinc-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20"
                            type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="admin@exemplo.com" required autofocus>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-zinc-200" for="password">
                            Senha
                        </label>
                        <input
                            class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-zinc-100 outline-none transition placeholder:text-zinc-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20"
                            type="password" id="password" name="password" placeholder="Digite sua senha" required>
                    </div>

                    <button
                        class="w-full rounded-lg bg-red-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-zinc-900"
                        type="submit">
                        Entrar
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-zinc-500">
                    Use suas credenciais de administrador para continuar.
                </p>
            </div>
        </section>
    </main>
</body>

</html>
