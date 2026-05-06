<div>
    <div class="mb-6 rounded-xl border border-indigo-100 bg-indigo-50 p-4">
        <p class="text-sm text-indigo-700">
            {{ __('Choose a table, then sort any column or search within that column. Values come from your CSV (with fallbacks for older imports).') }}
        </p>
    </div>

    @if($activeFileId === null)
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-800">{{ __('Step 1: Choose a table') }}</h3>
            <p class="mt-2 text-sm text-slate-600">{{ __('Select an uploaded CSV. The grid appears after you choose a source file.') }}</p>
            <label class="mt-6 block text-sm font-medium text-slate-700">{{ __('Table (CSV file)') }}</label>
            <select wire:model.live="fileId" class="mt-2 block w-full max-w-xl rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">{{ __('— Select a table —') }}</option>
                @foreach($files as $file)
                    <option value="{{ $file->id }}">{{ $file->filename }} @if($file->display_row_count !== null) ({{ $file->display_row_count }} {{ __('rows') }}) @endif</option>
                @endforeach
            </select>
            @if($files->isEmpty())
                <p class="mt-4 text-sm text-amber-700">{{ __('No CSV files yet. Upload one from Admin CSV.') }}</p>
            @endif
        </div>
    @else
        <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:gap-4">
                <div>
                    <label class="block text-xs font-medium uppercase tracking-wide text-slate-500">{{ __('Table') }}</label>
                    <select wire:model.live="fileId" class="mt-1 block w-full min-w-[14rem] rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="">{{ __('— Change table —') }}</option>
                        @foreach($files as $file)
                            <option value="{{ $file->id }}">{{ $file->filename }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="button" wire:click="clearColumnControls" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">
                    {{ __('Reset column controls') }}
                </button>
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        @foreach($dynamicHeaders as $index => $header)
                            <th class="min-w-[11rem] px-3 py-2 text-left align-top">
                                <button
                                    type="button"
                                    wire:click="sortByIndex({{ $index }})"
                                    class="flex w-full items-center justify-between gap-2 rounded-md px-1 py-1 text-left hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                                    title="{{ __('Sort by this column') }}"
                                >
                                    <span class="text-xs font-semibold uppercase tracking-wide text-gray-700">{{ $header }}</span>
                                    <span class="shrink-0 text-indigo-600" aria-hidden="true">
                                        @if($sortColumn === $header)
                                            <span class="text-sm font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                        @else
                                            <span class="text-sm text-gray-400">↕</span>
                                        @endif
                                    </span>
                                </button>
                                <input
                                    type="text"
                                    wire:model.live.debounce.300ms="columnSearch.{{ $index }}"
                                    placeholder="{{ __('Search…') }}"
                                    class="mt-2 block w-full rounded border-gray-300 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                />
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($csv_data as $row)
                        <tr>
                            @foreach($dynamicHeaders as $index => $header)
                                <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-900">
                                    {{ $this->csvCell($row, $index) }}
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ max(count($dynamicHeaders), 1) }}" class="px-6 py-8 text-center text-sm text-gray-500">
                                {{ __('No rows match the current search.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $csv_data->links() }}
        </div>
    @endif
</div>
