@extends('portal._layouts.main')

@section('content')
    @php
        $total_records = $articles->count();
    @endphp

    <div class="container py-4 py-md-5" style="max-width: 1040px;">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <p class="text-uppercase text-primary fw-semibold small mb-1" style="letter-spacing: 0.05em;">
                    Content Management
                </p>
                <h1 class="h3 fw-bold text-dark mb-1">Manage Your Archived Articles</h1>
                <p class="text-secondary mb-0">View and restore your previously deleted articles.</p>
            </div>
            <a href="{{ route('portal.articles.index') }}" class="btn btn-outline-primary">Back to Articles</a>
        </div>

        {{-- Archived Articles Table --}}
        <div class="card border-0 shadow-sm">

            {{-- Search Header --}}
            <div class="card-header bg-white py-3 border-bottom">
                <div class="row g-2 align-items-center justify-content-between">

                    <div class="col-12 col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                                </svg>
                            </span>

                            <input type="text"
                                id="articleTableSearch"
                                class="form-control border-start-0 ps-0"
                                placeholder="Filter by article title..."
                                aria-label="Filter archived articles">
                        </div>
                    </div>

                    <div class="col-12 col-md-auto text-muted small">
                        Showing
                        <span id="articleVisibleCount" class="fw-semibold text-dark">
                            {{ $total_records }}
                        </span>
                        of {{ $total_records }} records
                    </div>

                </div>
            </div>

            {{-- Desktop Table --}}
            <div class="card-body p-0 d-none d-xl-block">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light text-uppercase small text-muted">
                            <tr>
                                <th scope="col" class="ps-4" style="width: 60px;">#</th>
                                <th scope="col">Article Title</th>
                                <th scope="col">Created Date</th>
                                <th scope="col">Deleted Date</th>
                                <th scope="col" class="text-end pe-4">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($articles as $index => $article)
                                <tr class="searchable-article"
                                    data-search="{{ strtolower($article->name) }}">

                                    {{-- Number --}}
                                    <td class="ps-4 text-muted small">
                                        {{ $index + 1 }}
                                    </td>

                                    {{-- Article Title --}}
                                    <td class="fw-semibold text-dark">
                                        {{ $article->name }}
                                    </td>

                                    {{-- Created Date --}}
                                    <td class="text-secondary small">
                                        {{ $article->created_at ? $article->created_at->format('M d, Y h:i A') : 'N/A' }}
                                    </td>

                                    {{-- Deleted Date --}}
                                    <td class="text-secondary small">
                                        {{ $article->deleted_at ? $article->deleted_at->format('M d, Y h:i A') : 'N/A' }}
                                    </td>

                                    {{-- Action --}}
                                    <td class="text-end pe-4">
                                        <form action="{{ route('portal.articles.restore', $article->id) }}"
                                            method="POST"
                                            class="d-inline restore-form"
                                            data-name="{{ $article->name }}">

                                            @csrf

                                            <button type="submit"
                                                class="btn btn-sm btn-outline-success">
                                                Restore
                                            </button>
                                        </form>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        No archived articles found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

            {{-- Mobile Layout --}}
            <div class="list-group list-group-flush d-xl-none">

                @forelse ($articles as $article)
                    <div class="list-group-item py-3 searchable-mobile-article"
                        data-search="{{ strtolower($article->name) }}">

                        <div class="fw-bold text-dark text-break mb-2">
                            {{ $article->name }}
                        </div>

                        <div class="text-secondary small">
                            Created:
                            {{ $article->created_at ? $article->created_at->format('M d, Y h:i A') : 'N/A' }}
                        </div>

                        <div class="text-secondary small mt-1">
                            Deleted:
                            {{ $article->deleted_at ? $article->deleted_at->format('M d, Y h:i A') : 'N/A' }}
                        </div>

                        <form action="{{ route('portal.articles.restore', $article->id) }}"
                            method="POST"
                            class="restore-form mt-2"
                            data-name="{{ $article->name }}">

                            @csrf

                            <button type="submit"
                                class="btn btn-sm btn-outline-success w-100">
                                Restore Article
                            </button>
                        </form>

                    </div>

                @empty
                    <div class="list-group-item text-center py-4 text-muted">
                        No archived articles found.
                    </div>
                @endforelse

            </div>

        </div>
    </div>
@endsection


@section('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Search Articles
            const searchInput = document.getElementById('articleTableSearch');
            const visibleCountEl = document.getElementById('articleVisibleCount');

            const desktopRows = document.querySelectorAll('.searchable-article');
            const mobileRows = document.querySelectorAll('.searchable-mobile-article');

            if (searchInput) {
                searchInput.addEventListener('input', function () {

                    const query = this.value.trim().toLowerCase();
                    let visible = 0;

                    desktopRows.forEach(row => {
                        const match = row.dataset.search.includes(query);

                        row.classList.toggle('d-none', !match);

                        if (match) visible++;
                    });

                    mobileRows.forEach(item => {
                        const match = item.dataset.search.includes(query);

                        item.classList.toggle('d-none', !match);
                    });

                    if (visibleCountEl) {
                        visibleCountEl.textContent = visible;
                    }
                });
            }

            // Restore Confirmation
            document.querySelectorAll('.restore-form').forEach(form => {

                form.addEventListener('submit', function (event) {

                    event.preventDefault();

                    const articleName = this.dataset.name || 'this article';

                    Swal.fire({
                        title: 'Restore article?',
                        text: `Do you want to restore "${articleName}"?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#198754',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, restore'
                    }).then((result) => {

                        if (result.isConfirmed) {
                            this.submit();
                        }

                    });
                });
            });

        });
    </script>
@endsection