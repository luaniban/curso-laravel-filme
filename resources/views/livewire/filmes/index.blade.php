<x-slot:headerActions>
    <a href="{{ route('home') }}"
        class="inline-flex items-center justify-center rounded-lg border border-zinc-700 px-4 py-2.5 text-sm font-semibold text-zinc-100 transition hover:border-red-500 hover:text-white">
        Ver catálogo
    </a>

    <a href="{{ route('filmes.create') }}"
        class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-500">
        Cadastrar filme
    </a>
</x-slot:headerActions>

<section class="mx-auto w-full max-w-7xl px-6 py-12">
    <div class="mb-8">
        <p class="text-sm font-semibold uppercase text-amber-400">
            Administração
        </p>

        <h1 class="mt-3 text-3xl font-bold text-zinc-50">
            Gerenciar filmes
        </h1>

        <p class="mt-2 text-sm text-zinc-400">
            Lista visual com ações de editar, excluir e visualizar para cada filme.
        </p>
    </div>

    <div class="overflow-hidden rounded-lg border border-zinc-800 bg-zinc-900">
        <table class="w-full table-fixed text-left text-sm">
            <thead class="border-b border-zinc-800 bg-zinc-950/70 text-xs uppercase text-zinc-500">
                <tr>
                    <th class="w-[52%] px-5 py-4 font-semibold">Filme</th>
                    <th class="w-[18%] px-5 py-4 font-semibold">Categoria</th>
                    <th class="w-[14%] px-5 py-4 font-semibold">Duração</th>
                    <th class="w-[16%] px-5 py-4 text-right font-semibold">Ações</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-zinc-800">
                <tr class="align-middle">
                    <td class="px-5 py-6">
                        <div class="flex items-center gap-5">
                            <div
                                class="h-[176px] w-[120px] shrink-0 overflow-hidden rounded-lg bg-zinc-950 ring-1 ring-zinc-800">
                                <div
                                    class="h-full w-full bg-gradient-to-br from-red-950 via-zinc-900 to-zinc-800">
                                </div>
                            </div>

                            <div>
                                <h2 class="text-xl font-semibold text-zinc-50">
                                    Aurora Final
                                </h2>

                                <p class="mt-2 max-w-lg text-sm leading-6 text-zinc-400">
                                    Equipe enfrenta uma decisão que pode mudar o futuro de uma cidade isolada.
                                </p>
                            </div>
                        </div>
                    </td>

                    <td class="px-5 py-6 text-zinc-300">Drama futurista</td>
                    <td class="px-5 py-6 text-zinc-400">2h 08min</td>

                    <td class="px-5 py-6">
                        <div class="ml-auto flex w-32 flex-col gap-2">
                            <a href="{{ route('filmes.edit', 1) }}"
                                class="inline-flex items-center justify-center rounded-lg bg-zinc-800 px-3 py-2 text-xs font-semibold text-zinc-100 transition hover:bg-zinc-700">
                                Editar
                            </a>

                            <a href="{{ route('filmes.destroy', 1) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-red-900/70 px-3 py-2 text-xs font-semibold text-red-300 transition hover:border-red-600 hover:text-red-100">
                                Excluir
                            </a>

                            <a href="{{ route('filmes.show', 1) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-zinc-700 px-3 py-2 text-xs font-semibold text-zinc-100 transition hover:border-red-500 hover:text-white">
                                Visualizar
                            </a>
                        </div>
                    </td>
                </tr>

                <tr class="align-middle">
                    <td class="px-5 py-6">
                        <div class="flex items-center gap-5">
                            <div
                                class="h-[176px] w-[120px] shrink-0 overflow-hidden rounded-lg bg-zinc-950 ring-1 ring-zinc-800">
                                <div
                                    class="h-full w-full bg-gradient-to-br from-zinc-700 via-zinc-900 to-red-950">
                                </div>
                            </div>

                            <div>
                                <h2 class="text-xl font-semibold text-zinc-50">
                                    Rota 77
                                </h2>

                                <p class="mt-2 max-w-lg text-sm leading-6 text-zinc-400">
                                    Investigadora segue pistas durante uma noite de perseguição.
                                </p>
                            </div>
                        </div>
                    </td>

                    <td class="px-5 py-6 text-zinc-300">Ação policial</td>
                    <td class="px-5 py-6 text-zinc-400">1h 52min</td>

                    <td class="px-5 py-6">
                        <div class="ml-auto flex w-32 flex-col gap-2">
                            <a href="{{ route('filmes.edit', 2) }}"
                                class="inline-flex items-center justify-center rounded-lg bg-zinc-800 px-3 py-2 text-xs font-semibold text-zinc-100 transition hover:bg-zinc-700">
                                Editar
                            </a>

                            <a href="{{ route('filmes.destroy', 2) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-red-900/70 px-3 py-2 text-xs font-semibold text-red-300 transition hover:border-red-600 hover:text-red-100">
                                Excluir
                            </a>

                            <a href="{{ route('filmes.show', 2) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-zinc-700 px-3 py-2 text-xs font-semibold text-zinc-100 transition hover:border-red-500 hover:text-white">
                                Visualizar
                            </a>
                        </div>
                    </td>
                </tr>

                <tr class="align-middle">
                    <td class="px-5 py-6">
                        <div class="flex items-center gap-5">
                            <div
                                class="h-[176px] w-[120px] shrink-0 overflow-hidden rounded-lg bg-zinc-950 ring-1 ring-zinc-800">
                                <div
                                    class="h-full w-full bg-gradient-to-br from-zinc-800 via-red-950 to-zinc-950">
                                </div>
                            </div>

                            <div>
                                <h2 class="text-xl font-semibold text-zinc-50">
                                    Sala 12
                                </h2>

                                <p class="mt-2 max-w-lg text-sm leading-6 text-zinc-400">
                                    Professor encontra mensagens antigas em uma sala fechada.
                                </p>
                            </div>
                        </div>
                    </td>

                    <td class="px-5 py-6 text-zinc-300">Suspense</td>
                    <td class="px-5 py-6 text-zinc-400">1h 44min</td>

                    <td class="px-5 py-6">
                        <div class="ml-auto flex w-32 flex-col gap-2">
                            <a href="{{ route('filmes.edit', 3) }}"
                                class="inline-flex items-center justify-center rounded-lg bg-zinc-800 px-3 py-2 text-xs font-semibold text-zinc-100 transition hover:bg-zinc-700">
                                Editar
                            </a>

                            <a href="{{ route('filmes.destroy', 3) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-red-900/70 px-3 py-2 text-xs font-semibold text-red-300 transition hover:border-red-600 hover:text-red-100">
                                Excluir
                            </a>

                            <a href="{{ route('filmes.show', 3) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-zinc-700 px-3 py-2 text-xs font-semibold text-zinc-100 transition hover:border-red-500 hover:text-white">
                                Visualizar
                            </a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
