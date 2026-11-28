<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Unitkeep will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'full-service-management' => [
                'title' => 'Full-Service Management',
                'summary' => 'Leasing, collections, maintenance, and owner statements under one agreement.',
                'body' => 'Unitkeep keeps rent status, vendor spend, and renewals on the property job.',
                'image' => 'https://images.unsplash.com/photo-1560448204-e02f11c3be61?auto=format&fit=crop&w=1600&q=80',
            ],
            'leasing-placement' => [
                'title' => 'Leasing & Placement',
                'summary' => 'Marketing, showings, screening, and lease execution.',
                'body' => 'Placement jobs track applicants, deposits, and move-in checklists.',
                'image' => 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=1600&q=80',
            ],
            'work-order-desk' => [
                'title' => 'Work-Order Desk',
                'summary' => 'Resident tickets with vendor dispatch and SLA notes.',
                'body' => 'Work orders store photos, approvals, and close-out timestamps.',
                'image' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80',
            ],
            'owner-reporting' => [
                'title' => 'Owner Reporting',
                'summary' => 'Monthly packets with rent, repairs, and reserve notes.',
                'body' => 'Owners see the same numbers the office uses — not a delayed PDF dump.',
                'image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1600&q=80',
            ],
            'turnover-prep' => [
                'title' => 'Turnover Prep',
                'summary' => 'Make-ready scopes between residents with punch lists.',
                'body' => 'Turnovers schedule paint, clean, and punch vendors against the vacant unit.',
                'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1600&q=80',
            ],
            'hoa-liaison' => [
                'title' => 'HOA Liaison',
                'summary' => 'Violation notices and amenity coordination for managed units.',
                'body' => 'HOA notes attach to the unit so leasing and maintenance stay aligned.',
                'image' => 'https://images.unsplash.com/photo-1460317440166-783457571dd4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
