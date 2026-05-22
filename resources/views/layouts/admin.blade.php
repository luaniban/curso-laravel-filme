<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Administração' }} | CineFilmes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-zinc-800 bg-zinc-950">
            <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-6 py-5">
                <a href="{{ route('filmes.index') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-600 text-sm font-bold text-white">
                        CF
                    </span>
                    <span>
                        <span class="block text-base font-semibold text-zinc-50">CineFilmes</span>
                        <span class="block text-xs text-zinc-500">Área administrativa</span>
                    </span>
                </a>

                <div class="flex gap-3">
                    {{ $headerActions ?? '' }}
                </div>
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>

</html>
