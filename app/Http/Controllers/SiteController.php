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

        return back()->with('success', 'Thanks! Atlaspine will follow up within one business day.');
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
            'destination-vaccine-consult' => [
                'title' => 'Destination Vaccine Consult',
                'summary' => 'Country risk review with a written shot plan.',
                'body' => 'Atlaspine attaches destination notes and timing so boosters are not forgotten.',
                'image' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80',
            ],
            'yellow-fever-certificate' => [
                'title' => 'Yellow Fever & Certificate',
                'summary' => 'Yellow fever vaccine with ICVP documentation.',
                'body' => 'Certificate jobs store lot numbers and visit photos on the record.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80',
            ],
            'hep-typhoid-series' => [
                'title' => 'Hep / Typhoid Series',
                'summary' => 'Hepatitis A/B and typhoid with series reminders.',
                'body' => 'Series jobs schedule dose two and three before departure.',
                'image' => 'https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&fit=crop&w=1600&q=80',
            ],
            'malaria-counseling' => [
                'title' => 'Malaria Counseling Visit',
                'summary' => 'Chemoprophylaxis options matched to itinerary.',
                'body' => 'Malaria visits log drug choice and start dates beside the invoice.',
                'image' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1600&q=80',
            ],
            'immunity-titer-labs' => [
                'title' => 'Immunity Titer Labs',
                'summary' => 'Measles, hep B, and varicella titers before travel.',
                'body' => 'Titer jobs attach results so unnecessary boosters are avoided.',
                'image' => 'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1600&q=80',
            ],
            'last-minute-travel-clinic' => [
                'title' => 'Last-Minute Travel Clinic',
                'summary' => 'Compressed protocols when departure is soon.',
                'body' => 'Rush clinics prioritize high-impact shots and document residual risk.',
                'image' => 'https://images.unsplash.com/photo-1612277795421-9bc7706a4a34?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
