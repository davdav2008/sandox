<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CsvController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'highlights' => [
            [
                'title' => 'Import pipeline',
                'body' => 'Validation, dedupe, and hash-backed traceability so every file has a story you can audit.',
                'gradient' => 'from-emerald-500 to-teal-600',
                'href' => route('features'),
                'cta' => 'Tour the pipeline',
            ],
            [
                'title' => 'Live data table',
                'body' => 'Search, sort, and filter rows reactively—built for analysts who hate waiting on exports.',
                'gradient' => 'from-indigo-500 to-violet-600',
                'href' => route('features'),
                'cta' => 'See capabilities',
            ],
            [
                'title' => 'What ships next',
                'body' => 'A transparent horizon of analytics, presets, and import diagnostics you can react to early.',
                'gradient' => 'from-amber-500 to-orange-600',
                'href' => route('roadmap'),
                'cta' => 'Open roadmap',
            ],
        ],
        'roadmapPreview' => [
            ['label' => 'Analytics overview', 'momentum' => 72],
            ['label' => 'Saved table presets', 'momentum' => 54],
            ['label' => 'Import quality insights', 'momentum' => 41],
        ],
    ]);
})->name('home');

Route::get('/features', function () {
    return view('features', [
        'stages' => [
            [
                'id' => 'ingest',
                'label' => 'Ingest',
                'headline' => 'Files land with guardrails',
                'copy' => 'Admins upload through validated requests; duplicates are caught before they pollute history.',
                'bullets' => ['Form Request rules for shape & types', 'Private disk storage + visibility controls', 'Recent uploads surfaced for quick triage'],
                'accent' => 'emerald',
            ],
            [
                'id' => 'explore',
                'label' => 'Explore',
                'headline' => 'Tables that feel like instruments',
                'copy' => 'Clients interrogate rows with Livewire-powered filters, sorts, and search—no CSV re-download dance.',
                'bullets' => ['Reactive grid tuned for scan speed', 'Source-file context per dataset', 'Sorting that respects typed columns'],
                'accent' => 'indigo',
            ],
            [
                'id' => 'assure',
                'label' => 'Assure',
                'headline' => 'Engineering you can extend',
                'copy' => 'Services, DTOs, and tests sketch a boundary so new behaviors slot in without rewiring everything.',
                'bullets' => ['Service layer for import orchestration', 'DTOs for predictable boundaries', 'Feature + Livewire coverage'],
                'accent' => 'violet',
            ],
        ],
        'tiles' => [
            ['tag' => 'Import', 'title' => 'Hash immutability', 'detail' => 'SHA-256 fingerprints detect tampering and accidental re-uploads.', 'stat' => '256-bit', 'category' => 'import'],
            ['tag' => 'Import', 'title' => 'Validation theater', 'detail' => 'Errors bubble with constraints that humans can act on—not stack traces.', 'stat' => 'Live', 'category' => 'import'],
            ['tag' => 'Explore', 'title' => 'Reactive lens', 'detail' => 'Combine search + filters without round trips; the UI stays crisp.', 'stat' => '<200ms feel', 'category' => 'explore'],
            ['tag' => 'Explore', 'title' => 'Source awareness', 'detail' => 'Every row remembers which upload it rode in on.', 'stat' => 'Traceable', 'category' => 'explore'],
            ['tag' => 'Quality', 'title' => 'Test-backed flows', 'detail' => 'Feature + Livewire tests lock the happy paths you rely on in demos.', 'stat' => 'CI-ready', 'category' => 'quality'],
            ['tag' => 'Quality', 'title' => 'Modern Laravel seams', 'detail' => 'Scopes, casts, and relations keep queries expressive, not clever.', 'stat' => 'Maintainable', 'category' => 'quality'],
        ],
    ]);
})->name('features');

Route::get('/roadmap', function () {
    return view('roadmap', [
        'roadmapItems' => [
            [
                'title' => 'Analytics overview',
                'detail' => 'Add KPI widgets (total rows, categories, date ranges) to improve at-a-glance reporting.',
                'status' => 'committed',
                'horizon' => 'Near term',
                'impact' => 'High',
                'spark' => 'Turns the grid into a briefing room.',
            ],
            [
                'title' => 'Saved table presets',
                'detail' => 'Allow users to save and restore common filters/sorts for faster repeated analysis.',
                'status' => 'planned',
                'horizon' => 'Mid term',
                'impact' => 'Medium',
                'spark' => 'Repeatable workflows without macros.',
            ],
            [
                'title' => 'Import quality insights',
                'detail' => 'Surface row-level error summaries and validation trends after each upload.',
                'status' => 'exploring',
                'horizon' => 'Research',
                'impact' => 'High',
                'spark' => 'Makes messy files legible at a glance.',
            ],
        ],
    ]);
})->name('roadmap');

Route::get('/showcase', function () {
    return view('showcase', [
        'layers' => [
            [
                'title' => 'Request boundary',
                'tagline' => 'Reject bad shapes before they touch your domain.',
                'practice' => 'Form Request validation with clear constraints',
                'path' => 'app/Http/Requests · FormRequest',
                'panel' => 'from-emerald-600 to-teal-800',
                'chip' => 'bg-emerald-100 text-emerald-900 ring-emerald-200',
            ],
            [
                'title' => 'Application services',
                'tagline' => 'Keep controllers thin; let services own the import story.',
                'practice' => 'Service Layer + DTOs for CSV imports',
                'path' => 'app/Services · DTOs',
                'panel' => 'from-teal-600 to-cyan-800',
                'chip' => 'bg-teal-100 text-teal-900 ring-teal-200',
            ],
            [
                'title' => 'Persistence intelligence',
                'tagline' => 'Let the model layer speak in domain terms, not SQL soup.',
                'practice' => 'Eloquent casts/scopes and relation-driven querying',
                'path' => 'app/Models · scopes & casts',
                'panel' => 'from-indigo-600 to-blue-800',
                'chip' => 'bg-indigo-100 text-indigo-900 ring-indigo-200',
            ],
            [
                'title' => 'Reactive surface',
                'tagline' => 'Ship table UX that feels instant without SPA overhead.',
                'practice' => 'Livewire reactive search/filter/sort UX',
                'path' => 'app/Livewire · full-page & nested components',
                'panel' => 'from-violet-600 to-purple-800',
                'chip' => 'bg-violet-100 text-violet-900 ring-violet-200',
            ],
            [
                'title' => 'Integrity trail',
                'tagline' => 'Treat uploads like evidence—fingerprinted and comparable.',
                'practice' => 'SHA-256 based file immutability & change detection',
                'path' => 'storage · hash columns',
                'panel' => 'from-amber-500 to-orange-700',
                'chip' => 'bg-amber-100 text-amber-950 ring-amber-200',
            ],
            [
                'title' => 'Confidence net',
                'tagline' => 'Lock the story with tests that mirror real user flows.',
                'practice' => 'Feature + Unit + Livewire tests for confidence',
                'path' => 'tests/Feature · tests/Unit',
                'panel' => 'from-rose-600 to-fuchsia-800',
                'chip' => 'bg-rose-100 text-rose-900 ring-rose-200',
            ],
        ],
    ]);
})->name('showcase');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin CSV Upload
    Route::get('/admin/csv', [CsvController::class, 'index'])->name('admin.csv.index');
    Route::post('/admin/csv/upload', [CsvController::class, 'upload'])->name('admin.csv.upload');
    Route::get('/admin/csv/example', [CsvController::class, 'downloadExample'])->name('admin.csv.example');

    // Client CSV View
    Route::get('/csv-data', function () {
        return view('csv-data');
    })->name('csv.data');

});

require __DIR__.'/auth.php';
