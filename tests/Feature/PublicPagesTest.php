<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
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

    public function test_news_search_and_category_filter_are_applied(): void
    {
        $this->get(route('news.index', ['q' => 'wisudawan', 'category' => 'Institusi']))
            ->assertOk()
            ->assertSee('URI Kukuhkan 2.450 Wisudawan Periode Desember 2026')
            ->assertDontSee('Inovasi Panel Surya Efisiensi Tinggi Raih Paten Nasional');
    }

    public function test_news_list_is_paginated(): void
    {
        $this->get(route('news.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Pekan Kreativitas Civitas URI Hadirkan Karya Lintas Disiplin')
            ->assertDontSee('URI Kukuhkan 2.450 Wisudawan Periode Desember 2026');
    }

    public function test_unknown_news_slug_returns_not_found(): void
    {
        $this->get(route('news.show', 'artikel-tidak-ada'))->assertNotFound();
    }
}
