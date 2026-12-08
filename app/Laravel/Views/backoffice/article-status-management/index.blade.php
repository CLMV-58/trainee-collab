@extends('backoffice._layouts.main')

@section('content')
    @php
        $total_records = method_exists($records, 'total') ? $records->total() : $records->count();
    @endphp
    <div class="container-fluid py-4 py-md-5">
        <div class="mb-4">
            <div class="d-flex align-items-center gap-2">
                <h3 class="mb-0 fw-bold text-dark">Article Status Management</h3>
                <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
                    {{ $total_records }} {{ Str::plural('Article', $total_records) }}
                </span>
            </div>
            <p class="text-muted small mb-0 mt-1">Moderate articles by activating or deactivating their public visibility.
            </p>
            <div class="my-3">@include('backoffice._components.notifications')</div>
        </div>

        <div class="card-body mb-4 ">
            <div class="row g-2 align-items-center justify-content-between">
                <div class="col-9">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                            </svg>
                        </span>

                        <input type="text"
                            id="articleSearch"
                            class="form-control border-start-0 px-3"
                            placeholder="Filter by article title or author..."
                            aria-label="Filter articles">
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <select class="form-select" id="articleStatusFilter">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="featured">Featured</option>
                        <option value="not-featured">Not Featured</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0 d-none d-xl-block">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small text-muted">
                            <tr>
                                <th scope="col" class="ps-4" style="width: 60px;">#</th>
                                <th scope="col">Article Title</th>
                                <th scope="col">Author</th>
                                <th scope="col">Created Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Featured</th>
                                <th scope="col" class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $index => $record)
                                <tr class="searchable-article" data-search="{{ strtolower($record->name . ' ' . ($record->user->name ?? 'Unknown Author')) }}">
                                    <td class="ps-4 text-muted">
                                        {{ ($records->currentPage() - 1) * $records->perPage() + $index + 1 }}
                                    </td>
                                    <td class="fw-semibold text-dark">{{ $record->name }}</td>
                                    <td class="text-secondary">{{ $record->user->name ?? 'Unknown Author' }}</td>
                                    <td class="text-secondary small">
                                        {{ $record->created_at ? $record->created_at->format('M d, Y h:i A') : 'N/A' }}
                                    </td>
                                    <td>
                                        @if ($record->status === 'active')
                                            <span
                                                class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                Active
                                            </span>
                                        @else
                                            <span
                                                class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($record->is_featured)
                                            <span
                                                class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                                Featured
                                            </span>
                                        @else
                                            <span
                                                class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">
                                                Not featured
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="article-status-actions">
                                            <form action="" method="POST" class="m-0 toggle-status-form"
                                                data-title="{{ $record->name }}"
                                                data-action="{{ $record->status === 'active' ? 'deactivate' : 'activate' }}">
                                                @csrf

                                                <input type="hidden" name="id" value="{{ $record->id }}">
                                                @if ($record->status === 'active')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        Deactivate
                                                    </button>
                                                @else
                                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                                        Activate
                                                    </button>
                                                @endif
                                            </form>
                                            <form action="" method="POST" class="m-0 toggle-featured-form"
                                                data-title="{{ $record->name }}"
                                                data-action="{{ $record->is_featured ? 'remove from featured' : 'mark as featured' }}">
                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden" name="id" value="{{ $record->id }}">
                                                @if ($record->is_featured)
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                        Remove featured
                                                    </button>
                                                @else
                                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                                        Mark featured
                                                    </button>
                                                @endif
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <div class="fw-semibold mb-1">No articles found</div>
                                        <div class="small">Articles created by portal users will appear here for
                                            moderation.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="d-xl-none p-3">
                @forelse ($records as $record)
                    <article class="card border shadow-none mb-3 searchable-article" data-search="{{ strtolower($record->name . ' ' . ($record->user->name ?? 'Unknown Author')) }}">>
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <h5 class="h6 fw-bold text-dark mb-1 text-break">{{ $record->name }}</h5>
                                <span class="text-muted small flex-shrink-0">
                                    #{{ ($records->currentPage() - 1) * $records->perPage() + $loop->index + 1 }}
                                </span>
                            </div>
                            <div class="text-secondary small mt-1">
                                Author: {{ $record->user->name ?? 'Unknown Author' }}
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @if ($record->status === 'active')
                                    <span
                                        class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                @else
                                    <span
                                        class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Inactive</span>
                                @endif
                                @if ($record->is_featured)
                                    <span
                                        class="badge bg-warning-subtle text-warning border border-warning-subtle">Featured</span>
                                @else
                                    <span
                                        class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Not
                                        featured</span>
                                @endif
                            </div>
                            <div class="text-secondary small mt-2">
                                Created {{ $record->created_at ? $record->created_at->format('M d, Y h:i A') : 'N/A' }}
                            </div>
                            <div class="d-grid gap-2 mt-3">
                                <form action="" method="POST" class="m-0 toggle-status-form" data-title="{{ $record->name }}"
                                    data-action="{{ $record->status === 'active' ? 'deactivate' : 'activate' }}">
                                    @csrf

                                    <input type="hidden" name="id" value="{{ $record->id }}">
                                    @if ($record->status === 'active')
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger w-100">Deactivate</button>
                                    @else
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-success w-100">Activate</button>
                                    @endif
                                </form>
                                <form action="" method="POST" class="m-0 toggle-featured-form" data-title="{{ $record->name }}"
                                    data-action="{{ $record->is_featured ? 'remove from featured' : 'mark as featured' }}">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="id" value="{{ $record->id }}">
                                    @if ($record->is_featured)
                                        <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Remove
                                            featured</button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-outline-primary w-100">Mark
                                            featured</button>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="text-center py-4 text-muted">
                        <div class="fw-semibold mb-1">No articles found</div>
                        <div class="small">Articles created by portal users will appear here for moderation.</div>
                    </div>
                @endforelse
            </div>
            @if ($records->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $records->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection

@section('page-styles')
    <style>
        .article-status-actions {
            display: inline-grid;
            grid-template-columns: 6.5rem 9rem;
            gap: 0.5rem;
        }

        .article-status-actions .btn {
            width: 100%;
            white-space: nowrap;
        }
    </style>
@endsection

@section('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toggle-status-form, .toggle-featured-form').forEach(form => {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();
                    const title = this.dataset.title || 'this article';
                    const action = this.dataset.action || 'update';

                    Swal.fire({
                        title: 'Are you sure?',
                        text: `Do you want to ${action} "${title}"?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: `Yes, ${action}!`
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });
        });

        const articleSearch = document.getElementById('articleSearch');

        if (articleSearch) {
            articleSearch.addEventListener('input', function () {
                const query = this.value.trim().toLowerCase();

                document.querySelectorAll('.searchable-article').forEach(article => {
                    const text = article.dataset.search || '';
                    article.classList.toggle('d-none', !text.includes(query));
                });
            });
        }

    </script>
@endsection
