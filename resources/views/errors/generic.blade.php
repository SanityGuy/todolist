<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Error {{ $code }} | To-Do List</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-center py-10 sm:py-14 px-4 antialiased selection:bg-indigo-500/30 selection:text-indigo-200">

    <main class="w-full max-w-sm mx-auto sm:max-w-xl">
        <div
            class="bg-slate-900/90 border border-slate-800/90 rounded-2xl shadow-2xl shadow-black/40 overflow-hidden p-5 sm:p-7">

            <header>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <x-lucide-exclamation-mark
                            class="shrink-0 w-16 h-16 rounded-full p-3 text-rose-500 bg-slate-800 border-2 border-slate-700/80 hover:border-indigo-500 transition-colors duration-300" />
                        <div class="min-w-0">
                            <h1 class="text-xl font-bold tracking-tight text-slate-100 truncate">
                                Error {{ $code }}
                            </h1>
                            <p class="text-sm font-medium text-slate-400 truncate">
                                {{ $message }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ url('/') }}"
                        class="shrink-0 w-full sm:max-w-fit self-start sm:self-center inline-flex items-center justify-center gap-2 rounded-xl py-2 px-3.5 bg-slate-900/90 hover:bg-indigo-500 border-2 border-indigo-500 hover:border-indigo-600 text-indigo-500 hover:text-slate-900/90 text-sm font-bold whitespace-nowrap active:scale-95 transition duration-300 ease">
                        <x-lucide-home class="shrink-0 w-4 h-4" />
                        <span>Back to home</span>
                    </a>
                </div>
            </header>

        </div>
    </main>
</body>

</html>
