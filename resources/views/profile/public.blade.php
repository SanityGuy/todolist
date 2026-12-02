<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Profile | {{ $user->username }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-between py-8 sm:py-14 px-4 antialiased selection:bg-indigo-500/30 selection:text-indigo-200">

    <main class="w-full max-w-lg sm:max-w-3xl mx-auto">
        <div
            class="bg-slate-900/90 border border-slate-800/90 rounded-2xl shadow-2xl shadow-black/40 overflow-hidden p-4 sm:p-7">

            <div
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-6 border-b border-slate-800">
                @if (auth()->check() && auth()->id() === $user->id)
                    <span
                        class="self-start sm:self-auto inline-flex items-center gap-1.5 rounded-xl bg-indigo-500/10 border border-indigo-500/20 px-3 py-1.5 text-xs font-semibold text-indigo-400 cursor-default">
                        <x-lucide-eye class="w-3.5 h-3.5 shrink-0" />
                        <span>My Public Profile</span>
                    </span>
                @else
                    <span
                        class="self-start sm:self-auto inline-flex items-center gap-1.5 rounded-xl bg-slate-800/80 border border-slate-700/70 px-3 py-1.5 text-xs font-semibold text-slate-300 cursor-default">
                        <x-lucide-user-check class="w-3.5 h-3.5 shrink-0 text-indigo-400" />
                        <span>Public Profile</span>
                    </span>
                @endif

                <div class="flex flex-wrap items-center gap-2">
                    @if (auth()->check() && auth()->id() === $user->id)
                        <a href="{{ route('profile') }}"
                            class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 rounded-xl px-3.5 py-2 sm:py-1.5 text-xs font-semibold text-indigo-400 hover:text-indigo-300 bg-indigo-500/10 hover:bg-indigo-500/15 border border-indigo-500/20 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 active:scale-95 transition-all duration-200">
                            <x-lucide-user-cog class="w-3.5 h-3.5 shrink-0" />
                            <span>Edit Profile</span>
                        </a>
                    @endif

                    @auth
                        <a href="{{ route('tasks.index') }}"
                            class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 rounded-xl px-3.5 py-2 sm:py-1.5 text-xs font-semibold text-slate-300 hover:text-indigo-300 bg-slate-950/60 hover:bg-slate-800/80 border border-slate-800 hover:border-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 active:scale-95 transition-all duration-200">
                            <x-lucide-arrow-left class="w-3.5 h-3.5 shrink-0" />
                            <span>Go to tasks</span>
                        </a>
                    @endauth
                </div>
            </div>

            <header class="space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                        <div class="relative h-16 w-16 sm:h-20 sm:w-20 shrink-0">
                            <div class="absolute -inset-1 rounded-full bg-indigo-500/15 blur-sm pointer-events-none">
                            </div>
                            @if ($user->profile_picture)
                                <img src="{{ asset('storage/' . $user->profile_picture) }}"
                                    alt="{{ $user->displayname }}'s profile picture"
                                    class="relative h-16 w-16 sm:h-20 sm:w-20 rounded-full object-cover border-2 border-indigo-500/50 shadow-lg">
                            @else
                                <div
                                    class="relative h-16 w-16 sm:h-20 sm:w-20 rounded-full bg-slate-800/90 border-2 border-slate-700 flex items-center justify-center shadow-lg">
                                    <x-lucide-user class="h-7 w-7 sm:h-9 sm:w-9 text-slate-400" />
                                </div>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-100 truncate">
                                {{ $user->displayname }}
                            </h1>
                            <p class="text-sm font-medium text-slate-400 truncate mt-0.5">
                                &#64;{{ $user->username }}
                            </p>
                        </div>
                    </div>

                    <span
                        class="self-start sm:self-center shrink-0 inline-flex items-center gap-1.5 text-slate-300 bg-slate-950/70 border border-slate-800 px-3.5 py-1.5 text-xs font-medium rounded-full">
                        <x-lucide-calendar class="w-3.5 h-3.5 text-indigo-400 shrink-0" />
                        <span>Joined {{ $user->created_at->format('F j, Y') }}</span>
                    </span>
                </div>

                <div class="bg-slate-950/60 border border-slate-800/90 rounded-2xl p-4 sm:p-5">
                    <div
                        class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2.5">
                        <x-lucide-id-card class="h-3.5 w-3.5 text-indigo-400/90" />
                        <span>Bio</span>
                    </div>

                    @if (filled($user->bio))
                        <p class="text-sm leading-relaxed text-slate-300 whitespace-pre-line break-words">
                            {{ $user->bio }}
                        </p>
                    @else
                        <p class="text-sm italic text-slate-500">
                            No bio provided yet.
                        </p>
                    @endif
                </div>
            </header>

            <div
                class="mt-6 pt-5 border-t border-slate-800/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
                @guest
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-200">Want your own to-do list?</p>
                        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Create an account to organize tasks and
                            customize your profile.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-xl border border-slate-700 hover:border-slate-600 bg-slate-950/70 hover:bg-slate-800 text-xs sm:text-sm font-semibold text-slate-200 active:scale-95 transition-all duration-200">
                            <x-lucide-log-in class="w-4 h-4 text-slate-400" />
                            <span>Login</span>
                        </a>

                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-xl border-2 border-indigo-500/80 hover:border-indigo-500 bg-transparent hover:bg-indigo-500 text-xs sm:text-sm font-semibold text-indigo-400 hover:text-slate-950 active:scale-95 transition-all duration-200">
                            <x-lucide-user-plus class="w-4 h-4" />
                            <span>Create Account</span>
                        </a>
                    </div>
                @else
                    <p class="text-xs sm:text-sm text-slate-400">
                        Viewing <span class="font-semibold text-slate-200">&#64;{{ $user->username }}</span>
                    </p>

                    <a href="{{ route('tasks.index') }}"
                        class="inline-flex w-full sm:w-auto items-center justify-center gap-2 h-10 px-4 rounded-xl border-2 border-indigo-500/80 hover:border-indigo-500 bg-transparent hover:bg-indigo-500 text-xs sm:text-sm font-semibold text-indigo-400 hover:text-slate-950 active:scale-95 transition-all duration-200 shrink-0">
                        <x-lucide-list-todo class="w-4 h-4" />
                        <span>Go to tasks</span>
                    </a>
                @endguest
            </div>

        </div>
    </main>

    <footer class="w-full max-w-lg sm:max-w-3xl mx-auto text-center text-slate-400 pt-6">
        <div class="flex flex-wrap justify-center items-center gap-3">
            <a class="inline-flex items-center gap-2 rounded-xl py-2 px-4 bg-slate-900/70 hover:bg-slate-900 border border-slate-800 hover:border-indigo-500/60 text-xs sm:text-sm font-medium text-slate-300 hover:text-indigo-400 active:scale-95 transition-all duration-200"
                href="https://github.com/SanityGuy/todolist" target="_blank" rel="noopener noreferrer">
                <x-lucide-code class="h-4 w-4 text-indigo-400" />
                Source Code
            </a>
            <a class="inline-flex items-center gap-2 rounded-xl py-2 px-4 bg-slate-900/70 hover:bg-slate-900 border border-slate-800 hover:border-indigo-500/60 text-xs sm:text-sm font-medium text-slate-300 hover:text-indigo-400 active:scale-95 transition-all duration-200"
                href="https://saweria.co/souyandev" target="_blank" rel="noopener noreferrer">
                <x-lucide-coffee class="h-4 w-4 text-indigo-400" />
                Support Me
            </a>
        </div>
    </footer>
</body>

</html>