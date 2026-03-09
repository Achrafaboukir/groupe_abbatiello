<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Franchise Platform') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <main class="mx-auto flex min-h-screen w-full max-w-7xl flex-col px-6 py-10 lg:px-10">
        <header class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-amber-400">Franchise Network</p>
                <h1 class="mt-2 text-2xl font-semibold">Groupe Abbatiello Platform</h1>
            </div>
            <a
                href="{{ url('/admin/login') }}"
                class="rounded-lg bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-amber-300"
            >
                Admin Login
            </a>
        </header>

        <section class="mt-12 grid gap-6 lg:grid-cols-3">
            <article class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Module</p>
                <h2 class="mt-2 text-xl font-semibold">Brands</h2>
                <p class="mt-3 text-sm text-slate-300">Manage brand identity, sender settings, links, and design configuration.</p>
                <a href="{{ url('/admin/brands') }}" class="mt-5 inline-flex text-sm font-medium text-amber-400 hover:text-amber-300">Open Brands →</a>
            </article>

            <article class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Module</p>
                <h2 class="mt-2 text-xl font-semibold">Stores</h2>
                <p class="mt-3 text-sm text-slate-300">Handle franchise locations, hierarchy, project type, and contact details.</p>
                <a href="{{ url('/admin/stores') }}" class="mt-5 inline-flex text-sm font-medium text-amber-400 hover:text-amber-300">Open Stores →</a>
            </article>

            <article class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Module</p>
                <h2 class="mt-2 text-xl font-semibold">Users</h2>
                <p class="mt-3 text-sm text-slate-300">Assign people to a brand/store and track role, lifecycle, and locale settings.</p>
                <a href="{{ url('/admin/users') }}" class="mt-5 inline-flex text-sm font-medium text-amber-400 hover:text-amber-300">Open Users →</a>
            </article>
        </section>

        <section class="mt-8 rounded-2xl border border-slate-800 bg-slate-900/50 p-6">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Quick note</h3>
            <p class="mt-2 text-sm text-slate-300">
                If styles do not appear, start Vite with <span class="font-semibold text-slate-100">npm run dev</span>
                or build assets once with <span class="font-semibold text-slate-100">npm run build</span>.
            </p>
        </section>
    </main>
</body>
</html>
