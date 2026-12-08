@extends('backoffice._layouts.main')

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
                            Welcome back, {{ auth('admin')->user()->name ?? 'Admin' }}
                        </h1>
                        <p class="text-secondary small mb-1">
                            <span id="live-date-time">{{ now()->format('l, F j, Y • g:i:s A') }}</span>
                        </p>
                        <p class="text-secondary small mb-0">
                            Manage your public pages and review published Rtcl content.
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
                            Total Articles
                        </span>
                        <div
                            class="d-flex flex-column flex-sm-row align-items-center align-items-sm-baseline justify-content-center justify-content-sm-start gap-1 gap-sm-2">
                            <span class="h3 h2-sm fw-bold text-dark mb-0">{{ $stats['total_articles'] }}</span>
                            <a href="{{ route('backoffice.article_status_management.index') }}"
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
                            <a href="{{ route('backoffice.article_status_management.index') }}"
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

                {{-- Stacked Article Breakdown Bar --}}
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
                    <h2 class="h6 fw-bold text-dark mb-0">Account Management</h2>
                    <span class="text-secondary small">Review and manage portal accounts</span>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="{{ route('backoffice.admin_account_management.index') }}"
                            class="p-3 rounded-3 text-decoration-none d-flex justify-content-between align-items-center border h-100">
                            <div>
                                <div class="fw-semibold text-dark">Admin Accounts</div>
                                <div class="text-secondary small">{{ $stats['admin_accounts'] }} accounts</div>
                            </div>
                            <span class="text-primary">&rarr;</span>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('backoffice.user_account_management.index') }}"
                            class="p-3 rounded-3 text-decoration-none d-flex justify-content-between align-items-center border h-100">
                            <div>
                                <div class="fw-semibold text-dark">User Portal Accounts</div>
                                <div class="text-secondary small">{{ $stats['user_accounts'] }} accounts</div>
                            </div>
                            <span class="text-primary">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Box 4: Recent Activity (2 columns) --}}
            <div class="row g-3 flex-fill">
                <div class="col-lg-6">
                    <div class="border rounded-3 p-3 p-md-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <div>
                                <h2 class="h6 fw-bold text-dark mb-0">Recent Contact Messages</h2>
                                <span class="text-secondary small">Latest 5 inquiries from the contact page</span>
                            </div>
                            <a href="{{ route('backoffice.contact_messages.index') }}"
                                class="btn btn-sm btn-outline-primary">
                                View All
                            </a>
                        </div>
                        @if ($recent_messages->isEmpty())
                            <p class="text-secondary small mb-0">No contact messages yet.</p>
                        @else
                            <div class="list-group list-group-flush">
                                @foreach ($recent_messages as $message)
                                    <div class="list-group-item px-0 py-2">
                                        <div
                                            class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                            <div class="fw-semibold text-dark">
                                                {{ $message->subject ?: 'No subject' }}
                                            </div>
                                            <span class="text-secondary small">
                                                {{ $message->created_at?->format('M j, Y • g:i A') }}
                                            </span>
                                        </div>
                                        <div class="text-secondary small mb-1">
                                            From {{ $message->name }} ({{ $message->email }})
                                        </div>
                                        <p class="text-dark small mb-0">
                                            {{ \Illuminate\Support\Str::limit($message->content, 140) }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="border rounded-3 p-3 p-md-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <div>
                                <h2 class="h6 fw-bold text-dark mb-0">Recent Articles</h2>
                                <span class="text-secondary small">{{ $stats['inactive_articles'] }} inactive / hidden</span>
                            </div>
                            <a href="{{ route('backoffice.article_status_management.index') }}"
                                class="btn btn-sm btn-outline-primary">
                                Manage All
                            </a>
                        </div>
                        @if ($recent_articles->isEmpty())
                            <p class="text-secondary small mb-0">No articles submitted yet.</p>
                        @else
                            <div class="list-group list-group-flush">
                                @foreach ($recent_articles as $article)
                                    <div
                                        class="list-group-item px-0 py-2 d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <div class="fw-semibold text-dark small">
                                                {{ $article->name ?: 'Untitled article' }}
                                            </div>
                                            <div class="text-secondary" style="font-size: 0.78rem;">
                                                By {{ $article->user->name ?? 'Unknown' }} &bull;
                                                {{ $article->created_at?->format('M j, Y') }}
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                            @if ($article->is_featured)
                                                <span
                                                    class="badge bg-warning-subtle text-warning border border-warning-subtle">Featured</span>
                                            @endif
                                            <span
                                                class="badge {{ $article->status === 'active' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }}">
                                                {{ ucfirst($article->status ?? 'active') }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Box 5: CMS & Content Quick Access --}}
            <div class="border rounded-3 p-3 p-md-4">
                <div class="d-flex flex-wrap gap-1 justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold text-dark mb-0">CMS &amp; Content Quick Access</h2>
                    <span class="text-secondary small">Edit public website pages</span>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="{{ route('backoffice.cms.home') }}"
                            class="p-3 rounded-3 text-decoration-none d-flex justify-content-between align-items-center border h-100">
                            <div>
                                <div class="fw-semibold text-dark">Home Page</div>
                                <div class="text-secondary small">Hero, highlights &amp; layout</div>
                            </div>
                            <span class="text-primary">&rarr;</span>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('backoffice.cms.about') }}"
                            class="p-3 rounded-3 text-decoration-none d-flex justify-content-between align-items-center border h-100">
                            <div>
                                <div class="fw-semibold text-dark">About Page</div>
                                <div class="text-secondary small">Mission &amp; site overview</div>
                            </div>
                            <span class="text-primary">&rarr;</span>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('backoffice.cms.contact') }}"
                            class="p-3 rounded-3 text-decoration-none d-flex justify-content-between align-items-center border h-100">
                            <div>
                                <div class="fw-semibold text-dark">Contact Page</div>
                                <div class="text-secondary small">Contact details &amp; copy</div>
                            </div>
                            <span class="text-primary">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

                </div>
            </div>
        </div>
    </main>
@endsection

@section('page-styles')
    <style>
        body {
            background-color: lavenderblush;
        }
    </style>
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
