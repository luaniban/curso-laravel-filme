<x-slot:headerActions>
    <a href="{{ route('filmes.index') }}"
        class="rounded-lg border border-zinc-700 px-4 py-2 text-sm font-semibold text-zinc-100 transition hover:border-red-500 hover:text-white">
        Voltar
    </a>
</x-slot:headerActions>

<div class="flex flex-1 items-center justify-center px-6 py-10">
    <section
        class="w-full max-w-2xl rounded-lg border border-red-950/80 bg-zinc-900 p-8 shadow-2xl shadow-black/30">
        <div class="flex gap-5">
            <div
                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-red-600/15 text-red-300 ring-1 ring-red-600/30">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path
                        d="M12 8v5m0 4h.01M10.3 4.5 2.9 17.2A2 2 0 0 0 4.6 20h14.8a2 2 0 0 0 1.7-2.8L13.7 4.5a2 2 0 0 0-3.4 0Z"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>

            <div class="flex-1">
                <p class="text-sm font-semibold uppercase text-amber-400">
                    Confirmação
                </p>

                <h1 class="mt-3 text-3xl font-bold text-zinc-50">
                    Excluir filme
                </h1>

                <p class="mt-4 text-sm leading-6 text-zinc-400">
                    Você está prestes a excluir o filme
                    <strong class="font-semibold text-zinc-100">Rota 77</strong>.
                    Confirme a ação apenas se esse título não deve mais aparecer no catálogo.
                </p>

                <div class="mt-6 border-t border-zinc-800 pt-5">
                    <p class="text-sm font-medium text-zinc-200">
                        Rota 77
                    </p>

                    <p class="mt-1 text-sm text-zinc-500">
                        Ação policial • 1h 52min
                    </p>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <a href="{{ route('filmes.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-zinc-700 px-5 py-3 text-sm font-semibold text-zinc-100 transition hover:border-red-500 hover:text-white">
                        Cancelar
                    </a>

                    <button wire:click="excluir"
                        class="inline-flex items-center justify-center rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-zinc-900"
                        type="button">
                        Excluir filme
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>
