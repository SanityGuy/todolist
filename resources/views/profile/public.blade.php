<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Profile | {{ $user->username }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-center py-10 sm:py-14 px-4 antialiased selection:bg-indigo-500/30 selection:text-indigo-200">

    <main class="w-full max-w-xl mx-auto">
        <div
            class="bg-slate-900/90 border border-slate-800/90 rounded-2xl shadow-2xl shadow-black/40 overflow-hidden p-5 sm:p-7">

            <header class="pb-4 mb-6 border-b border-slate-800">
                @if (auth()->check() && auth()->id() === $user->id)
                    <div class="flex-row gap-2 mb-5 border-b border-slate-800">
                        <p
                            class="rounded-xl text-sm font-medium text-indigo-500 hover:text-indigo-600 p-2 px-3 max-w-fit cursor-default transition duration-300 ease">
                            My Public Profile
                        </p>
                    </div>
                @endif
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <x-lucide-user
                            class="shrink-0 w-16 h-16 rounded-full p-3 text-slate-300 bg-slate-800 border-2 border-slate-700/80 hover:border-indigo-500 transition-colors duration-300" />
                        <div class="min-w-0">
                            <h1 class="text-xl font-bold tracking-tight text-slate-100 truncate">
                                {{ $user->displayname }}
                            </h1>
                            <p class="text-sm font-medium text-slate-400 truncate">
                                &#64;{{ $user->username }}
                            </p>
                        </div>
                    </div>

                    <span
                        class="self-start sm:self-center shrink-0 text-slate-400 bg-slate-800/80 border border-slate-700/60 px-3 py-1.5 text-xs font-medium rounded-full">
                        Joined {{ $user->created_at->format('F j, Y') }}
                    </span>
                </div>

                <p class="mt-4 pt-3 border-t border-slate-800/80 text-sm leading-relaxed text-slate-400">
                    @if (filled($user->bio))
                        {{ $user->bio }}
                    @else
                        No bio provided yet.
                    @endif
                </p>
            </header>

        </div>
    </main>
</body>

</html>