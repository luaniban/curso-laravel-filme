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
