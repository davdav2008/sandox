<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} · Features</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.ts'])
    @endif
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    <div class="relative min-h-screen overflow-hidden">
        <div class="pointer-events-none absolute -right-32 top-0 h-[420px] w-[420px] rounded-full bg-violet-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-[380px] w-[520px] rounded-full bg-emerald-200/35 blur-3xl"></div>

        @include('layouts.navigation')

        <main
            class="relative mx-auto max-w-6xl px-4 pb-16 pt-6"
            x-data="{
                stage: 0,
                lens: 'all',
                stages: @js($stages),
            }"
        >
            <a href="{{ route('home') }}" class="text-sm font-medium text-indigo-600 transition hover:text-indigo-500">← Back to home</a>

            <header class="mt-6 grid gap-8 lg:grid-cols-[1.15fr,0.85fr] lg:items-center">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-600">Feature studio</p>
                    <h1 class="mt-2 text-3xl font-semibold tracking-tight md:text-4xl">Click the workflow—watch the product come alive.</h1>
                    <p class="mt-3 max-w-2xl text-slate-600 md:text-lg">This is not a brochure. Use the stage controls and lens chips to see how ingest, exploration, and engineering discipline stack into one CSV intelligence loop.</p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach (['all' => 'All signals', 'import' => 'Import', 'explore' => 'Explore', 'quality' => 'Quality'] as $id => $label)
                            <button
                                type="button"
                                class="rounded-full border px-4 py-1.5 text-sm font-semibold transition"
                                :class="lens === '{{ $id }}' ? 'border-indigo-600 bg-indigo-600 text-white shadow-md shadow-indigo-600/25' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'"
                                @click="lens = '{{ $id }}'"
                            >{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
                <div class="relative rounded-3xl border border-slate-200/80 bg-gradient-to-br from-white to-slate-50 p-6 shadow-lg shadow-slate-900/5">
                    <svg viewBox="0 0 320 200" class="h-44 w-full text-slate-300 md:h-52" aria-hidden="true">
                        <defs>
                            <linearGradient id="featFlow" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#34d399" />
                                <stop offset="50%" stop-color="#6366f1" />
                                <stop offset="100%" stop-color="#a78bfa" />
                            </linearGradient>
                        </defs>
                        <path d="M20 120 C 90 40, 140 180, 200 100 S 300 40, 300 120" fill="none" stroke="url(#featFlow)" stroke-width="3" stroke-linecap="round" stroke-dasharray="8 10" class="opacity-80" />
                        <circle cx="40" cy="110" r="6" class="text-emerald-500" fill="currentColor" />
                        <circle cx="180" cy="95" r="6" class="text-indigo-500" fill="currentColor" />
                        <circle cx="280" cy="115" r="6" class="text-violet-500" fill="currentColor" />
                    </svg>
                    <p class="text-center text-xs font-medium uppercase tracking-wider text-slate-500">Constellation map</p>
                    <p class="mt-1 text-center text-sm text-slate-600">Three anchors—ingest, explore, assure—keep complex CSV work legible.</p>
                </div>
            </header>

            <section class="mt-12 rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-xl shadow-slate-900/5 backdrop-blur md:p-8">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold tracking-tight">Interactive pipeline</h2>
                        <p class="text-sm text-slate-600">Select a stage. The detail panel cross-fades so you can narrate the flow live.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($stages as $i => $s)
                            <button
                                type="button"
                                @click="stage = {{ $i }}"
                                class="relative flex items-center gap-2 rounded-2xl border px-4 py-2 text-sm font-semibold transition"
                                :class="stage === {{ $i }} ? 'border-indigo-600 bg-indigo-50 text-indigo-900 ring-2 ring-indigo-500/20' : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-300'"
                            >
                                <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold text-white
                                    {{ $s['accent'] === 'emerald' ? 'bg-emerald-500' : ($s['accent'] === 'indigo' ? 'bg-indigo-500' : 'bg-violet-500') }}">{{ $i + 1 }}</span>
                                {{ $s['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 grid gap-6 lg:grid-cols-[1fr,1.1fr]">
                    <div class="relative overflow-hidden rounded-2xl border border-slate-100 bg-slate-900 p-6 text-white">
                        <div class="absolute inset-0 opacity-40" :class="{
                            'bg-gradient-to-br from-emerald-600 to-teal-800': stage === 0,
                            'bg-gradient-to-br from-indigo-600 to-violet-800': stage === 1,
                            'bg-gradient-to-br from-violet-600 to-fuchsia-800': stage === 2
                        }"></div>
                        <div class="relative space-y-4">
                            <template x-for="(s, idx) in stages" :key="s.id">
                                <div x-show="stage === idx" x-transition.opacity.duration.200ms>
                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/70" x-text="'Stage ' + (idx + 1)"></p>
                                    <h3 class="mt-1 text-2xl font-semibold leading-tight" x-text="s.headline"></h3>
                                    <p class="mt-2 text-sm text-white/85" x-text="s.copy"></p>
                                </div>
                            </template>
                            <div class="grid gap-3 pt-2">
                                <template x-for="(s, idx) in stages" :key="'b-' + s.id">
                                    <div class="space-y-2" x-show="stage === idx" x-transition.opacity.duration.200ms>
                                        <template x-for="line in s.bullets" :key="line">
                                            <div class="flex items-start gap-2 rounded-xl bg-white/10 px-3 py-2 text-sm text-white/90 ring-1 ring-white/15">
                                                <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-300"></span>
                                                <span x-text="line"></span>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 p-6 transition duration-300 ease-out">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Lens preview</p>
                        <p class="mt-2 text-sm text-slate-600">Tiles respect your lens chips. Combine with stages to stress ingest reliability, analyst speed, or engineering hygiene.</p>
                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            @foreach ($tiles as $t)
                                <div
                                    class="rounded-xl border border-white bg-white p-4 shadow-sm ring-1 ring-slate-100 transition hover:-translate-y-0.5 hover:shadow-md"
                                    x-show="lens === 'all' || lens === '{{ $t['category'] }}'"
                                    x-transition.opacity.duration.150ms
                                >
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-indigo-600">{{ $t['tag'] }}</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $t['title'] }}</p>
                                    <p class="mt-1 text-xs text-slate-600">{{ $t['detail'] }}</p>
                                    <p class="mt-3 text-[11px] font-semibold text-slate-400">{{ $t['stat'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section class="mt-10 grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-emerald-50/40 p-5 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12"/><path d="M8 11l4 4 4-4"/><path d="M4 21h16"/></svg>
                    </div>
                    <h3 class="mt-3 font-semibold">Grounded uploads</h3>
                    <p class="mt-2 text-sm text-slate-600">Private storage, validation, and dedupe keep the corpus honest before anyone slices it.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-indigo-50/40 p-5 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M7 8h6M7 12h10M7 16h4"/></svg>
                    </div>
                    <h3 class="mt-3 font-semibold">Analyst-grade grid</h3>
                    <p class="mt-2 text-sm text-slate-600">Livewire keeps interactions snappy so filtering feels like an instrument, not a page reload.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-violet-50/40 p-5 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-500 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                    </div>
                    <h3 class="mt-3 font-semibold">Confidence layer</h3>
                    <p class="mt-2 text-sm text-slate-600">Tests and service seams mean you can extend imports without fearing silent regressions.</p>
                </div>
            </section>

            <p class="mt-10 text-center text-sm text-slate-500">Want the engineering receipts? <a href="{{ route('showcase') }}" class="font-semibold text-indigo-600 hover:text-indigo-500">Open the showcase →</a></p>
        </main>
    </div>
</body>
</html>
