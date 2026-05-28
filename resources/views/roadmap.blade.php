<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} · Roadmap</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.ts'])
    @endif
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    <div class="relative min-h-screen overflow-hidden">
        <div class="pointer-events-none absolute inset-x-0 -top-40 mx-auto h-[420px] max-w-4xl rounded-full bg-indigo-200/35 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 right-0 h-72 w-72 rounded-full bg-fuchsia-200/30 blur-3xl"></div>

        @include('layouts.navigation')

        <main
            class="relative mx-auto max-w-5xl px-4 pb-20 pt-6"
            x-data="{
                pulse: null,
                boosts: @json(array_fill(0, count($roadmapItems), 0)),
                sparkOpen: null,
                toggleSpark(i) { this.sparkOpen = this.sparkOpen === i ? null : i; },
                nudge(i) {
                    this.boosts[i] = (this.boosts[i] || 0) + 1;
                    this.pulse = i;
                    setTimeout(() => { this.pulse = null; }, 420);
                }
            }"
        >
            <a href="{{ route('home') }}" class="text-sm font-medium text-indigo-600 transition hover:text-indigo-500">← Back to home</a>

            <header class="mt-6 text-center md:text-left">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-indigo-600">Product roadmap</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight md:text-4xl">Delivery horizon you can play with</h1>
                <p class="mx-auto mt-3 max-w-2xl text-slate-600 md:mx-0 md:text-lg">Walk the gradient timeline, reveal each spark line, and tap “signal boost” to rehearse which initiative deserves airtime—local-only fun that still clarifies priorities.</p>
            </header>

            <div class="mt-10 grid gap-8 lg:grid-cols-[0.35fr,1fr]">
                <aside class="space-y-4 rounded-3xl border border-slate-200 bg-white/80 p-5 shadow-sm backdrop-blur">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Legend</h2>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            <span class="font-medium text-slate-800">Committed</span>
                            <span class="text-slate-500">— resourcing aligned</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-indigo-500"></span>
                            <span class="font-medium text-slate-800">Planned</span>
                            <span class="text-slate-500">— scoped, not locked</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                            <span class="font-medium text-slate-800">Exploring</span>
                            <span class="text-slate-500">— discovery in motion</span>
                        </li>
                    </ul>
                    <div class="rounded-2xl bg-slate-900 p-4 text-white">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/60">Momentum meter</p>
                        <p class="mt-2 text-sm text-white/85">Boost tallies stay in this tab—use them to mirror your own scoring sheet or PM tool.</p>
                    </div>
                </aside>

                <div class="relative pl-6 md:pl-10">
                    <div class="absolute left-[11px] top-2 bottom-2 w-px bg-gradient-to-b from-emerald-400 via-indigo-400 to-amber-300 md:left-[19px]" aria-hidden="true"></div>

                    <div class="space-y-6">
                        @foreach($roadmapItems as $index => $item)
                            @php
                                $ring = match($item['status']) {
                                    'committed' => 'ring-emerald-500/30 border-emerald-200',
                                    'planned' => 'ring-indigo-500/25 border-indigo-200',
                                    default => 'ring-amber-400/30 border-amber-200',
                                };
                                $dot = match($item['status']) {
                                    'committed' => 'bg-emerald-500 shadow-emerald-500/40',
                                    'planned' => 'bg-indigo-500 shadow-indigo-500/40',
                                    default => 'bg-amber-400 shadow-amber-400/40',
                                };
                                $badge = match($item['status']) {
                                    'committed' => 'bg-emerald-50 text-emerald-800 ring-emerald-100',
                                    'planned' => 'bg-indigo-50 text-indigo-800 ring-indigo-100',
                                    default => 'bg-amber-50 text-amber-900 ring-amber-100',
                                };
                            @endphp
                            <article
                                class="relative rounded-2xl border bg-white/90 p-5 shadow-sm ring-1 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg {{ $ring }}"
                                :class="{ 'ring-4 ring-indigo-300/60': pulse === {{ $index }} }"
                            >
                                <div class="absolute -left-[25px] top-6 flex h-5 w-5 items-center justify-center rounded-full border-2 border-white {{ $dot }} shadow md:-left-[33px]">
                                    <span class="h-2 w-2 rounded-full bg-white/90"></span>
                                </div>
                                <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wide ring-1 {{ $badge }}">{{ $item['status'] }}</span>
                                            <span class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">{{ $item['horizon'] }}</span>
                                            <span class="text-[11px] font-semibold text-slate-500">Impact: {{ $item['impact'] }}</span>
                                        </div>
                                        <h2 class="mt-2 text-xl font-semibold tracking-tight">{{ $item['title'] }}</h2>
                                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['detail'] }}</p>
                                    </div>
                                    <div class="flex shrink-0 flex-col items-stretch gap-2 md:items-end">
                                        <button
                                            type="button"
                                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-slate-800"
                                            @click="nudge({{ $index }})"
                                        >
                                            <span>Signal boost</span>
                                            <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-bold" x-text="boosts[{{ $index }}] || 0"></span>
                                        </button>
                                        <button
                                            type="button"
                                            class="text-xs font-semibold text-indigo-600 transition hover:text-indigo-500"
                                            @click="toggleSpark({{ $index }})"
                                            x-text="sparkOpen === {{ $index }} ? 'Hide spark' : 'Why it matters'"
                                        ></button>
                                    </div>
                                </div>
                                <div
                                    class="mt-4 overflow-hidden rounded-xl border border-dashed border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-700"
                                    x-cloak
                                    x-show="sparkOpen === {{ $index }}"
                                    x-transition.opacity.duration.200ms
                                >
                                    <span class="font-semibold text-slate-900">Spark:</span> {{ $item['spark'] }}
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>

            <section class="mt-12 rounded-3xl border border-slate-200 bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 p-[1px] shadow-xl">
                <div class="rounded-[calc(1.5rem-1px)] bg-white px-6 py-8 md:px-10">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-xl font-semibold tracking-tight">Ship shape checklist</h3>
                            <p class="mt-2 text-sm text-slate-600">Each card ties to a user-visible outcome—not a vague epic. Pair boosts with your own scoring in spreadsheets or PM tools.</p>
                        </div>
                        <a href="{{ route('features') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">See what already ships</a>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
