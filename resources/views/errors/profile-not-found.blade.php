<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Profile not found!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-center py-10 sm:py-14 px-4 antialiased selection:bg-indigo-500/30 selection:text-indigo-200">

    <main class="w-full max-w-xl mx-auto">
        <div
            class="bg-slate-900/90 border border-slate-800/90 rounded-2xl shadow-2xl shadow-black/40 overflow-hidden p-5 sm:p-7">

            <header class="pb-5 border-b border-slate-800/80">
                <div class="flex items-center gap-3.5 min-w-0">
                    <x-lucide-x
                        class="shrink-0 w-16 h-16 rounded-full p-3 text-rose-500 bg-slate-800 border-2 border-slate-700/80 hover:border-indigo-500 transition-colors duration-300" />
                    <div class="min-w-0">
                        <h1 class="text-xl font-bold tracking-tight text-slate-100 truncate">
                            Profile not found!
                        </h1>
                        <p class="text-sm font-medium text-slate-400 truncate">
                            We cannot find any users with that username!
                        </p>
                    </div>
                </div>
            </header>

            <form
                onsubmit="event.preventDefault(); const u = this.username.value.trim().replace(/^@/, ''); if (u) window.location.href = '{{ url('/profile') }}/' + encodeURIComponent(u);"
                class="pt-5">
                <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                    Try another username
                </label>
                <div class="flex flex-col sm:flex-row gap-2.5">
                    <div class="relative flex-1">
                        <span
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500 font-semibold select-none">
                            @
                        </span>
                        <input type="text" id="username" name="username" required autofocus
                            placeholder="Enter username..."
                            class="w-full rounded-xl bg-slate-950/80 border-2 border-slate-800 focus:border-indigo-500 focus:outline-none pl-8 pr-3.5 py-2 text-sm font-medium text-slate-100 placeholder:text-slate-500 transition-colors duration-200">
                    </div>
                    <button type="submit"
                        class="shrink-0 inline-flex items-center justify-center gap-2 rounded-xl py-2 px-4 bg-slate-900/90 hover:bg-indigo-500 border-2 border-indigo-500 hover:border-indigo-600 text-indigo-500 hover:text-slate-900/90 text-sm font-bold whitespace-nowrap active:scale-95 transition duration-300 ease cursor-pointer">
                        <x-lucide-search class="shrink-0 w-4 h-4" />
                        <span>Find profile</span>
                    </button>
                </div>
            </form>

        </div>
    </main>
</body>

</html>