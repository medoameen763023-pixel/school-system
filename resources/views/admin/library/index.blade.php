@extends('layouts.app')

@section('header')
    <i class="fas fa-book-reader"></i> {{ __('Library') }}
@endsection

@section('content')
{{--
    واجهة إدارة المكتبة — تصميم Stitch Dark Glassmorphism
    Stats → Tabs (Books + Borrowings + Stats) → Borrow Modal
--}}

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
    .lib-page .glass-panel {
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .lib-page .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }

    /* Header */
    .lib-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
    .lib-title { font-size: 1.5rem; font-weight: 900; color: #dee1f7; margin: 0; display: flex; align-items: center; gap: 8px; }

    /* ═══ STATS ═══ */
    .lib-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin-bottom: 22px; }
    .lib-stat-card { border-radius: 16px; padding: 18px; display: flex; align-items: center; justify-content: space-between; }
    .lib-stat-label { font-size: 0.78rem; color: #64748b; margin-bottom: 2px; }
    .lib-stat-val { font-size: 1.6rem; font-weight: 900; }
    .lib-stat-icon { width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; }

    /* ═══ TABS ═══ */
    .lib-tabs { display: flex; gap: 4px; margin-bottom: 20px; background: rgba(0,0,0,0.2); border-radius: 999px; padding: 4px; width: fit-content; }
    .lib-tab {
        padding: 8px 22px; border-radius: 999px; font-size: 0.82rem; font-weight: 700;
        text-decoration: none; transition: all 0.2s; color: #94a3b8; display: inline-flex; align-items: center; gap: 6px;
    }
    .lib-tab:hover { color: #dee1f7; }
    .lib-tab.active { background: #2dd4bf; color: #003731; box-shadow: 0 2px 12px rgba(45,212,191,0.3); }
    .lib-tab-badge { display: inline-flex; padding: 1px 8px; border-radius: 999px; font-size: 0.65rem; font-weight: 800; background: rgba(255,255,255,0.15); }

    /* ═══ FILTER ═══ */
    .lib-filter { border-radius: 16px; padding: 14px; margin-bottom: 16px; display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; }
    .lib-fg { min-width: 160px; }
    .lib-fg select {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 10px;
        padding: 8px 12px; color: #dee1f7; font-family: inherit; font-size: 0.82rem; outline: none;
    }
    .lib-fg select:focus { border-color: #2dd4bf; }
    .lib-fg select option { background: #0e1322; }
    .lib-btn-add {
        display: inline-flex; align-items: center; gap: 6px;
        background: #2dd4bf; color: #003731; font-weight: 800;
        padding: 8px 18px; border-radius: 999px; border: none;
        font-family: inherit; font-size: 0.82rem; text-decoration: none; transition: all 0.2s;
    }
    .lib-btn-add:hover { transform: scale(1.03); color: #003731; }

    /* ═══ BOOK GRID ═══ */
    .lib-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px; }
    .lib-book-card {
        border-radius: 16px; overflow: hidden; display: flex; flex-direction: column;
        transition: all 0.3s;
    }
    .lib-book-card:hover { border-color: rgba(45,212,191,0.4); transform: translateY(-3px); }
    .lib-book-cover { height: 150px; position: relative; overflow: hidden; background: rgba(255,255,255,0.03); display: flex; align-items: center; justify-content: center; }
    .lib-book-cover img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
    .lib-book-card:hover .lib-book-cover img { transform: scale(1.08); }
    .lib-book-cover-placeholder { color: #2f3445; }
    .lib-book-badge {
        position: absolute; top: 8px; {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}: 8px;
        padding: 3px 10px; border-radius: 999px; font-size: 0.65rem; font-weight: 700;
        backdrop-filter: blur(8px);
    }
    .lib-badge-available { background: rgba(45,212,191,0.2); color: #2dd4bf; border: 1px solid rgba(45,212,191,0.3); }
    .lib-badge-unavailable { background: rgba(251,191,36,0.2); color: #fbbf24; border: 1px solid rgba(251,191,36,0.3); }
    .lib-book-body { padding: 14px; flex: 1; display: flex; flex-direction: column; }
    .lib-book-cat { font-size: 0.6rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; color: #2dd4bf; margin-bottom: 4px; }
    .lib-book-title { font-size: 0.95rem; font-weight: 700; color: #dee1f7; margin-bottom: 2px; }
    .lib-book-author { font-size: 0.78rem; color: #64748b; margin-bottom: 2px; }
    .lib-book-isbn { font-size: 0.65rem; color: #475569; }
    .lib-book-copies { font-size: 0.75rem; font-weight: 700; margin: 6px 0; }
    .lib-book-actions { display: flex; gap: 6px; margin-top: auto; padding-top: 10px; }
    .lib-book-btn {
        flex: 1; padding: 8px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; border: none;
        cursor: pointer; font-family: inherit; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 4px;
    }
    .lib-btn-borrow { background: #2dd4bf; color: #003731; }
    .lib-btn-borrow:hover { filter: brightness(1.1); }
    .lib-btn-disabled { background: rgba(255,255,255,0.05); color: #475569; cursor: not-allowed; }
    .lib-btn-icon {
        width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center; justify-content: center;
        background: rgba(255,255,255,0.04); border: none; color: #94a3b8; cursor: pointer; transition: all 0.2s;
    }
    .lib-btn-icon:hover { background: rgba(255,255,255,0.08); }
    .lib-btn-icon .material-symbols-outlined { font-size: 0.85rem; }

    /* ═══ TABLE ═══ */
    .lib-table-wrap { border-radius: 18px; overflow: hidden; margin-bottom: 20px; }
    .lib-table { width: 100%; border-collapse: collapse; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .lib-table thead tr { background: rgba(0,0,0,0.2); }
    .lib-table thead th { padding: 14px 16px; font-size: 0.78rem; font-weight: 700; color: #94a3b8; border-bottom: 1px solid rgba(255,255,255,0.06); }
    .lib-table tbody tr { border-bottom: 1px solid rgba(255,255,255,0.04); transition: background 0.2s; }
    .lib-table tbody tr:hover { background: rgba(255,255,255,0.03); }
    .lib-table tbody td { padding: 12px 16px; font-size: 0.85rem; color: #dee1f7; }
    .lib-table-overdue { background: rgba(239,68,68,0.04) !important; }
    .lib-tbl-badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 999px; font-size: 0.68rem; font-weight: 700; }
    .lib-tbl-badge-overdue { background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.2); }
    .lib-tbl-badge-active { background: rgba(251,191,36,0.15); color: #fbbf24; border: 1px solid rgba(251,191,36,0.2); }
    .lib-btn-return {
        padding: 6px 16px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; border: none;
        background: #2dd4bf; color: #003731; cursor: pointer; font-family: inherit; transition: all 0.2s;
    }
    .lib-btn-return:hover { filter: brightness(1.1); }

    /* ═══ STATS TAB ═══ */
    .lib-stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .lib-stat-table { border-radius: 16px; padding: 20px; }
    .lib-stat-table h3 { font-size: 1rem; font-weight: 800; color: #dee1f7; margin-bottom: 14px; display: flex; align-items: center; gap: 8px; }
    .lib-stat-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.04); }
    .lib-stat-row:last-child { border-bottom: none; }
    .lib-stat-row span:first-child { color: #94a3b8; font-size: 0.85rem; }
    .lib-stat-row span:last-child { font-weight: 800; font-size: 0.88rem; }
    .lib-most-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.04); }

    /* ═══ MODAL ═══ */
    .lib-modal {
        display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 1000;
        background: rgba(10,15,30,0.7); backdrop-filter: blur(6px);
        align-items: center; justify-content: center; padding: 20px;
    }
    .lib-modal.show { display: flex; }
    .lib-modal-box {
        width: 100%; max-width: 440px; border-radius: 22px; padding: 28px;
        background: rgba(20,27,45,0.95); backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 30px 80px rgba(0,0,0,0.5);
    }
    .lib-modal-title { font-size: 1.1rem; font-weight: 800; color: #dee1f7; margin-bottom: 4px; display: flex; align-items: center; gap: 8px; }
    .lib-modal-subtitle { color: #2dd4bf; font-weight: 600; font-size: 0.88rem; margin-bottom: 16px; }
    .lib-modal .sf-group { margin-bottom: 14px; }
    .lib-modal .sf-label { display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px; }
    .lib-modal .sf-label .req { color: #f87171; }
    .lib-modal .sf-input, .lib-modal .sf-select {
        width: 100%; background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
        padding: 10px 14px; color: #dee1f7; font-family: inherit; font-size: 0.88rem;
        outline: none; transition: all 0.3s;
    }
    .lib-modal .sf-input:focus, .lib-modal .sf-select:focus { border-color: #2dd4bf; box-shadow: 0 0 12px rgba(45,212,191,0.15); }
    .lib-modal .sf-select option { background: #0e1322; }
    .lib-modal-actions { display: flex; gap: 10px; margin-top: 16px; }
    .lib-modal-save { flex: 1; background: #2dd4bf; color: #003731; font-weight: 800; padding: 12px; border-radius: 999px; border: none; cursor: pointer; font-family: inherit; font-size: 0.88rem; }
    .lib-modal-cancel { flex: 0.6; background: rgba(255,255,255,0.05); color: #dee1f7; font-weight: 600; padding: 12px; border-radius: 999px; border: none; cursor: pointer; font-family: inherit; }

    /* Empty */
    .lib-empty { text-align: center; padding: 40px; border-radius: 18px; }

    /* Print */
    @media print {
        .no-print { display: none !important; }
        .lib-page .glass-panel { background: #fff !important; backdrop-filter: none !important; border: 1px solid #ddd !important; }
    }
    @media (max-width: 768px) {
        .lib-stats-grid { grid-template-columns: 1fr; }
        .lib-grid { grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); }
    }
</style>

<div class="lib-page">

    <!-- Header -->
    <div class="lib-header no-print">
        <h2 class="lib-title">
            <i class="fas fa-circle" style="color:#2dd4bf;"></i>
            {{ __('Library') }}
        </h2>
    </div>

    <!-- ═══ STATS ═══ -->
    <div class="lib-stats">
        <div class="glass-panel lib-stat-card">
            <div>
                <div class="lib-stat-label">{{ __('Total Books') }}</div>
                <div class="lib-stat-val" style="color:#dee1f7;">{{ $stats['total_books'] }}</div>
            </div>
            <div class="lib-stat-icon" style="background:rgba(45,212,191,0.1); color:#2dd4bf;">
                <i class="fas fa-book"></i>
            </div>
        </div>
        <div class="glass-panel lib-stat-card">
            <div>
                <div class="lib-stat-label">{{ __('Total Copies') }}</div>
                <div class="lib-stat-val" style="color:#62fae3;">{{ $stats['total_copies'] }}</div>
            </div>
            <div class="lib-stat-icon" style="background:rgba(98,250,227,0.1); color:#62fae3;">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="glass-panel lib-stat-card">
            <div>
                <div class="lib-stat-label">{{ __('Currently Borrowed') }}</div>
                <div class="lib-stat-val" style="color:#ffc640;">{{ $stats['borrowed'] }}</div>
            </div>
            <div class="lib-stat-icon" style="background:rgba(255,198,64,0.1); color:#ffc640;">
                <i class="fas fa-circle"></i>
            </div>
        </div>
        <div class="glass-panel lib-stat-card" style="border-color:rgba(248,113,113,0.2);">
            <div>
                <div class="lib-stat-label">{{ __('Overdue') }}</div>
                <div class="lib-stat-val" style="color:#f87171;">{{ $stats['overdue'] }}</div>
            </div>
            <div class="lib-stat-icon" style="background:rgba(248,113,113,0.1); color:#f87171;">
                <i class="fas fa-exclamation-triangle" style="animation: pulse 2s infinite;"></i>
            </div>
        </div>
        <div class="glass-panel lib-stat-card">
            <div>
                <div class="lib-stat-label">{{ __('Returned Total') }}</div>
                <div class="lib-stat-val" style="color:#34d399;">{{ $stats['returned_total'] }}</div>
            </div>
            <div class="lib-stat-icon" style="background:rgba(52,211,153,0.1); color:#34d399;">
                <i class="fas fa-circle"></i>
            </div>
        </div>
    </div>

    <!-- ═══ TABS ═══ -->
    <div class="lib-tabs no-print">
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'books']) }}" class="lib-tab {{ $tab == 'books' ? 'active' : '' }}">
            <i class="fas fa-circle" style="font-size:1rem;"></i>
            {{ __('Books') }}
        </a>
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'borrowings']) }}" class="lib-tab {{ $tab == 'borrowings' ? 'active' : '' }}">
            <i class="fas fa-circle" style="font-size:1rem;"></i>
            {{ __('Borrowings') }}
            <span class="lib-tab-badge">{{ $stats['borrowed'] + $stats['overdue'] }}</span>
        </a>
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'stats']) }}" class="lib-tab {{ $tab == 'stats' ? 'active' : '' }}">
            <i class="fas fa-circle" style="font-size:1rem;"></i>
            {{ __('Statistics') }}
        </a>
    </div>

    {{-- ════════════════════════ TAB: BOOKS ════════════════════════ --}}
    @if($tab == 'books')

    <!-- Filter -->
    <form method="GET" action="{{ route('admin.library.index') }}" class="no-print">
        <input type="hidden" name="tab" value="books">
        <div class="glass-panel lib-filter">
            <div class="lib-fg">
                <select name="subject_id" onchange="this.form.submit()">
                    <option value="">{{ __('All Subjects') }}</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->{'name_'.app()->getLocale()} }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="lib-fg">
                <select name="category" onchange="this.form.submit()">
                    <option value="">{{ __('All Categories') }}</option>
                    <option value="book" {{ request('category') == 'book' ? 'selected' : '' }}>{{ __('Book') }}</option>
                    <option value="reference" {{ request('category') == 'reference' ? 'selected' : '' }}>{{ __('Reference') }}</option>
                    <option value="guide" {{ request('category') == 'guide' ? 'selected' : '' }}>{{ __('Guide') }}</option>
                </select>
            </div>
            <a href="{{ route('admin.library.create') }}" class="lib-btn-add">
                <i class="fas fa-plus" style="font-size:1rem;"></i>
                {{ __('Add New Book') }}
            </a>
        </div>
    </form>

    <!-- Book Grid -->
    @if($books->count() > 0)
    <div class="lib-grid">
        @foreach($books as $book)
        @php
            $avail = $book->available_copies ?? 0;
            $total = $book->total_copies ?? 1;
            $isAvailable = $avail > 0;
        @endphp
        <div class="glass-panel lib-book-card">
            <div class="lib-book-cover">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->{'title_'.app()->getLocale()} }}">
                @else
                    <i class="fas fa-circle lib-book-cover-placeholder" style="font-size:3rem;"></i>
                @endif
                <span class="lib-book-badge {{ $isAvailable ? 'lib-badge-available' : 'lib-badge-unavailable' }}">
                    {{ $isAvailable ? __('Available') : __('Unavailable') }}
                </span>
            </div>
            <div class="lib-book-body">
                <div class="lib-book-cat">{{ ucfirst($book->category) }}</div>
                <div class="lib-book-title">{{ $book->{'title_'.app()->getLocale()} }}</div>
                <div class="lib-book-author">{{ $book->author ?: '-' }}</div>
                @if($book->isbn)
                    <div class="lib-book-isbn">ISBN: {{ $book->isbn }}</div>
                @endif
                <div class="lib-book-copies" style="color:{{ $isAvailable ? '#2dd4bf' : '#f87171' }};">
                    {{ $avail }}/{{ $total }} {{ __('نسخة') }}
                </div>
                <div class="lib-book-actions">
                    @if($isAvailable)
                        <button class="lib-book-btn lib-btn-borrow" onclick="showBorrowModal({{ $book->id }}, '{{ addslashes($book->title_ar) }}')">
                            <i class="fas fa-circle" style="font-size:0.85rem;"></i>
                            {{ __('Borrow') }}
                        </button>
                    @else
                        <button class="lib-book-btn lib-btn-disabled" disabled>
                            <i class="fas fa-calendar-times" style="font-size:0.85rem;"></i>
                            {{ __('Unavailable') }}
                        </button>
                    @endif
                    @if($book->file_path)
                        <a href="{{ asset('storage/' . $book->file_path) }}" target="_blank" class="lib-btn-icon" title="{{ __('Download') }}">
                            <i class="fas fa-download"></i>
                        </a>
                    @endif
                    <form action="{{ route('admin.library.destroy', $book->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="margin:0;">
                        @csrf @method('DELETE')
                        <button type="submit" class="lib-btn-icon" style="color:#f87171;" title="{{ __('Delete') }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div>{{ $books->links() }}</div>
    @else
    <div class="glass-panel lib-empty">
        <i class="fas fa-circle" style="font-size:2.5rem; color:#2f3445; display:block; margin-bottom:8px;"></i>
        <p style="color:#94a3b8;">{{ __('No books found.') }}</p>
    </div>
    @endif

    {{-- ════════════════════════ TAB: BORROWINGS ════════════════════════ --}}
    @elseif($tab == 'borrowings')
    <div class="glass-panel lib-table-wrap">
        <table class="lib-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Book') }}</th>
                    <th>{{ __('Student') }}</th>
                    <th>{{ __('Borrow Date') }}</th>
                    <th>{{ __('Due Date') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $i => $b)
                <tr class="{{ $b->status == 'overdue' ? 'lib-table-overdue' : '' }}">
                    <td>{{ $i + 1 }}</td>
                    <td style="font-weight:600;">{{ $b->book ? $b->book->title_ar : '-' }}</td>
                    <td>
                        {{ $b->student ? $b->student->full_name_ar : '-' }}
                        @if($b->student && $b->student->student_id)
                            <br><span style="font-size:0.72rem; color:#64748b;">({{ $b->student->student_id }})</span>
                        @endif
                    </td>
                    <td style="color:#94a3b8;">{{ $b->borrow_date?->format('Y-m-d') }}</td>
                    <td style="color:{{ $b->status == 'overdue' ? '#f87171' : '#94a3b8' }}; font-weight:{{ $b->status == 'overdue' ? '700' : '400' }};">
                        {{ $b->due_date?->format('Y-m-d') }}
                    </td>
                    <td>
                        @if($b->status == 'overdue')
                            <span class="lib-tbl-badge lib-tbl-badge-overdue">
                                <i class="fas fa-circle" style="font-size:0.7rem;"></i>
                                {{ __('Overdue') }}
                            </span>
                        @else
                            <span class="lib-tbl-badge lib-tbl-badge-active">{{ __('Borrowed') }}</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.library.return') }}" method="POST" onsubmit="return confirm('{{ __('Confirm book return?') }}')" style="margin:0;">
                            @csrf
                            <input type="hidden" name="borrowing_id" value="{{ $b->id }}">
                            <button type="submit" class="lib-btn-return">
                                <i class="fas fa-circle" style="font-size:0.8rem; vertical-align:middle;"></i>
                                {{ __('Return') }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:30px; color:#64748b;">{{ __('No active borrowings.') }}</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ════════════════════════ TAB: STATISTICS ════════════════════════ --}}
    @elseif($tab == 'stats')
    <div class="lib-stats-grid">
        <div class="glass-panel lib-stat-table">
            <h3>
                <i class="fas fa-circle" style="color:#2dd4bf; font-size:1.1rem;"></i>
                {{ __('Library Summary') }}
            </h3>
            <div class="lib-stat-row"><span>{{ __('Total Books') }}</span><span style="color:#dee1f7;">{{ $stats['total_books'] }}</span></div>
            <div class="lib-stat-row"><span>{{ __('Total Copies') }}</span><span style="color:#62fae3;">{{ $stats['total_copies'] }}</span></div>
            <div class="lib-stat-row"><span>{{ __('Currently Borrowed') }}</span><span style="color:#ffc640;">{{ $stats['borrowed'] }}</span></div>
            <div class="lib-stat-row"><span>{{ __('Overdue') }}</span><span style="color:#f87171;">{{ $stats['overdue'] }}</span></div>
            <div class="lib-stat-row"><span>{{ __('Total Returned') }}</span><span style="color:#34d399;">{{ $stats['returned_total'] }}</span></div>
        </div>

        <div class="glass-panel lib-stat-table">
            <h3>
                <i class="fas fa-circle" style="color:#ffc640; font-size:1.1rem;"></i>
                {{ __('Most Borrowed') }}
            </h3>
            @if($mostBorrowed->isNotEmpty())
                @foreach($mostBorrowed as $mb)
                <div class="lib-most-row">
                    <span style="color:#dee1f7; font-size:0.85rem;">{{ $mb->book ? $mb->book->title_ar : '-' }}</span>
                    <span style="font-weight:800; color:#2dd4bf; font-size:0.85rem;">{{ $mb->borrow_count }}×</span>
                </div>
                @endforeach
            @else
                <p style="color:#64748b; text-align:center; padding:20px; font-size:0.85rem;">{{ __('No borrowing data yet.') }}</p>
            @endif
        </div>
    </div>
    @endif

</div>

<!-- ═══════════════════════ BORROW MODAL ═══════════════════════ -->
<div id="borrowModal" class="lib-modal" onclick="if(event.target===this) closeBorrowModal()">
    <div class="lib-modal-box">
        <div class="lib-modal-title">
            <i class="fas fa-circle" style="color:#2dd4bf;"></i>
            {{ __('Borrow Book') }}
        </div>
        <p id="borrowBookTitle" class="lib-modal-subtitle"></p>
        <form action="{{ route('admin.library.borrow') }}" method="POST">
            @csrf
            <input type="hidden" name="book_id" id="borrowBookId">

            <div class="sf-group">
                <label class="sf-label">{{ __('Select Student') }} <span class="req">*</span></label>
                <select name="student_id" class="sf-select" required>
                    <option value="">-- {{ __('Select Student') }} --</option>
                    @foreach($students as $s)
                        <option value="{{ $s->id }}">{{ $s->full_name_ar }} ({{ $s->student_id }})</option>
                    @endforeach
                </select>
            </div>

            <div class="sf-group">
                <label class="sf-label">{{ __('Due Date') }} <span class="req">*</span></label>
                <input type="date" name="due_date" class="sf-input" required
                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                    value="{{ date('Y-m-d', strtotime('+14 days')) }}">
            </div>

            <div class="lib-modal-actions">
                <button type="submit" class="lib-modal-save">
                    <i class="fas fa-check" style="font-size:1rem; vertical-align:middle; margin-inline-end:4px;"></i>
                    {{ __('Borrow') }}
                </button>
                <button type="button" class="lib-modal-cancel" onclick="closeBorrowModal()">{{ __('Cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
function showBorrowModal(bookId, bookTitle) {
    document.getElementById('borrowBookId').value = bookId;
    document.getElementById('borrowBookTitle').textContent = bookTitle;
    document.getElementById('borrowModal').classList.add('show');
}
function closeBorrowModal() {
    document.getElementById('borrowModal').classList.remove('show');
}
</script>

@endsection
