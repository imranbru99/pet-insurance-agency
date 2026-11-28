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

        return back()->with('success', 'Thanks! Coverpaw will follow up within one business day.');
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
            'plan-comparison' => [
                'title' => 'Plan Comparison Consult',
                'summary' => 'Side-by-side reviews of deductibles, reimbursements, and waiting periods.',
                'body' => 'Coverpaw maps lifestyle and breed risk so recommendations are grounded — not a one-carrier pitch.',
                'image' => 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1600&q=80',
            ],
            'new-enrollment' => [
                'title' => 'New Enrollment',
                'summary' => 'Application walkthroughs with document checklists and effective-date planning.',
                'body' => 'We help clients avoid common application mistakes that delay coverage start.',
                'image' => 'https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80',
            ],
            'multi-pet-bundle' => [
                'title' => 'Multi-Pet Bundle Review',
                'summary' => 'Household reviews for multi-pet discounts and staggered enrollments.',
                'body' => 'Bundle reviews keep each pet\'s waiting periods and deductibles visible.',
                'image' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80',
            ],
            'claims-coaching' => [
                'title' => 'Claims Coaching',
                'summary' => 'Invoice and medical-record checklists for cleaner submissions.',
                'body' => 'Coaching reduces back-and-forth with carriers when owners are already stressed.',
                'image' => 'https://images.unsplash.com/photo-1556745757-8d76bdb6984b?auto=format&fit=crop&w=1600&q=80',
            ],
            'renewal-review' => [
                'title' => 'Renewal Review',
                'summary' => 'Anniversary checks on premium changes, exclusions, and better-fit alternatives.',
                'body' => 'Renewals are decision points — we treat them that way, not as autopay noise.',
                'image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80',
            ],
            'employer-benefit-edu' => [
                'title' => 'Employer Benefit Education',
                'summary' => 'Lunch-and-learns explaining pet benefits for HR teams.',
                'body' => 'Education sessions help employees use benefits without misunderstanding waiting periods.',
                'image' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
