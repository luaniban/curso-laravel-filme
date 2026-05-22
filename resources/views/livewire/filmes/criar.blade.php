<x-slot:headerActions>
    <a href="{{ route('filmes.index') }}"
        class="rounded-lg border border-zinc-700 px-4 py-2 text-sm font-semibold text-zinc-100 transition hover:border-red-500 hover:text-white">
        Voltar
    </a>
</x-slot:headerActions>

<section class="mx-auto w-full max-w-7xl px-6 py-12">
    <div class="mb-8">
        <p class="text-sm font-semibold uppercase text-amber-400">
            Novo registro
        </p>

        <h1 class="mt-3 text-3xl font-bold text-zinc-50">
            Cadastrar filme
        </h1>

        <p class="mt-3 max-w-2xl text-sm leading-6 text-zinc-400">
            Preencha as informações principais para adicionar um novo título ao catálogo.
        </p>
    </div>

    <form class="grid grid-cols-[1fr_260px] gap-6" wire:submit="salvar">
        <div class="rounded-lg border border-zinc-800 bg-zinc-900 p-6">
            <div class="grid grid-cols-2 gap-5">
                <div class="col-span-2">
                    <label class="mb-2 block text-sm font-medium text-zinc-200" for="titulo">
                        Título
                    </label>

                    <input
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-zinc-100 outline-none transition placeholder:text-zinc-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20"
                        type="text" id="titulo" name="titulo" placeholder="Nome do filme">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-zinc-200" for="categoria">
                        Categoria
                    </label>

                    <input
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-zinc-100 outline-none transition placeholder:text-zinc-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20"
                        type="text" id="categoria" name="categoria" placeholder="Drama, ação, suspense">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-zinc-200" for="duracao">
                        Duração
                    </label>

                    <input
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-zinc-100 outline-none transition placeholder:text-zinc-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20"
                        type="text" id="duracao" name="duracao" placeholder="1h 45min">
                </div>

                <div class="col-span-2">
                    <label class="mb-2 block text-sm font-medium text-zinc-200" for="sinopse">
                        Sinopse
                    </label>

                    <textarea
                        class="min-h-36 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-zinc-100 outline-none transition placeholder:text-zinc-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/20"
                        id="sinopse" name="sinopse"
                        placeholder="Escreva uma sinopse curta para o catálogo."></textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('filmes.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-zinc-700 px-5 py-3 text-sm font-semibold text-zinc-100 transition hover:border-red-500 hover:text-white">
                    Cancelar
                </a>

                <button
                    class="inline-flex items-center justify-center rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-zinc-900"
                    type="submit">
                    Salvar filme
                </button>
            </div>
        </div>

        <aside class="rounded-lg border border-zinc-800 bg-zinc-900 p-6">
            <label class="mb-3 block text-sm font-medium text-zinc-200" for="capa">
                Capa
            </label>

            <div
                class="mx-auto flex h-[308px] w-[210px] items-center justify-center rounded-lg border border-dashed border-zinc-700 bg-zinc-950 text-center">
                <svg class="h-10 w-10 text-zinc-500" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path
                        d="M4 16.5 8.5 12l3 3L15 11l5 5.5M5 4h14a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Zm4.5 5.5h.01"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>

            <p class="mt-3 text-xs leading-5 text-zinc-500">
                Formato recomendado: 210x308px.
            </p>

            <input
                class="mt-4 block w-full text-sm text-zinc-400 file:mr-4 file:rounded-lg file:border-0 file:bg-zinc-800 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-zinc-100 hover:file:bg-zinc-700"
                type="file" id="capa" name="capa">
        </aside>
    </form>
</section>
