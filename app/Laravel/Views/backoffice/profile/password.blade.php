@extends('backoffice._layouts.main')

@section('content')
    <main class="flex-fill py-4 py-md-5">
        <div class="container" style="max-width: 860px;">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div>
                    <p class="text-uppercase text-primary fw-semibold small mb-1" style="letter-spacing: 0.05em;">
                        Account Settings
                    </p>
                    <h1 class="h3 fw-bold text-dark mb-1">Change Password</h1>
                    <p class="text-secondary mb-0">Update your administrator account password.</p>
                </div>

                <a href="{{ route('backoffice.profile.index') }}"
                    class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-2">
                    <svg width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
                    </svg>
                    <span>Back to Profile</span>
                </a>
            </div>

            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 42px; height: 42px;">
                        {{ strtoupper(substr($record->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold text-dark text-truncate">{{ $record->name }}</div>
                        <div class="text-muted small text-truncate">{{ $record->email }}</div>
                    </div>
                </div>

                <form action="{{ route('backoffice.profile.update_password') }}" method="POST">
                    @csrf
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="current_password"
                                    class="form-label fw-semibold text-secondary small text-uppercase">
                                    Current Password
                                </label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                    id="current_password" name="current_password" placeholder="Enter your current password">
                                @if ($errors->first('current_password'))
                                    <div class="text-danger small mt-1">{{ $errors->first('current_password') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold text-secondary small text-uppercase">
                                    New Password
                                </label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" placeholder="Enter new password (min. 8 characters)">
                                @if ($errors->first('password'))
                                    <div class="text-danger small mt-1">{{ $errors->first('password') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation"
                                    class="form-label fw-semibold text-secondary small text-uppercase">
                                    Confirm New Password
                                </label>
                                <input type="password"
                                    class="form-control @error('password_confirmation') is-invalid @enderror"
                                    id="password_confirmation" name="password_confirmation"
                                    placeholder="Re-enter new password">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('backoffice.profile.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                            <button type="submit"
                                class="btn submit-btn btn-warning d-inline-flex align-items-center gap-2">
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2" />
                                </svg>
                                <span>Update Password</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection

@section('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const submitBtn = document.querySelector('.submit-btn');
            const form = submitBtn.closest('form');

            form.addEventListener('submit', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Are you sure you want to update your password?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, update password!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
