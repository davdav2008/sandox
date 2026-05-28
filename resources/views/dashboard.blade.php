<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
            {{ __('Laravel 13 + PHP 8.3 Showcase') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-600 text-white rounded-2xl shadow-lg p-8">
                <h3 class="text-2xl font-semibold">{{ __('Modern CSV Intelligence Portal') }}</h3>
                <p class="mt-2 text-indigo-100">{{ __('Showcasing service-layer architecture, reactive Livewire data exploration, robust validation, and production-like tests.') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-4">
                <a href="{{ route('admin.csv.index') }}" class="block rounded-xl bg-white shadow-sm border border-slate-200 p-5 hover:shadow-md transition">
                    <p class="text-sm text-slate-500">{{ __('Admin') }}</p>
                    <h4 class="text-lg font-semibold text-slate-800">{{ __('Upload CSV') }}</h4>
                    <p class="mt-2 text-sm text-slate-600">{{ __('File hash tracking, change detection, and parsed header persistence.') }}</p>
                </a>
                <a href="{{ route('csv.data') }}" class="block rounded-xl bg-white shadow-sm border border-slate-200 p-5 hover:shadow-md transition">
                    <p class="text-sm text-slate-500">{{ __('Client') }}</p>
                    <h4 class="text-lg font-semibold text-slate-800">{{ __('Dynamic Data Table') }}</h4>
                    <p class="mt-2 text-sm text-slate-600">{{ __('Reactive filtering, searching, sorting and source-file awareness.') }}</p>
                </a>
                <a href="{{ route('features') }}" class="block rounded-xl bg-white shadow-sm border border-slate-200 p-5 hover:shadow-md transition">
                    <p class="text-sm text-slate-500">{{ __('CV Focus') }}</p>
                    <h4 class="text-lg font-semibold text-slate-800">{{ __('Feature Studio') }}</h4>
                    <p class="mt-2 text-sm text-slate-600">{{ __('Interactive breakdown of ingest, exploration, and quality capabilities.') }}</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
