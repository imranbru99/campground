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

        return back()->with('success', 'Thanks! Pinefold will follow up within one business day.');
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
            'rv-pad-night' => [
                'title' => 'RV Pad Night',
                'summary' => 'Full-hookup pads with amperage and length notes.',
                'body' => 'Pinefold matches pad specs to rig length so arrival is not a scramble for adapters.',
                'image' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1600&q=80',
            ],
            'tent-loop-night' => [
                'title' => 'Tent Loop Night',
                'summary' => 'Wooded tent sites with fire rings and picnic tables.',
                'body' => 'Tent loops include quiet-hour notes and bathhouse proximity on the guest record.',
                'image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1600&q=80',
            ],
            'group-site-booking' => [
                'title' => 'Group Site Booking',
                'summary' => 'Cluster sites for reunions and scout weekends.',
                'body' => 'Group bookings reserve neighboring pads and share one invoice for the organizer.',
                'image' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1600&q=80',
            ],
            'firewood-ice-desk' => [
                'title' => 'Firewood & Ice Desk',
                'summary' => 'Bundles and bags staged at the office window.',
                'body' => 'Supply desks track SKUs so evening guests leave with wood — not a second drive.',
                'image' => 'https://images.unsplash.com/photo-1537905569824-f89f14cceb68?auto=format&fit=crop&w=1600&q=80',
            ],
            'bathhouse-access-pack' => [
                'title' => 'Bathhouse Access Pack',
                'summary' => 'Hot showers and laundry tokens for multi-night stays.',
                'body' => 'Access packs document guest counts so cleaning crews know peak windows.',
                'image' => 'https://images.unsplash.com/photo-1445308394109-4ec2920981b1?auto=format&fit=crop&w=1600&q=80',
            ],
            'trail-day-add-on' => [
                'title' => 'Trail-Day Add-On',
                'summary' => 'Day-use parking and picnic tables for hikers.',
                'body' => 'Trail add-ons keep day guests off overnight pads while still feeding the ops board.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
