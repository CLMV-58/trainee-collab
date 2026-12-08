<nav id="portal-sidebar"
    class="navbar navbar-expand-md bg-white border-end shadow-sm align-items-md-start p-3 flex-md-column">
    <div class="container-fluid flex-md-column align-items-md-stretch p-0">
        <div class="d-flex justify-content-between align-items-center w-100 sidebar-header">
            <a href="{{ route('portal.dashboard') }}"
                class="d-flex align-items-center text-dark text-decoration-none px-1 overflow-hidden sidebar-brand">
                <img src="{{ asset('assets/images/RTCL.svg') }}" alt="Rtcl Logo" height="40" class="flex-shrink-0">
                <span class="fs-4 fw-bold ms-2 sidebar-text">Rtcl</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#portal-sidebar-menu"
                aria-controls="portal-sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <hr class="text-secondary opacity-25 d-none d-md-block w-100 my-3">

        <div class="collapse navbar-collapse flex-md-column align-items-md-stretch w-100 mt-3 mt-md-0"
            id="portal-sidebar-menu">
            <div class="d-flex flex-column flex-grow-1 w-100">
                <ul class="nav nav-pills flex-column gap-1 w-100 flex-grow-1">
                    <li class="nav-item">
                        <a href="{{ route('portal.dashboard') }}" title="Dashboard"
                            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('portal.dashboard') ? 'active fw-semibold' : 'text-dark' }}">
                            <svg class="flex-shrink-0" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M0 1.5A1.5 1.5 0 0 1 1.5 0h5A1.5 1.5 0 0 1 8 1.5v5A1.5 1.5 0 0 1 6.5 8h-5A1.5 1.5 0 0 1 0 6.5zM1.5 1a.5.5 0 0 0-.5.5v5a.5.5 0 0 0 .5.5h5a.5.5 0 0 0 .5-.5v-5a.5.5 0 0 0-.5-.5zm8 0A1.5 1.5 0 0 1 11 0h3.5A1.5 1.5 0 0 1 16 1.5v5A1.5 1.5 0 0 1 14.5 8H11A1.5 1.5 0 0 1 9.5 6.5zm1.5-.5a.5.5 0 0 0-.5.5v5a.5.5 0 0 0 .5.5h3.5a.5.5 0 0 0 .5-.5v-5a.5.5 0 0 0-.5-.5zM0 11A1.5 1.5 0 0 1 1.5 9.5h5A1.5 1.5 0 0 1 8 11v3.5A1.5 1.5 0 0 1 6.5 16h-5A1.5 1.5 0 0 1 0 14.5zm1.5-.5a.5.5 0 0 0-.5.5v3.5a.5.5 0 0 0 .5.5h5a.5.5 0 0 0 .5-.5V11a.5.5 0 0 0-.5-.5zm8 .5A1.5 1.5 0 0 1 11 9.5h3.5A1.5 1.5 0 0 1 16 11v3.5a1.5 1.5 0 0 1-1.5 1.5H11a1.5 1.5 0 0 1-1.5-1.5zm1.5-.5a.5.5 0 0 0-.5.5v3.5a.5.5 0 0 0 .5.5h3.5a.5.5 0 0 0 .5-.5V11a.5.5 0 0 0-.5-.5z" />
                            </svg>
                            <span class="sidebar-text">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-header text-uppercase text-muted fw-bold small mt-3 mb-1 px-3 sidebar-text">
                        Content Management
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('portal.articles.index') }}" title="Articles"
                            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('portal.articles*') ? 'active fw-semibold' : 'text-dark' }}">
                            <svg class="flex-shrink-0" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M2 2.5A1.5 1.5 0 0 1 3.5 1h9A1.5 1.5 0 0 1 14 2.5v11a.5.5 0 0 1-.757.429L8 10.858l-5.243 3.071A.5.5 0 0 1 2 13.5zm1.5-.5a.5.5 0 0 0-.5.5v10.126l4.743-2.779a.5.5 0 0 1 .514 0L13 12.626V2.5a.5.5 0 0 0-.5-.5z" />
                            </svg>
                            <span class="sidebar-text">Articles</span>
                        </a>
                    </li>

                    <li class="nav-header text-uppercase text-muted fw-bold small mt-3 mb-1 px-3 sidebar-text">
                        Account
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('portal.profile.index') }}" title="Profile"
                            class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('portal.profile.*') ? 'active fw-semibold' : 'text-dark' }}">
                            <svg class="flex-shrink-0" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1" />
                            </svg>
                            <span class="sidebar-text">Profile</span>
                        </a>
                    </li>
                </ul>

                <div class="sidebar-account-section mt-auto pt-3 border-top">
                    @php
                        $user = auth('user')->user();
                        $userName = $user->name ?? 'User';
                        $userEmail = $user->email ?? '';
                        $userPhoto = $user->profile_photo_path
                            ? asset('storage/' . $user->profile_photo_path)
                            : null;
                        $userInitials = collect(explode(' ', $userName))
                            ->filter()
                            ->take(2)
                            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                            ->implode('');
                    @endphp

                    <a href="{{ route('portal.profile.index') }}"
                        class="sidebar-account d-flex align-items-center gap-3 text-decoration-none p-2 rounded-3 mb-2">
                        @if($userPhoto)
                            <img src="{{ $userPhoto }}" alt="{{ $userName }}" class="sidebar-avatar">
                        @else
                            <div class="sidebar-avatar sidebar-avatar-placeholder">
                                {{ $userInitials ?: 'U' }}
                            </div>
                        @endif

                        <div class="sidebar-account-details flex-grow-1 overflow-hidden">
                            <div class="fw-semibold text-dark text-truncate">{{ $userName }}</div>
                            <div class="small text-secondary text-truncate">{{ $userEmail }}</div>
                        </div>

                        <span class="text-secondary small sidebar-text">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </a>

                    <a href="{{ route('portal.logout') }}" title="Sign Out"
                        class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="sidebar-text">Sign Out</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<style>
    #portal-sidebar {
    display: flex;
    flex-direction: column;
}

#portal-sidebar > .container-fluid {
    display: flex;
    flex-direction: column;
    flex: 1;
    min-height: 0;
}

#portal-sidebar-menu {
    flex: 1;
    min-height: 0;
}

#portal-sidebar-menu > .d-flex {
    min-height: 100%;
}

.sidebar-account-section {
    width: 100%;
    flex-shrink: 0;
}

.sidebar-account {
    min-width: 0;
    transition: background-color 0.2s ease;
}

.sidebar-account:hover {
    background-color: #f1f5f9;
}

.sidebar-avatar {
    width: 42px;
    height: 42px;
    min-width: 42px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e2e8f0;
}

.sidebar-avatar-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e8efff;
    color: #2456a6;
    font-weight: 700;
    font-size: 0.9rem;
}

.sidebar-account-details {
    min-width: 0;
}

@media (min-width: 768px) {
    #portal-sidebar {
        min-height: 100vh;
        height: 100vh;
        position: sticky;
        top: 0;
        overflow-y: auto;
    }

    body.sidebar-collapsed .sidebar-account-details,
    body.sidebar-collapsed .sidebar-account .sidebar-text {
        display: none;
    }

    body.sidebar-collapsed .sidebar-account {
        justify-content: center;
    }
}
</style>