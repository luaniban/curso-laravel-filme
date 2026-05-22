<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'CineFilmes' }} | Catálogo de Filmes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-zinc-800 bg-zinc-950/95">
            <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-6 py-5">
                <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Voltar para a página inicial">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-600 text-sm font-bold text-white">
                        CF
                    </span>
                    <span>
                        <span class="block text-lg font-semibold text-zinc-50">CineFilmes</span>
                        <span class="block text-xs text-zinc-500">Catálogo de filmes</span>
                    </span>
                </a>

                <div class="flex w-full max-w-2xl justify-end gap-3">
                    <form class="w-full max-w-md" action="{{ route('home') }}" method="get" aria-label="Busca de filmes">
                        <label class="sr-only" for="busca">Buscar filme</label>
                        <div class="flex items-center gap-3 rounded-lg border border-zinc-800 bg-zinc-900 px-4 py-3 text-zinc-400">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <input
                                class="w-full bg-transparent text-sm text-zinc-300 outline-none placeholder:text-zinc-500"
                                type="search" id="busca" name="busca"
                                placeholder="Buscar filme, gênero ou duração"
                                value="{{ request('busca') }}">
                        </div>
                    </form>

                    <a href="{{ route('login') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-zinc-950">
                        Entrar
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="border-t border-zinc-800">
            <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-6 py-6 text-sm text-zinc-500">
                <p>CineFilmes - catálogo de filmes.</p>
                <p>&copy; {{ date('Y') }} CineFilmes. Todos os direitos reservados.</p>
            </div>
        </footer>
    </div>

    @livewireScripts
</body>

</html>
