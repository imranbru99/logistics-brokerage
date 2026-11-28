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

        return back()->with('success', 'Thanks! Lanebridge will follow up within one business day.');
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
            'ltl-tendering' => [
                'title' => 'LTL Tendering',
                'summary' => 'Multi-stop and pallet freight matched to reliable LTL networks.',
                'body' => 'Lanebridge consolidates pallet counts, class, and accessorials so LTL quotes reflect the dock — not a guess.',
                'image' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1600&q=80',
            ],
            'ftl-truckload' => [
                'title' => 'FTL / Truckload',
                'summary' => 'Full truckload lanes with vetted carriers and transit windows.',
                'body' => 'We tender FTL with insurance and authority checks, then track exceptions until POD lands.',
                'image' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80',
            ],
            'expedited-freight' => [
                'title' => 'Expedited Freight',
                'summary' => 'Hot loads and team drivers when the production line cannot wait.',
                'body' => 'Expedite scopes include ETA commitments and escalation paths on the load file.',
                'image' => 'https://images.unsplash.com/photo-1605745341112-859df2793f69?auto=format&fit=crop&w=1600&q=80',
            ],
            'refrigerated-lanes' => [
                'title' => 'Refrigerated Lanes',
                'summary' => 'Temperature-controlled freight with setpoint notes.',
                'body' => 'Reefer bookings log setpoints and temp checks so cold-chain claims stay defensible.',
                'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80',
            ],
            'cross-dock-coord' => [
                'title' => 'Cross-Dock Coordination',
                'summary' => 'Brokered handoffs between inbound and outbound dock windows.',
                'body' => 'We align appointments so cross-dock dwell does not eat your margin.',
                'image' => 'https://images.unsplash.com/photo-1580674285054-bed31e145f59?auto=format&fit=crop&w=1600&q=80',
            ],
            'rate-quote-desk' => [
                'title' => 'Rate Quote Desk',
                'summary' => 'Same-day rate shopping with documented carrier options.',
                'body' => 'Quotes list carriers, transit, and accessorials so procurement can approve with eyes open.',
                'image' => 'https://images.unsplash.com/photo-1592838064575-70ed626d3a47?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
