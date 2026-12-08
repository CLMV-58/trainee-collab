@extends('portal._layouts.main')

@section('content')
    @php
        $totalArticles = max(1, (int) ($stats['total_articles'] ?? 0));
        $activePct = round((($stats['active_articles'] ?? 0) / $totalArticles) * 100, 1);
        $featuredPct = round((($stats['featured_articles'] ?? 0) / $totalArticles) * 100, 1);
        $inactivePct = max(0, round(100 - $activePct - $featuredPct, 1));
    @endphp

    <main class="flex-fill d-flex flex-column py-3">
        <div class="container-fluid flex-fill d-flex flex-column px-0">
            <div class="card border shadow-sm rounded-3 bg-white flex-fill d-flex flex-column">
                <div class="card-body p-3 p-md-4 d-flex flex-column gap-3">

                    {{-- Box 1: Header --}}
                    <div class="border rounded-3 p-3 p-md-4"
                        style="background-color: #f8fafc; border-left: 4px solid #0d6efd !important;">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                            <div>
                                <h1 class="h3 fw-bold text-dark mb-1">
                                    Welcome back, {{ auth('user')->user()->name ?? 'User' }}
                                </h1>
                                <p class="text-secondary small mb-1">
                                    <span id="live-date-time">{{ now()->format('l, F j, Y • g:i:s A') }}</span>
                                </p>
                                <p class="text-secondary small mb-0">
                                    Manage your articles and review your published Rtcl content.
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <a href="{{ route('web.home') }}" target="_blank" class="btn btn-outline-dark btn-sm px-3">
                                    Open Live Website ↗
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Box 2: Key Metrics + Visual Article Breakdown --}}
                    <div class="border rounded-3 p-3 p-md-4">
                        <div class="row g-3 text-center text-sm-start border-bottom pb-3 mb-3">
                            <div class="col-6 col-sm-4">
                                <span class="text-uppercase text-secondary fw-semibold d-block mb-1"
                                    style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                    My Articles
                                </span>
                                <div
                                    class="d-flex flex-column flex-sm-row align-items-center align-items-sm-baseline justify-content-center justify-content-sm-start gap-1 gap-sm-2">
                                    <span class="h3 h2-sm fw-bold text-dark mb-0">{{ $stats['total_articles'] }}</span>
                                    <a href="{{ route('portal.articles.index') }}"
                                        class="small text-decoration-none">Manage &rarr;</a>
                                </div>
                            </div>

                            <div class="col-6 col-sm-4">
                                <span class="text-uppercase text-secondary fw-semibold d-block mb-1"
                                    style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                    Featured Articles
                                </span>
                                <div
                                    class="d-flex flex-column flex-sm-row align-items-center align-items-sm-baseline justify-content-center justify-content-sm-start gap-1 gap-sm-2">
                                    <span class="h3 h2-sm fw-bold text-dark mb-0">{{ $stats['featured_articles'] }}</span>
                                    <a href="{{ route('portal.articles.index') }}"
                                        class="small text-decoration-none">View &rarr;</a>
                                </div>
                            </div>

                            <div class="col-12 col-sm-4">
                                <span class="text-uppercase text-secondary fw-semibold d-block mb-1"
                                    style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                    Website Status
                                </span>
                                <div
                                    class="d-flex align-items-center justify-content-center justify-content-sm-start gap-2 mt-1">
                                    <span
                                        class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">{{ $stats['site_status'] }}</span>
                                    <span class="text-secondary small">All pages active</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <span class="text-secondary small fw-semibold">Article Breakdown</span>
                                <div class="d-flex flex-wrap align-items-center gap-3 small text-secondary">
                                    <span class="d-inline-flex align-items-center gap-1">
                                        <span class="rounded-circle bg-success d-inline-block"
                                            style="width: 8px; height: 8px;"></span>
                                        Active ({{ $stats['active_articles'] }})
                                    </span>
                                    <span class="d-inline-flex align-items-center gap-1">
                                        <span class="rounded-circle bg-warning d-inline-block"
                                            style="width: 8px; height: 8px;"></span>
                                        Featured ({{ $stats['featured_articles'] }})
                                    </span>
                                    <span class="d-inline-flex align-items-center gap-1">
                                        <span class="rounded-circle bg-secondary d-inline-block"
                                            style="width: 8px; height: 8px;"></span>
                                        Inactive ({{ $stats['inactive_articles'] }})
                                    </span>
                                </div>
                            </div>
                            <div class="progress-stacked" style="height: 8px;">
                                @if (($stats['total_articles'] ?? 0) > 0)
                                    <div class="progress" role="progressbar" aria-label="Active articles"
                                        aria-valuenow="{{ $activePct }}" aria-valuemin="0" aria-valuemax="100"
                                        style="width: {{ $activePct }}%">
                                        <div class="progress-bar bg-success"></div>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Featured articles"
                                        aria-valuenow="{{ $featuredPct }}" aria-valuemin="0" aria-valuemax="100"
                                        style="width: {{ $featuredPct }}%">
                                        <div class="progress-bar bg-warning"></div>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Inactive articles"
                                        aria-valuenow="{{ $inactivePct }}" aria-valuemin="0" aria-valuemax="100"
                                        style="width: {{ $inactivePct }}%">
                                        <div class="progress-bar bg-secondary"></div>
                                    </div>
                                @else
                                    <div class="progress" role="progressbar" style="width: 100%">
                                        <div class="progress-bar bg-light"></div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Box 3: Account Management --}}
                    <div class="border rounded-3 p-3 p-md-4">
                        <div class="d-flex flex-wrap gap-1 justify-content-between align-items-center mb-3">
                            <h2 class="h6 fw-bold text-dark mb-0">Account</h2>
                            <span class="text-secondary small">Manage your portal profile</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <a href="{{ route('portal.profile.index') }}"
                                    class="p-3 rounded-3 text-decoration-none d-flex justify-content-between align-items-center border h-100">
                                    <div>
                                        <div class="fw-semibold text-dark">Profile</div>
                                        <div class="text-secondary small">View account and profile details</div>
                                    </div>
                                    <span class="text-primary">&rarr;</span>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('portal.profile.edit') }}"
                                    class="p-3 rounded-3 text-decoration-none d-flex justify-content-between align-items-center border h-100">
                                    <div>
                                        <div class="fw-semibold text-dark">Edit Profile</div>
                                        <div class="text-secondary small">Update account information</div>
                                    </div>
                                    <span class="text-primary">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Box 4: Recent Activity --}}
                    <div class="row g-3 flex-fill">
                        <div class="col-lg-7">
                            <div class="border rounded-3 p-3 p-md-4 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div>
                                        <h2 class="h6 fw-bold text-dark mb-0">Recent Articles</h2>
                                        <span class="text-secondary small">Your latest 5 submissions</span>
                                    </div>
                                    <a href="{{ route('portal.articles.index') }}"
                                        class="btn btn-sm btn-outline-primary">
                                        Manage All
                                    </a>
                                </div>
                                @if ($recent_articles->isEmpty())
                                    <p class="text-secondary small mb-0">No articles submitted yet.</p>
                                @else
                                    <div class="list-group list-group-flush">
                                        @foreach ($recent_articles as $article)
                                            <a href="{{ $article['url'] }}" target="_blank"
                                                class="list-group-item list-group-item-action px-0 py-2 d-flex justify-content-between align-items-start gap-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}"
                                                        class="rounded-2 object-fit-cover" width="44" height="44">
                                                    <div>
                                                        <div class="fw-semibold text-dark small">{{ $article['title'] }}</div>
                                                        <div class="text-secondary" style="font-size: 0.78rem;">
                                                            {{ $article['uploaded_at'] }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                                    @if ($article['is_featured'])
                                                        <span
                                                            class="badge bg-warning-subtle text-warning border border-warning-subtle">Featured</span>
                                                    @endif
                                                    <span
                                                        class="badge {{ $article['status'] === 'active' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }}">
                                                        {{ ucfirst($article['status']) }}
                                                    </span>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="border rounded-3 p-3 p-md-4 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div>
                                        <h2 class="h6 fw-bold text-dark mb-0">Content Quick Access</h2>
                                        <span class="text-secondary small">Open your portal tools</span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column gap-2">
                                    <a href="{{ route('portal.articles.index') }}"
                                        class="p-3 rounded-3 text-decoration-none d-flex justify-content-between align-items-center border">
                                        <div>
                                            <div class="fw-semibold text-dark">Articles</div>
                                            <div class="text-secondary small">Manage saved posts</div>
                                        </div>
                                        <span class="text-primary">&rarr;</span>
                                    </a>
                                    <a href="{{ route('portal.articles.deleted') }}"
                                        class="p-3 rounded-3 text-decoration-none d-flex justify-content-between align-items-center border">
                                        <div>
                                            <div class="fw-semibold text-dark">Archived Articles</div>
                                            <div class="text-secondary small">Restore deleted posts</div>
                                        </div>
                                        <span class="text-primary">&rarr;</span>
                                    </a>
                                    <a href="{{ route('web.home') }}" target="_blank"
                                        class="p-3 rounded-3 text-decoration-none d-flex justify-content-between align-items-center border">
                                        <div>
                                            <div class="fw-semibold text-dark">Live Website</div>
                                            <div class="text-secondary small">View published content</div>
                                        </div>
                                        <span class="text-primary">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
@endsection

@section('page-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dateTimeEl = document.getElementById('live-date-time');

            function updateDateTime() {
                const now = new Date();
                const datePart = now.toLocaleDateString('en-US', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                const timePart = now.toLocaleTimeString('en-US', {
                    hour: 'numeric',
                    minute: '2-digit',
                    second: '2-digit'
                });
                dateTimeEl.textContent = `${datePart} \u2022 ${timePart}`;
            }

            if (dateTimeEl) {
                updateDateTime();
                setInterval(updateDateTime, 1000);
            }
        });
    </script>
@endsection
