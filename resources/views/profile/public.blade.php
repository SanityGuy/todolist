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

            @if (auth()->check() && auth()->id() === $user->id)
                <div class="flex items-center justify-between gap-2 pb-4 mb-5 border-b border-slate-800">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-500/10 border border-indigo-500/20 px-2.5 py-1 text-xs font-semibold text-indigo-400 cursor-default">
                        <x-lucide-eye class="w-3.5 h-3.5 shrink-0" />
                        <span>My Public Profile</span>
                    </span>
                    <a href="{{ url('/') }}"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 hover:text-indigo-400 transition-colors duration-200">
                        <x-lucide-arrow-left class="w-3.5 h-3.5 shrink-0" aria-label="Back To Home" />
                        <span>Back to tasks</span>
                    </a>
                </div>
            @endif

            <header>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <x-lucide-user
                            class="shrink-0 w-16 h-16 rounded-full p-3.5 text-slate-300 bg-slate-800 border-2 border-slate-700/80 hover:border-indigo-500 transition-colors duration-300"
                            aria-label="Profile Picture" />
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
                        class="self-start sm:self-center shrink-0 inline-flex items-center gap-1.5 text-slate-400 bg-slate-800/80 border border-slate-700/60 px-3 py-1.5 text-xs font-medium rounded-full">
                        <x-lucide-calendar class="w-3.5 h-3.5 text-slate-500 shrink-0" aria-label="Join Date" />
                        <span>Joined {{ $user->created_at->format('F j, Y') }}</span>
                    </span>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-800/80">
                    @if (filled($user->bio))
                        <p class="text-sm leading-relaxed text-slate-300 whitespace-pre-line">{{ $user->bio }}</p>
                    @else
                        <p class="text-sm italic text-slate-500">
                            No bio provided yet.
                        </p>
                    @endif
                </div>
            </header>

        </div>
    </main>
</body>

</html>