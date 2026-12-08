@extends('web._layouts.main')

@section('content')
    <main class="flex-fill d-flex align-items-center justify-content-center" style="min-height: 75vh;">
        <div class="container py-5">
            <div class="row align-items-center gy-5 mb-5">
                <div class="col-md-6 text-center order-md-1">
                    <img src="{{ asset('assets/images/about1.svg') }}" alt="About Page Graphic" class="img-fluid">
                </div>

                <div class="col-md-6 text-center text-md-start order-md-2">
                    <span
                        class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                        {{ $about?->section_label ?: 'Who We Are' }}
                    </span>
                    <h1 class="display-4 fw-bold mb-3 text-dark">{{ $about->title ?? 'About Rtcl' }}</h1>
                    @if (!empty($about?->content))
                        <div class="lead text-secondary mb-4">{!! $about->content !!}</div>
                    @else
                        <p class="lead text-secondary mb-4">
                            Rtcl is a modern web publishing and article management platform designed to streamline content
                            creation, editorial organization, and reader engagement across a unified portal experience.
                        </p>
                    @endif
                    <div>
                        <a href="{{ route('web.contact') }}" class="btn btn-primary btn-lg px-4 shadow-sm">
                            {{ $about?->contact_button_label ?: 'Contact us' }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm text-start">
                        <div class="card-body p-4 d-flex flex-column">
                            <h3 class="card-title fw-bold text-dark mb-3">
                                {{ $about?->mission_title ?: 'Our Mission' }}
                            </h3>
                            @if (!empty($about?->mission_content))
                                <div class="card-text text-secondary mb-1 flex-grow-1">{!! $about->mission_content !!}</div>
                            @else
                                <p class="card-text text-secondary mb-1 flex-grow-1">
                                    To empower writers, editors, and administrators with an intuitive, structured workspace
                                    that makes publishing clear, reliable, and accessible to every reader.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm text-start">
                        <div class="card-body p-4 d-flex flex-column">
                            <h3 class="card-title fw-bold text-dark mb-3">
                                {{ $about?->vision_title ?: 'Our Vision' }}
                            </h3>
                            @if (!empty($about?->vision_content))
                                <div class="card-text text-secondary flex-grow-1 mb-0">{!! $about->vision_content !!}</div>
                            @else
                                <p class="card-text text-secondary flex-grow-1 mb-0">
                                    To serve as a trusted digital hub where well-organized articles and seamless content
                                    governance foster continuous learning and informed communities.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection