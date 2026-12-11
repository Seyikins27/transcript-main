<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FrequentlyAskedQuestion;
use App\Models\News;
use App\Models\TranscriptRequest;
use App\Services\BucommsService;
use Illuminate\View\View;

class FrontController extends Controller
{
    public function index(): View
    {
        $faqs = FrequentlyAskedQuestion::where('active', true)->get();
        $latestNews = News::published()
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('front.index', compact('faqs', 'latestNews'));
    }

    public function news(Request $request): View
    {
        $query = News::published()->orderByDesc('published_at');

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        if ($request->filled('q')) {
            $search = '%' . trim($request->string('q')->toString()) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere('summary', 'like', $search)
                    ->orWhere('content', 'like', $search);
            });
        }

        $featured = News::published()->where('is_featured', true)->orderByDesc('published_at')->first();
        $articles = $query->paginate(9)->withQueryString();
        $categories = News::published()->select('category')->distinct()->pluck('category');

        return view('front.news.index', compact('articles', 'featured', 'categories'));
    }

    public function newsShow(string $slug): View
    {
        $article = News::published()->where('slug', $slug)->firstOrFail();

        $relatedNews = News::published()
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        return view('front.news.show', compact('article', 'relatedNews'));
    }

    public function track(Request $request): View
    {
        $trackingId = trim($request->string('tracking_id')->toString());
        $transcriptRequest = null;
        $bucommsTracking = null;

        if ($trackingId !== '') {
            $transcriptRequest = TranscriptRequest::with(['transcript_type', 'country', 'state'])
                ->where('tracking_id', $trackingId)
                ->orWhere('trans_ref', $trackingId)
                ->orWhere('bucomms_memo_id', $trackingId)
                ->first();

            if ($transcriptRequest) {
                $bucommsTracking = app(BucommsService::class)->syncMemoTracking($transcriptRequest);
            }
        }

        return view('front.track', compact('trackingId', 'transcriptRequest', 'bucommsTracking'));
    }
}
