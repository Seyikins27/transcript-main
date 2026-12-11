@extends('layout.body')

@section('content')
<section class="py-5 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #001A38 0%, #004282 100%);">
    <div class="container py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-2 text-uppercase">University Bulletin</span>
                <h1 class="display-5 fw-bolder text-white mb-2">Latest University News &amp; Notices</h1>
                <p class="text-white-50 mb-0">
                    Official updates from Babcock University Registry, academic calendar milestones, convocation announcements, and transcript service notices.
                </p>
            </div>
            <div class="col-lg-4">
                <form method="GET" action="{{ route('news.index') }}" class="d-flex gap-2">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control rounded-pill px-3" placeholder="Search news...">
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-dark">Search</button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-slate-light min-vh-100">
    <div class="container">
        <!-- Category Pills -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('news.index', request()->only('q')) }}" class="btn btn-sm rounded-pill px-3 {{ !request('category') ? 'btn-primary fw-bold' : 'btn-outline-secondary bg-white' }}">
                All Updates
            </a>
            @foreach($categories as $category)
                <a href="{{ route('news.index', array_merge(request()->only('q'), ['category' => $category])) }}"
                   class="btn btn-sm rounded-pill px-3 {{ request('category') === $category ? 'btn-primary fw-bold' : 'btn-outline-secondary bg-white' }}">
                    {{ $category }}
                </a>
            @endforeach
        </div>

        @if($featured && !request('category') && !request('q') && $articles->currentPage() === 1)
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5 bg-white">
                <div class="row g-0 align-items-center">
                    <div class="col-lg-5">
                        @if($featured->featured_image)
                            <img src="{{ Storage::disk('public')->url($featured->featured_image) }}" class="img-fluid w-100 h-100 object-fit-cover" style="min-height: 280px; max-height: 360px;" alt="{{ $featured->title }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center text-white" style="min-height: 280px; background: linear-gradient(135deg, #002B5C 0%, #0A3A75 100%);">
                                <div class="text-center p-4">
                                    <i class="bi bi-megaphone-fill text-warning display-3 mb-2"></i>
                                    <div class="fw-bold text-uppercase small tracking-wider">Featured Announcement</div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-7">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-warning text-dark rounded-pill">Featured</span>
                                <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $featured->category }}</span>
                                <span class="small text-muted">{{ optional($featured->published_at)->format('d M, Y') }}</span>
                            </div>
                            <h2 class="h3 fw-bold text-navy mb-3">{{ $featured->title }}</h2>
                            <p class="text-secondary mb-4">{{ $featured->summary ?: Str::limit(strip_tags($featured->content), 180) }}</p>
                            <a href="{{ route('news.show', $featured->slug) }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                Read Full Story <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="row g-4">
            @forelse($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-white">
                        @if($article->featured_image)
                            <img src="{{ Storage::disk('public')->url($article->featured_image) }}" class="card-img-top object-fit-cover" style="height: 190px;" alt="{{ $article->title }}">
                        @else
                            <div class="d-flex align-items-center justify-content-between px-4 py-3 text-white" style="background: linear-gradient(135deg, #002B5C 0%, #004282 100%);">
                                <span class="small fw-semibold text-warning">{{ $article->category }}</span>
                                <i class="bi bi-newspaper fs-4 text-white-50"></i>
                            </div>
                        @endif
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-center justify-content-between small text-muted mb-2">
                                <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $article->category }}</span>
                                <span>{{ optional($article->published_at)->format('d M, Y') }}</span>
                            </div>
                            <h3 class="h5 fw-bold text-navy mb-2">
                                <a href="{{ route('news.show', $article->slug) }}" class="text-decoration-none text-navy">{{ $article->title }}</a>
                            </h3>
                            <p class="text-secondary small flex-grow-1 mb-3">
                                {{ $article->summary ?: Str::limit(strip_tags($article->content), 120) }}
                            </p>
                            <a href="{{ route('news.show', $article->slug) }}" class="fw-semibold text-primary text-decoration-none small">
                                Read More <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                        <i class="bi bi-newspaper display-4 text-muted mb-3"></i>
                        <h3 class="h5 fw-bold text-navy">No News Articles Found</h3>
                        <p class="text-secondary mb-0">Check back later for official university announcements and updates.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-5">
            {{ $articles->links('pagination::bootstrap-5') }}
        </div>
    </div>
</section>

<style>
    .text-navy { color: #002B5C; }
    .bg-slate-light { background-color: #F8FAFC; }
</style>
@endsection
