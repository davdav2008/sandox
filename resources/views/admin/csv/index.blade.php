<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
            {{ __('Upload CSV') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="mb-4 text-sm font-medium text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 text-sm font-medium text-red-600">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.csv.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <x-input-label for="csv_file" :value="__('CSV File')" />
                            <input id="csv_file" class="block mt-1 w-full" type="file" name="csv_file" accept=".csv,text/csv" required />
                            <p class="mt-1 text-xs text-slate-500">Maximum file size: 100 MB.</p>
                            <x-input-error :messages="$errors->get('csv_file')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Upload') }}
                            </x-primary-button>
                        </div>
                    </form>

                    <div class="mt-8">
                        <h3 class="text-lg font-medium">Expected CSV Format:</h3>
                        <p class="text-sm text-gray-600">name, email, category, amount, date</p>
                    </div>

                    <div class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <h3 class="text-lg font-semibold text-slate-800">Generate example CSV</h3>
                        <p class="mt-1 text-sm text-slate-600">
                            Leave entries empty for random size (30-120 rows). Columns are randomized between 5 and 12.
                        </p>

                        <form action="{{ route('admin.csv.example') }}" method="GET" class="mt-4 flex flex-col md:flex-row md:items-end gap-3">
                            <div>
                                <x-input-label for="entries" :value="__('Fixed entries (optional)')" />
                                <input
                                    id="entries"
                                    name="entries"
                                    type="number"
                                    min="1"
                                    max="{{ $maxGeneratedEntries }}"
                                    value="{{ old('entries') }}"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="e.g. 80"
                                />
                                <p class="mt-1 text-xs text-slate-500">Max: {{ number_format($maxGeneratedEntries) }} rows.</p>
                                <x-input-error :messages="$errors->get('entries')" class="mt-2" />
                            </div>

                            <x-primary-button>
                                {{ __('Download Example CSV') }}
                            </x-primary-button>
                        </form>
                    </div>

                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-slate-800">Recent Uploads</h3>
                        <div class="mt-3 space-y-2">
                            @forelse($recentFiles as $uploaded)
                                <div class="rounded-lg border border-slate-200 p-3 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                                    <div>
                                        <p class="font-medium text-slate-800">{{ $uploaded->filename }}</p>
                                        <p class="text-xs text-slate-500">Rows: {{ $uploaded->row_count }} · Uploaded: {{ $uploaded->uploaded_at?->diffForHumans() ?? 'N/A' }}</p>
                                    </div>
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                                        Hash: {{ substr($uploaded->hash, 0, 12) }}...
                                    </span>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">No files uploaded yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
