@extends('backoffice._layouts.main')

@section('content')
    @php
        $total_records = method_exists($records, 'total') ? $records->total() : $records->count();
    @endphp
    <div class="container-fluid py-4 py-md-5">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h3 class="mb-0 fw-bold text-dark">User Account Management</h3>
                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">
                        {{ $total_records }} {{ Str::plural('User', $total_records) }}
                    </span>
                </div>
                <p class="text-muted small mb-0 mt-1">Manage portal user accounts, credentials, and profile details.</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('backoffice.user_account_management.create') }}"
                    class="btn btn-success d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                    <svg width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                        <path
                            d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0m-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                        <path
                            d="M2 13c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4" />
                    </svg>
                    <span>Create User</span>
                </a>

                <a href="#" class="btn btn-warning d-inline-flex align-items-center gap-2">
                    <i class="bi bi-archive"></i>
                    <span>Archive</span>
                    @if(isset($deleted_records))
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                            {{ $deleted_records->total() }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

        <div class="my-3">@include('backoffice._components.notifications')</div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <div class="row g-2 align-items-center justify-content-between">
                    <div class="col-12 col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                                </svg>
                            </span>
                            <input type="text" id="userTableSearch" class="form-control border-start-0 px-3"
                                placeholder="Filter by name or email..." aria-label="Filter user accounts">
                        </div>
                    </div>
                    <div class="col-12 col-md-auto text-muted small">
                        Showing <span id="userVisibleCount" class="fw-semibold text-dark">{{ $records->count() }}</span> of
                        {{ $total_records }} records
                    </div>
                </div>
            </div>

            <div class="card-body p-0 d-none d-xl-block">
                <table class="table table-hover align-middle mb-0" id="userDesktopTable">
                    <thead class="table-light text-uppercase small text-muted">
                        <tr>
                            <th scope="col" class="ps-4" style="width: 60px;">#</th>
                            <th scope="col">User</th>
                            <th scope="col">Email Address</th>
                            <th scope="col" class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $index => $record)
                            <tr class="searchable-record"
                                data-search="{{ strtolower($record->name . ' ' . $record->email) }}">
                                <td class="ps-4 text-muted small">
                                    {{ method_exists($records, 'firstItem') && $records->firstItem() ? $records->firstItem() + $loop->index : $loop->iteration }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-success-subtle text-success fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="width: 34px; height: 34px; font-size: 0.8rem;">
                                            {{ strtoupper(substr($record->name, 0, 1)) }}
                                        </div>
                                        <span class="fw-semibold text-dark">{{ $record->name }}</span>
                                    </div>
                                </td>
                                <td class="text-secondary">{{ $record->email }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('backoffice.user_account_management.show', $record->id) }}"
                                            class="btn btn-sm btn-outline-info d-inline-flex align-items-center gap-1"
                                            title="View Details">
                                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                                <path
                                                    d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z" />
                                                <path
                                                    d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0" />
                                            </svg>
                                            <span>View</span>
                                        </a>
                                        <a href="{{ route('backoffice.user_account_management.edit', $record->id) }}"
                                            class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1"
                                            title="Edit Account">
                                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                                <path
                                                    d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325" />
                                            </svg>
                                            <span>Edit</span>
                                        </a>
                                        <form action="" method="POST" class="d-inline m-0 delete-form"
                                            data-name="{{ $record->name }}">
                                            @csrf
                                            @method('DELETE')

                                            <input type="hidden" name="id" value="{{ $record->id }}">
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1"
                                                title="Delete Account">
                                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                                    <path
                                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                                    <path
                                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                                                </svg>
                                                <span>Delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <div class="fw-semibold mb-1">No user accounts found</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="list-group list-group-flush d-xl-none">
                @forelse ($records as $index => $record)
                    <div class="list-group-item py-3 searchable-mobile-record"
                        data-search="{{ strtolower($record->name . ' ' . $record->email) }}">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="rounded-circle bg-success-subtle text-success fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 36px; height: 36px; font-size: 0.85rem;">
                                {{ strtoupper(substr($record->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="fw-bold text-dark text-truncate">{{ $record->name }}</div>
                                <div class="text-muted small text-break">{{ $record->email }}</div>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <a href="{{ route('backoffice.user_account_management.show', $record->id) }}"
                                class="btn btn-sm btn-outline-info flex-fill">View</a>
                            <a href="{{ route('backoffice.user_account_management.edit', $record->id) }}"
                                class="btn btn-sm btn-outline-primary flex-fill">Edit</a>
                            <form action="" method="POST" class="flex-fill m-0 delete-form" data-name="{{ $record->name }}">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="id" value="{{ $record->id }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="list-group-item text-center py-5 text-muted">
                        No user accounts found.
                    </div>
                @endforelse
            </div>

            @if (method_exists($records, 'links') && $records->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $records->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm mt-4">
            <div
                class="card-header bg-white py-3 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <div>
                    <h4 class="h5 mb-1 fw-bold text-dark">Deleted User Accounts</h4>
                    <p class="text-muted small mb-0">Restore portal user accounts that were soft-deleted.</p>
                </div>
                <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle">
                    {{ $deleted_records->total() }} {{ Str::plural('User', $deleted_records->total()) }}
                </span>
            </div>

            <div class="card-body p-0 d-none d-xl-block">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small text-muted">
                            <tr>
                                <th scope="col" class="ps-4" style="width: 60px;">#</th>
                                <th scope="col">User</th>
                                <th scope="col">Email Address</th>
                                <th scope="col">Deleted At</th>
                                <th scope="col" class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($deleted_records as $index => $record)
                                <tr>
                                    <td class="ps-4 text-muted small">
                                        {{ ($deleted_records->currentPage() - 1) * $deleted_records->perPage() + $index + 1 }}
                                    </td>
                                    <td class="fw-semibold text-dark">{{ $record->name }}</td>
                                    <td class="text-secondary">{{ $record->email }}</td>
                                    <td class="text-secondary small">
                                        {{ $record->deleted_at ? $record->deleted_at->format('M d, Y h:i A') : 'N/A' }}
                                    </td>
                                    <td class="text-end pe-4">
                                        <form action="" method="POST" class="d-inline restore-form"
                                            data-name="{{ $record->name }}">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="id" value="{{ $record->id }}">
                                            <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        No deleted user accounts.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="list-group list-group-flush d-xl-none">
                @forelse ($deleted_records as $record)
                    <div class="list-group-item py-3">
                        <div class="fw-bold text-dark text-break">{{ $record->name }}</div>
                        <div class="text-muted small text-break">{{ $record->email }}</div>
                        <div class="text-secondary small mt-1">
                            Deleted {{ $record->deleted_at ? $record->deleted_at->format('M d, Y h:i A') : 'N/A' }}
                        </div>
                        <form action="" method="POST" class="restore-form mt-2" data-name="{{ $record->name }}">
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="id" value="{{ $record->id }}">
                            <button type="submit" class="btn btn-sm btn-outline-success w-100">Restore Account</button>
                        </form>
                    </div>
                @empty
                    <div class="list-group-item text-center py-4 text-muted">
                        No deleted user accounts.
                    </div>
                @endforelse
            </div>

            @if ($deleted_records->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $deleted_records->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection

@section('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('userTableSearch');
            const visibleCountEl = document.getElementById('userVisibleCount');
            const desktopRows = document.querySelectorAll('.searchable-record');
            const mobileRows = document.querySelectorAll('.searchable-mobile-record');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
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

            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();
                    const accountName = this.dataset.name || 'this user account';

                    Swal.fire({
                        title: 'Are you sure?',
                        text: `Do you want to move ${accountName} to Deleted User Accounts?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });

            document.querySelectorAll('.restore-form').forEach(form => {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();
                    const accountName = this.dataset.name || 'this user account';

                    Swal.fire({
                        title: 'Restore account?',
                        text: `Restore ${accountName}?`,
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
