<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineFilmes | Catálogo de Filmes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-zinc-800 bg-zinc-950/95">
            <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-6 py-5">
                <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Voltar para a página inicial">
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-600 text-sm font-bold text-white">
                        CF
                    </span>

                    <span>
                        <span class="block text-lg font-semibold text-zinc-50">
                            CineFilmes
                        </span>
                        <span class="block text-xs text-zinc-500">
                            Catálogo de filmes
                        </span>
                    </span>
                </a>

                <div class="flex w-full max-w-2xl justify-end gap-3">
                    <form class="w-full max-w-md" action="{{ route('home') }}" method="get"
                        aria-label="Busca de filmes">
                        <label class="sr-only" for="busca">Buscar filme</label>

                        <div
                            class="flex items-center gap-3 rounded-lg border border-zinc-800 bg-zinc-900 px-4 py-3 text-zinc-400">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>

                            <input
                                class="w-full bg-transparent text-sm text-zinc-300 outline-none placeholder:text-zinc-500"
                                type="search" id="busca" name="busca"
                                placeholder="Buscar filme, gênero ou duração">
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
            <section class="mx-auto w-full max-w-7xl px-6 py-12">
                <div class="mb-8">
                    <p class="text-sm font-semibold uppercase text-amber-400">
                        Catálogo
                    </p>

                    <h1 class="mt-3 text-3xl font-bold text-zinc-50">
                        Filmes em destaque
                    </h1>

                    <p class="mt-2 text-sm text-zinc-400">
                        Seleção com cinco títulos de exemplo para navegar pela vitrine.
                    </p>
                </div>

                <div class="grid grid-cols-5 gap-x-4 gap-y-10">
                    <article
                        class="mx-auto flex h-full w-[232px] flex-col overflow-hidden rounded-lg border border-zinc-800 bg-zinc-900 p-4 transition duration-300 hover:-translate-y-1 hover:scale-[1.03] hover:border-zinc-700">
                        <div class="h-[293px] w-[200px] overflow-hidden rounded-lg bg-zinc-950">
                            <div class="h-full w-full bg-gradient-to-br from-red-950 via-zinc-900 to-zinc-800"></div>
                        </div>

                        <div class="flex flex-1 flex-col pt-4">
                            <p class="text-sm font-medium text-zinc-300">
                                2h 08min
                            </p>

                            <p class="mb-4 mt-1 text-sm text-zinc-500">
                                Drama • Futurista
                            </p>

                            <a href="{{ route('filmes.show', 1) }}"
                                class="mt-auto inline-flex w-full items-center justify-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-500">
                                Saber mais
                            </a>
                        </div>
                    </article>

                    <article
                        class="mx-auto flex h-full w-[232px] flex-col overflow-hidden rounded-lg border border-zinc-800 bg-zinc-900 p-4 transition duration-300 hover:-translate-y-1 hover:scale-[1.03] hover:border-zinc-700">
                        <div class="h-[293px] w-[200px] overflow-hidden rounded-lg bg-zinc-950">
                            <div class="h-full w-full bg-gradient-to-br from-zinc-700 via-zinc-900 to-red-950"></div>
                        </div>

                        <div class="flex flex-1 flex-col pt-4">
                            <p class="text-sm font-medium text-zinc-300">
                                1h 52min
                            </p>

                            <p class="mb-4 mt-1 text-sm text-zinc-500">
                                Ação • Policial
                            </p>

                            <button
                                class="mt-auto inline-flex w-full cursor-not-allowed items-center justify-center rounded-lg border border-zinc-700 px-4 py-2.5 text-sm font-semibold text-zinc-500"
                                type="button" disabled>
                                Indisponível
                            </button>
                        </div>
                    </article>

                    <article
                        class="mx-auto flex h-full w-[232px] flex-col overflow-hidden rounded-lg border border-zinc-800 bg-zinc-900 p-4 transition duration-300 hover:-translate-y-1 hover:scale-[1.03] hover:border-zinc-700">
                        <div class="h-[293px] w-[200px] overflow-hidden rounded-lg bg-zinc-950">
                            <div class="h-full w-full bg-gradient-to-br from-zinc-800 via-red-950 to-zinc-950"></div>
                        </div>

                        <div class="flex flex-1 flex-col pt-4">
                            <p class="text-sm font-medium text-zinc-300">
                                1h 44min
                            </p>

                            <p class="mb-4 mt-1 text-sm text-zinc-500">
                                Suspense
                            </p>

                            <button
                                class="mt-auto inline-flex w-full cursor-not-allowed items-center justify-center rounded-lg border border-zinc-700 px-4 py-2.5 text-sm font-semibold text-zinc-500"
                                type="button" disabled>
                                Indisponível
                            </button>
                        </div>
                    </article>

                    <article
                        class="mx-auto flex h-full w-[232px] flex-col overflow-hidden rounded-lg border border-zinc-800 bg-zinc-900 p-4 transition duration-300 hover:-translate-y-1 hover:scale-[1.03] hover:border-zinc-700">
                        <div class="h-[293px] w-[200px] overflow-hidden rounded-lg bg-zinc-950">
                            <div class="h-full w-full bg-gradient-to-br from-red-900 via-zinc-900 to-zinc-700"></div>
                        </div>

                        <div class="flex flex-1 flex-col pt-4">
                            <p class="text-sm font-medium text-zinc-300">
                                2h 15min
                            </p>

                            <p class="mb-4 mt-1 text-sm text-zinc-500">
                                Ficção • Científica
                            </p>

                            <button
                                class="mt-auto inline-flex w-full cursor-not-allowed items-center justify-center rounded-lg border border-zinc-700 px-4 py-2.5 text-sm font-semibold text-zinc-500"
                                type="button" disabled>
                                Indisponível
                            </button>
                        </div>
                    </article>

                    <article
                        class="mx-auto flex h-full w-[232px] flex-col overflow-hidden rounded-lg border border-zinc-800 bg-zinc-900 p-4 transition duration-300 hover:-translate-y-1 hover:scale-[1.03] hover:border-zinc-700">
                        <div class="h-[293px] w-[200px] overflow-hidden rounded-lg bg-zinc-950">
                            <div class="h-full w-full bg-gradient-to-br from-zinc-700 via-red-950 to-zinc-950"></div>
                        </div>

                        <div class="flex flex-1 flex-col pt-4">
                            <p class="text-sm font-medium text-zinc-300">
                                1h 58min
                            </p>

                            <p class="mb-4 mt-1 text-sm text-zinc-500">
                                Aventura • Sobrevivência
                            </p>

                            <button
                                class="mt-auto inline-flex w-full cursor-not-allowed items-center justify-center rounded-lg border border-zinc-700 px-4 py-2.5 text-sm font-semibold text-zinc-500"
                                type="button" disabled>
                                Indisponível
                            </button>
                        </div>
                    </article>
                </div>
            </section>
        </main>

        <footer class="border-t border-zinc-800">
            <div
                class="mx-auto flex w-full max-w-7xl items-center justify-between px-6 py-6 text-sm text-zinc-500">
                <p>
                    CineFilmes - catálogo de filmes.
                </p>

                <p>
                    &copy; {{ date('Y') }} CineFilmes. Todos os direitos reservados.
                </p>
            </div>
        </footer>
    </div>
</body>

</html>
