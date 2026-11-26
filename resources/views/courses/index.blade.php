@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-3">Daftar Course</h1>

    {{-- GET adalah baseline dan tetap berfungsi tanpa JavaScript. --}}
    <form method="GET" action="{{ route('courses.index') }}" class="row g-2 mb-3">
        <div class="col-md-6">
            <label for="live-search" class="form-label">Cari kursus</label>
            <input
                id="live-search"
                type="search"
                name="q"
                value="{{ $search }}"
                class="form-control"
                placeholder="Cari kode atau nama kursus"
            >
        </div>

        <div class="col-md-3">
            <label for="status-filter" class="form-label">Filter status</label>
            <select id="status-filter" name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="open" @selected($status === 'open')>Open</option>
                <option value="closed" @selected($status === 'closed')>Closed</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
            </select>
        </div>

        <div class="col-md-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div id="course-status-message" class="small text-muted mb-2" aria-live="polite"></div>

    @include('courses._results')
</div>
@endsection

@push('scripts')
<script>
$(function () {
    let searchTimer = null;
    const indexUrl = @json(route('courses.index'));

    function loadCourses(url = indexUrl) {
        const q = $('#live-search').val();
        const status = $('#status-filter').val();

        $('#course-status-message').text('Memuat data...');

        $.get(url, { q: q, status: status, partial: 1 })
            .done(function (html) {
                $('#course-results').replaceWith(html);
                $('#course-status-message').text('');

                const params = new URLSearchParams();
                if (q) params.set('q', q);
                if (status) params.set('status', status);
                const query = params.toString();
                window.history.replaceState(
                    {},
                    '',
                    indexUrl + (query ? '?' + query : '')
                );
            })
            .fail(function () {
                $('#course-status-message').text(
                    'Gagal memuat hasil. Silakan gunakan tombol Cari.'
                );
            });
    }

    // Debounce 300 ms agar request tidak dikirim pada setiap ketikan.
    $(document).on('input', '#live-search', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            loadCourses();
        }, 300);
    });

    $(document).on('change', '#status-filter', function () {
        loadCourses();
    });

    // Event delegation tetap bekerja setelah partial diganti oleh Ajax.
    $(document).on('click', '#course-results .pagination a', function (event) {
        event.preventDefault();
        loadCourses($(this).attr('href'));
    });
});
</script>
@endpush
