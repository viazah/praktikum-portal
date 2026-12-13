<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $author = User::factory()->create(['name' => 'Redaksi URI']);

        foreach (range(1, 10) as $number) {
            $firstArticle = $number === 1;
            Post::factory()->published()->create([
                'user_id' => $author->getKey(),
                'type' => Post::TYPE_NEWS,
                'title' => $firstArticle ? 'URI Kukuhkan 2.450 Wisudawan Periode Desember 2026' : 'URI Article '.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'slug' => $firstArticle ? 'uri-kukuhkan-2450-wisudawan-desember-2026' : 'uri-article-'.$number,
                'category' => $firstArticle ? 'Institusi' : 'Akademik',
                'summary' => $firstArticle ? 'Wisudawan URI mengikuti upacara kelulusan.' : 'Ringkasan artikel kampus.',
                'content' => 'Isi berita untuk artikel '.$number,
                'published_at' => now()->subDays($number - 1),
            ]);
        }

        Post::factory()->announcement()->published()->create([
            'user_id' => $author->getKey(),
            'title' => 'Pengumuman Jadwal Akademik',
            'slug' => 'pengumuman-jadwal-akademik',
        ]);
        HeroSlide::factory()->create(['title' => 'Sorotan Database']);
        Page::factory()->create(['type' => Page::TYPE_WELCOME, 'slug' => 'sambutan', 'title' => 'Sambutan Database', 'content' => 'Isi sambutan dari basis data.', 'status' => Page::STATUS_PUBLISHED]);
        Page::factory()->create(['type' => Page::TYPE_VISION, 'slug' => 'visi-uri', 'title' => 'Visi URI', 'content' => 'Visi dari basis data.', 'status' => Page::STATUS_PUBLISHED]);
        Page::factory()->create(['type' => Page::TYPE_MISSION, 'slug' => 'misi-uri', 'title' => 'Misi URI', 'content' => "Misi pertama\nMisi kedua", 'status' => Page::STATUS_PUBLISHED]);
        StudyProgram::factory()->create(['name' => 'Program Database', 'slug' => 'program-database']);
        Facility::factory()->create(['name' => 'Fasilitas Database', 'slug' => 'fasilitas-database']);
        Testimonial::factory()->create(['name' => 'Alumni Database']);
        SiteLink::factory()->create(['label' => 'Sistem Database', 'url' => 'https://example.test/sistem']);
    }

    public function test_all_public_pages_are_available(): void
    {
        $urls = [
            route('home'),
            route('profile'),
            route('programs'),
            route('facilities'),
            route('news.index'),
            route('news.show', 'uri-kukuhkan-2450-wisudawan-desember-2026'),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_public_pages_render_published_database_content(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Sorotan Database')
            ->assertSee('Sambutan Database')
            ->assertSee('Pengumuman Jadwal Akademik')
            ->assertSee('Program Database')
            ->assertSee('Fasilitas Database')
            ->assertSee('Alumni Database')
            ->assertSee('Sistem Database');

        $this->get(route('profile'))->assertOk()->assertSee('Visi dari basis data.')->assertSee('Misi pertama');
        $this->get(route('programs'))->assertOk()->assertSee('Program Database');
        $this->get(route('facilities'))->assertOk()->assertSee('Fasilitas Database');
    }

    public function test_news_search_and_category_filter_are_applied(): void
    {
        $this->get(route('news.index', ['q' => 'wisudawan', 'category' => 'Institusi']))
            ->assertOk()
            ->assertSee('URI Kukuhkan 2.450 Wisudawan Periode Desember 2026')
            ->assertDontSee('URI Article 02');
    }

    public function test_news_search_is_case_insensitive(): void
    {
        $this->get(route('news.index', ['q' => 'WISUDAWAN']))
            ->assertOk()
            ->assertSee('URI Kukuhkan 2.450 Wisudawan Periode Desember 2026')
            ->assertDontSee('URI Article 02');
    }

    public function test_news_list_is_paginated(): void
    {
        $this->get(route('news.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('URI Article 10')
            ->assertDontSee('URI Kukuhkan 2.450 Wisudawan Periode Desember 2026');
    }

    public function test_unknown_news_slug_returns_not_found(): void
    {
        $this->get(route('news.show', 'artikel-tidak-ada'))->assertNotFound();
    }
}
