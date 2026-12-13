<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        $publishedNews = Post::query()
            ->with('user')
            ->where('type', Post::TYPE_NEWS)
            ->where('status', Post::STATUS_PUBLISHED)
            ->orderByDesc('published_at');

        return view('public.home', [
            'slides' => HeroSlide::query()
                ->where('is_active', true)
                ->orderBy('position')
                ->get()
                ->map(fn (HeroSlide $slide): array => [
                    'id' => $slide->getKey(),
                    'title' => $slide->title,
                    'subtitle' => $slide->subtitle,
                    'image' => $slide->image_url,
                    'button_label' => $slide->button_label,
                    'button_url' => $slide->button_url,
                ]),
            'welcome' => Page::query()->where('type', Page::TYPE_WELCOME)->where('status', Page::STATUS_PUBLISHED)->first(),
            'news' => (clone $publishedNews)->take(3)->get(),
            'announcements' => Post::query()
                ->where('type', Post::TYPE_ANNOUNCEMENT)
                ->where('status', Post::STATUS_PUBLISHED)
                ->orderByDesc('published_at')
                ->take(4)
                ->get(),
            'programs' => StudyProgram::query()->where('is_active', true)->orderBy('position')->take(3)->get(),
            'facilities' => Facility::query()->where('is_active', true)->orderBy('position')->take(3)->get(),
            'testimonials' => Testimonial::query()->where('is_active', true)->orderBy('position')->take(4)->get(),
        ]);
    }

    public function profile(): View
    {
        $vision = Page::query()->where('type', Page::TYPE_VISION)->where('status', Page::STATUS_PUBLISHED)->first();
        $mission = Page::query()->where('type', Page::TYPE_MISSION)->where('status', Page::STATUS_PUBLISHED)->first();

        return view('public.profile', [
            'vision' => $vision,
            'mission' => $mission,
            'missions' => $mission
                ? array_values(array_filter(preg_split('/\\R+/u', trim($mission->content)) ?: []))
                : [],
        ]);
    }

    public function programs(): View
    {
        return view('public.programs', [
            'programs' => StudyProgram::query()->where('is_active', true)->orderBy('position')->orderBy('name')->paginate(12),
        ]);
    }

    public function facilities(): View
    {
        return view('public.facilities', [
            'facilities' => Facility::query()->where('is_active', true)->orderBy('position')->orderBy('name')->paginate(12),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $news = Post::query()
            ->with('user')
            ->where('type', Post::TYPE_NEWS)
            ->where('status', Post::STATUS_PUBLISHED)
            ->when($query !== '', function (Builder $builder) use ($query): void {
                $builder->where(function (Builder $search) use ($query): void {
                    $search->whereLike('title', '%'.$query.'%', false)
                        ->orWhereLike('summary', '%'.$query.'%', false)
                        ->orWhereLike('category', '%'.$query.'%', false)
                        ->orWhereLike('content', '%'.$query.'%', false);
                });
            })
            ->when($category !== '', fn (Builder $builder) => $builder->where('category', $category))
            ->orderByDesc('published_at');

        return view('public.news.index', [
            'news' => $news->paginate(9)->withQueryString(),
            'query' => $query,
            'category' => $category,
            'categories' => Post::query()
                ->where('type', Post::TYPE_NEWS)
                ->where('status', Post::STATUS_PUBLISHED)
                ->whereNotNull('category')
                ->select('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
        ]);
    }

    public function newsShow(string $slug): View
    {
        $article = Post::query()
            ->with('user')
            ->where('type', Post::TYPE_NEWS)
            ->where('status', Post::STATUS_PUBLISHED)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.news.show', [
            'article' => $article,
            'latestNews' => Post::query()
                ->with('user')
                ->where('type', Post::TYPE_NEWS)
                ->where('status', Post::STATUS_PUBLISHED)
                ->whereKeyNot($article->getKey())
                ->orderByDesc('published_at')
                ->take(4)
                ->get(),
        ]);
    }
}
