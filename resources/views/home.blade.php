<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} · CSV Intelligence Portal</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    <div class="relative min-h-screen overflow-hidden">
        <div class="pointer-events-none absolute inset-x-0 -top-48 mx-auto h-[480px] w-[900px] rounded-full bg-indigo-200/30 blur-3xl"></div>

        <header class="relative border-b border-slate-200/80 bg-white/80 backdrop-blur">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-4">
                <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight">CSV Intelligence Portal</a>
                <nav class="flex items-center gap-5 text-sm font-medium text-slate-600">
                    <a href="{{ route('features') }}" class="transition hover:text-slate-900">Features</a>
                    <a href="{{ route('roadmap') }}" class="transition hover:text-slate-900">Roadmap</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-white shadow-sm transition hover:bg-indigo-500">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="transition hover:text-slate-900">Log in</a>
                        <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-white shadow-sm transition hover:bg-indigo-500">Get started</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="relative mx-auto flex w-full max-w-6xl flex-col gap-12 px-4 py-14 md:py-16">
            <section class="rounded-3xl bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-600 p-8 text-white shadow-xl md:p-12">
                <div class="grid gap-8 md:grid-cols-[1.4fr,1fr] md:items-end">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-indigo-100">Data workflow platform</p>
                        <h1 class="mt-3 text-3xl font-semibold leading-tight md:text-5xl">Make CSV imports clear, traceable, and decision-ready.</h1>
                        <p class="mt-4 max-w-2xl text-indigo-100 md:text-lg">A focused experience for teams that need reliable upload validation, immutable file history, and effortless data exploration in one place.</p>

                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            @auth
                                <a href="{{ route('dashboard') }}" class="rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-50">Open dashboard</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-white/40 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Log out</button>
                                </form>
                            @else
                                <a href="{{ route('register') }}" class="rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-50">Create account</a>
                                <a href="{{ route('login') }}" class="rounded-lg border border-white/40 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Sign in</a>
                            @endauth
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/20 bg-white/10 p-5 backdrop-blur-sm">
                        <p class="text-sm font-medium text-indigo-100">Workflow snapshot</p>
                        <ol class="mt-3 space-y-2 text-sm text-indigo-50">
                            <li>1. Upload and validate CSV structure</li>
                            <li>2. Track files with immutable hash history</li>
                            <li>3. Analyze rows with reactive filtering tools</li>
                        </ol>
                    </div>
                </div>
            </section>

            <section
                class="space-y-5"
                x-data="{ active: null }"
            >
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-2xl font-semibold tracking-tight">Why teams choose this composition</h2>
                        <p class="mt-1 text-sm text-slate-600">Hover or focus a card to expand the story—then jump into the interactive studio.</p>
                    </div>
                    <a href="{{ route('features') }}" class="shrink-0 text-sm font-semibold text-indigo-600 transition hover:text-indigo-500">Open feature studio →</a>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    @foreach($highlights as $i => $card)
                        <article
                            class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-transparent transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:ring-indigo-200/60 focus-within:ring-indigo-300"
                            @mouseenter="active = {{ $i }}"
                            @mouseleave="active = null"
                            @focusin="active = {{ $i }}"
                            @focusout="active = null"
                        >
                            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $card['gradient'] }} opacity-90"></div>
                            <div class="p-6">
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="text-lg font-semibold tracking-tight text-slate-900">{{ $card['title'] }}</h3>
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-slate-500 transition group-hover:bg-indigo-50 group-hover:text-indigo-700">Live</span>
                                </div>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $card['body'] }}</p>
                                <div
                                    class="grid transition-[grid-template-rows] duration-300 ease-out"
                                    :class="active === {{ $i }} ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"
                                >
                                    <div class="min-h-0 overflow-hidden">
                                        <a href="{{ $card['href'] }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 transition hover:text-indigo-500">
                                            {{ $card['cta'] }}
                                            <span aria-hidden="true">↗</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="grid gap-0 md:grid-cols-[1.1fr,0.9fr]">
                    <div class="p-6 md:p-8">
                        <h3 class="text-xl font-semibold tracking-tight">Plan with confidence</h3>
                        <p class="mt-2 text-sm text-slate-600 md:text-base">Momentum bars are directional hints, not commitments—pair them with the interactive roadmap to rehearse priorities.</p>
                        <a href="{{ route('roadmap') }}" class="mt-6 inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Explore the roadmap</a>
                    </div>
                    <div class="relative border-t border-slate-100 bg-slate-50/80 p-6 md:border-l md:border-t-0 md:p-8">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Horizon pulse</p>
                        <ul class="mt-4 space-y-4">
                            @foreach($roadmapPreview as $row)
                                <li>
                                    <div class="flex items-center justify-between gap-3 text-sm font-medium text-slate-800">
                                        <span>{{ $row['label'] }}</span>
                                        <span class="tabular-nums text-xs text-slate-500">{{ $row['momentum'] }}%</span>
                                    </div>
                                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-200/80">
                                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 via-violet-500 to-fuchsia-500 transition-all duration-700 ease-out" style="width: {{ $row['momentum'] }}%"></div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
