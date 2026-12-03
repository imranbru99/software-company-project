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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Software Company Project',
                'category' => 'Local business',
                'blurb' => 'Job code, Client, Job state, Job title, External reference, Sequence',
                'body' => 'Cedarhall records Software Company Project for Software Company Project in Dubai.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Software Company Project',
                'category' => 'Local business',
                'blurb' => 'Account, Contact, Amount, External reference, Source, Sequence',
                'body' => 'Cedarhall records Accounts · Software Company Project for Software Company Project in Dubai.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Cedarhall',
                'category' => 'Local business',
                'blurb' => 'Reference, Currency, Money note, Due, Tax, Method',
                'body' => 'Cedarhall records Money · Cedarhall for Software Company Project in Dubai.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Dubai',
                'category' => 'Local business',
                'blurb' => 'Language, Hourly rate, Hours this week, Active, Review, Crew note',
                'body' => 'Cedarhall records Crew · Dubai for Software Company Project in Dubai.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Software Company Project',
                'category' => 'Local business',
                'blurb' => 'Tax number, Pack quantity, Preferred, Minimum order, Contract until, Supply note',
                'body' => 'Cedarhall records Suppliers · Software Company Project for Software Company Project in Dubai.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Cedarhall',
                'category' => 'Local business',
                'blurb' => 'Location, Follow up, Closed, Severity, Visible to the team, Extra note',
                'body' => 'Cedarhall records Diary · Cedarhall for Software Company Project in Dubai.',
                'image' => '',
            ],
        ];
    }
}
