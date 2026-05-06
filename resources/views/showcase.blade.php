<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">
            {{ __('Modern Laravel & PHP Showcase') }}
        </h2>
    </x-slot>

    <div
        class="relative overflow-hidden py-10 sm:py-12"
        x-data="{
            step: 0,
            tour: false,
            _tid: null,
            layers: @js($layers),
            go(i) {
                this.step = ((i % this.layers.length) + this.layers.length) % this.layers.length;
            },
            prev() { this.go(this.step - 1); },
            next() { this.go(this.step + 1); },
            toggleTour() {
                if (this.tour) {
                    clearInterval(this._tid);
                    this.tour = false;
                    return;
                }
                this.tour = true;
                this._tid = setInterval(() => { this.next(); }, 2200);
            },
        }"
    >
        <div class="pointer-events-none absolute -right-20 top-10 h-72 w-72 rounded-full bg-indigo-200/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-16 bottom-0 h-64 w-64 rounded-full bg-violet-200/40 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm backdrop-blur sm:p-8">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-600">{{ __('Stack explorer') }}</p>
                <h3 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ __('What this project demonstrates') }}</h3>
                <p class="mt-3 max-w-3xl text-sm leading-relaxed text-slate-600 sm:text-base">
                    {{ __('A practical Laravel application with modern PHP patterns, reactive UX, and confidence through automated tests—now laid out as a walkable architecture strip you can tour.') }}
                </p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800"
                        @click="toggleTour()"
                    >
                        <span x-show="!tour">{{ __('Run the stack') }}</span>
                        <span x-show="tour" x-cloak>{{ __('Pause tour') }}</span>
                        <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide" x-show="tour" x-cloak x-transition>Live</span>
                    </button>
                    <span class="self-center text-xs text-slate-500">{{ __('Use Previous / Next or the numbered nodes to move through the stack.') }}</span>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <p class="text-sm font-medium text-slate-700">{{ __('Click a node or use arrows to see how each concern stacks.') }}</p>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" @click="prev()">{{ __('Previous') }}</button>
                        <button type="button" class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" @click="next()">{{ __('Next') }}</button>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap items-stretch justify-center gap-3 sm:flex-nowrap sm:justify-between" role="tablist" aria-label="{{ __('Architecture layers') }}">
                    @foreach($layers as $i => $layer)
                        <div class="flex items-center gap-2 sm:contents">
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="step === {{ $i }}"
                                class="group relative flex min-w-[5.5rem] flex-1 flex-col items-center gap-2 rounded-2xl border px-2 py-3 text-center transition sm:min-w-0 sm:max-w-[9.5rem] sm:flex-1"
                                :class="step === {{ $i }} ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-500/25' : 'border-slate-200 bg-slate-50 hover:border-slate-300'"
                                @click="go({{ $i }})"
                            >
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br text-sm font-bold text-white shadow-md transition group-hover:scale-105 {{ $layer['panel'] }}">{{ $i + 1 }}</span>
                                <span class="text-[11px] font-semibold leading-tight text-slate-800 sm:text-xs">{{ $layer['title'] }}</span>
                            </button>
                            @if($i < count($layers) - 1)
                                <div class="hidden h-px w-4 shrink-0 bg-gradient-to-r from-slate-300 to-slate-200 sm:block sm:flex-1 sm:max-w-[2rem]" aria-hidden="true"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.15fr,0.85fr]">
                <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-slate-900 p-6 text-white shadow-xl sm:p-8">
                    <div
                        class="pointer-events-none absolute inset-0 opacity-50 transition duration-500"
                        :class="{
                            'bg-gradient-to-br {{ $layers[0]['panel'] }}': step === 0,
                            'bg-gradient-to-br {{ $layers[1]['panel'] }}': step === 1,
                            'bg-gradient-to-br {{ $layers[2]['panel'] }}': step === 2,
                            'bg-gradient-to-br {{ $layers[3]['panel'] }}': step === 3,
                            'bg-gradient-to-br {{ $layers[4]['panel'] }}': step === 4,
                            'bg-gradient-to-br {{ $layers[5]['panel'] }}': step === 5,
                        }"
                    ></div>
                    <div class="relative">
                        <template x-for="(layer, idx) in layers" :key="idx">
                            <div x-show="step === idx" x-transition.opacity.duration.250ms>
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide ring-1" :class="{
                                    '{{ $layers[0]['chip'] }}': idx === 0,
                                    '{{ $layers[1]['chip'] }}': idx === 1,
                                    '{{ $layers[2]['chip'] }}': idx === 2,
                                    '{{ $layers[3]['chip'] }}': idx === 3,
                                    '{{ $layers[4]['chip'] }}': idx === 4,
                                    '{{ $layers[5]['chip'] }}': idx === 5,
                                }">{{ __('Layer') }} <span x-text="idx + 1"></span></span>
                                <h4 class="mt-3 text-2xl font-semibold leading-tight" x-text="layer.title"></h4>
                                <p class="mt-2 text-sm text-white/85" x-text="layer.tagline"></p>
                                <p class="mt-5 text-lg font-medium leading-snug text-white" x-text="layer.practice"></p>
                                <div class="mt-6 rounded-2xl border border-white/20 bg-black/25 px-4 py-3 font-mono text-xs text-emerald-100/90 backdrop-blur-sm">
                                    <span class="text-[10px] font-semibold uppercase tracking-wider text-white/50">{{ __('Where it lives') }}</span>
                                    <p class="mt-1 break-all" x-text="layer.path"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/90 p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">{{ __('Mini map') }}</p>
                        <svg viewBox="0 0 280 200" class="mt-3 h-40 w-full text-slate-300" aria-hidden="true">
                            <path d="M30 160 L90 40 L190 40 L250 160 Z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 6" class="opacity-70" />
                            <circle cx="90" cy="40" r="8" class="text-emerald-500" fill="currentColor" />
                            <circle cx="140" cy="100" r="8" class="text-indigo-500" fill="currentColor" />
                            <circle cx="190" cy="40" r="8" class="text-violet-500" fill="currentColor" />
                            <circle cx="250" cy="160" r="8" class="text-amber-500" fill="currentColor" />
                            <text x="20" y="185" class="fill-slate-400 text-[9px] font-sans">HTTP → App → UI → Store → Tests</text>
                        </svg>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-semibold text-slate-800">{{ __('Prefer the product lens?') }}</p>
                        <p class="mt-2 text-xs text-slate-600">{{ __('Jump back to the narrative pages—each one cross-links here for engineering receipts.') }}</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('features') }}" class="inline-flex rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-500">{{ __('Feature studio') }}</a>
                            <a href="{{ route('roadmap') }}" class="inline-flex rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-800 transition hover:bg-slate-50">{{ __('Roadmap') }}</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('All practices at a glance') }}</p>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($layers as $i => $layer)
                        <button
                            type="button"
                            class="rounded-xl border px-4 py-3 text-left text-sm transition hover:-translate-y-0.5 hover:shadow-md"
                            :class="step === {{ $i }} ? 'border-indigo-400 bg-indigo-50 ring-2 ring-indigo-500/20' : 'border-slate-200 bg-slate-50/80 hover:border-slate-300'"
                            @click="go({{ $i }})"
                        >
                            <span class="text-[11px] font-bold text-slate-500">L{{ $i + 1 }}</span>
                            <p class="mt-1 font-semibold text-slate-900">{{ $layer['practice'] }}</p>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
