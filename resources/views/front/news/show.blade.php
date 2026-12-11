@extends('layout.body')

@section('content')
<section class="py-5 bg-slate-light min-vh-100">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('news.index') }}" class="text-decoration-none fw-semibold text-navy">
                <i class="bi bi-arrow-left me-1"></i> Back to All University News
            </a>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <article class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    @if($article->featured_image)
                        <img src="{{ Storage::disk('public')->url($article->featured_image) }}" class="w-100 object-fit-cover" style="max-height: 400px;" alt="{{ $article->title }}">
                    @endif
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-semibold">{{ $article->category }}</span>
                            <span class="small text-muted"><i class="bi bi-calendar3 me-1"></i>{{ optional($article->published_at)->format('F d, Y') }}</span>
                            @if($article->author)
                                <span class="small text-muted">&middot; By {{ $article->author->first_name }} {{ $article->author->last_name }}</span>
                            @endif
                        </div>

                        <h1 class="h2 fw-bolder text-navy mb-3">{{ $article->title }}</h1>

                        @if($article->summary)
                            <p class="lead fs-6 text-secondary border-start border-4 border-warning ps-3 py-1 mb-4">
                                {{ $article->summary }}
                            </p>
                        @endif

                        <div class="news-article-content text-dark lh-lg">
                            {!! $article->content !!}
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h3 class="h5 fw-bold text-navy mb-3">Latest Announcements</h3>
                    <div class="d-flex flex-column gap-3">
                        @forelse($relatedNews as $item)
                            <a href="{{ route('news.show', $item->slug) }}" class="text-decoration-none border-bottom pb-3">
                                <span class="badge bg-primary-subtle text-primary extra-small mb-1">{{ $item->category }}</span>
                                <div class="fw-semibold text-navy small">{{ $item->title }}</div>
                                <div class="text-muted extra-small mt-1">{{ optional($item->published_at)->format('d M, Y') }}</div>
                            </a>
                        @empty
                            <p class="small text-muted mb-0">No other announcements available.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background: linear-gradient(135deg, #001A38 0%, #004282 100%);">
                    <h3 class="h5 fw-bold text-white mb-2">Need a Transcript?</h3>
                    <p class="small text-white-50 mb-3">Register your academic &amp; career record for Registrar verification and apply online.</p>
                    <a href="{{ auth()->guard('requester')->check() ? route('portal.requests.create') : route('requester.register') }}" class="btn btn-warning rounded-pill fw-bold text-dark">
                        {{ auth()->guard('requester')->check() ? 'Start Transcript Request' : 'Register Now' }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .text-navy { color: #002B5C; }
    .bg-slate-light { background-color: #F8FAFC; }
    .extra-small { font-size: 0.78rem; }
</style>
@endsection
