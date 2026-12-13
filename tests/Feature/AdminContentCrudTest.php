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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['filesystems.content_disk' => 'content-test']);
        Storage::fake('content-test');
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_admin_can_create_update_search_and_delete_news_with_configured_image_storage(): void
    {
        $this->get(route('admin.posts.create', ['type' => Post::TYPE_NEWS]))
            ->assertOk()
            ->assertSee('Tambah berita');

        $this->post(route('admin.posts.store', ['type' => Post::TYPE_NEWS]), [
            'title' => 'Berita Uji Portal',
            'category' => 'Akademik',
            'summary' => 'Ringkasan uji data.',
            'content' => 'Isi berita untuk pengujian CRUD.',
            'status' => Post::STATUS_PUBLISHED,
            'image' => UploadedFile::fake()->image('cover.jpg'),
        ])->assertRedirect(route('admin.posts.index', ['type' => Post::TYPE_NEWS]));

        $post = Post::query()->where('title', 'Berita Uji Portal')->firstOrFail();
        $this->assertSame('berita-uji-portal', $post->slug);
        $this->assertSame(Post::TYPE_NEWS, $post->type);
        $this->assertNotNull($post->published_at);
        Storage::disk('content-test')->assertExists($post->image_path);
        $oldImage = $post->image_path;

        $this->get(route('admin.posts.edit', ['type' => Post::TYPE_NEWS, 'post' => $post]))
            ->assertOk()
            ->assertSee('Sunting berita');

        $this->get(route('admin.posts.index', ['type' => Post::TYPE_NEWS, 'q' => 'Uji Portal']))
            ->assertOk()
            ->assertSee('Berita Uji Portal');

        $this->put(route('admin.posts.update', ['type' => Post::TYPE_NEWS, 'post' => $post]), [
            'title' => 'Berita Portal Diperbarui',
            'category' => 'Institusi',
            'summary' => 'Ringkasan baru.',
            'content' => 'Isi terbaru.',
            'status' => Post::STATUS_DRAFT,
            'image' => UploadedFile::fake()->image('cover-baru.png'),
        ])->assertRedirect(route('admin.posts.index', ['type' => Post::TYPE_NEWS]));

        $post->refresh();
        $this->assertSame('berita-portal-diperbarui', $post->slug);
        $this->assertNull($post->published_at);
        Storage::disk('content-test')->assertMissing($oldImage);
        Storage::disk('content-test')->assertExists($post->image_path);
        $newImage = $post->image_path;

        $this->delete(route('admin.posts.destroy', ['type' => Post::TYPE_NEWS, 'post' => $post]))
            ->assertRedirect(route('admin.posts.index', ['type' => Post::TYPE_NEWS]));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('content-test')->assertMissing($newImage);
    }

    public function test_duplicate_slug_is_rejected_by_form_request(): void
    {
        Post::factory()->create([
            'type' => Post::TYPE_NEWS,
            'slug' => 'slug-sudah-ada',
        ]);

        $this->post(route('admin.posts.store', ['type' => Post::TYPE_NEWS]), [
            'title' => 'Slug Sudah Ada',
            'content' => 'Konten uji.',
            'status' => Post::STATUS_DRAFT,
        ])->assertSessionHasErrors('slug');
    }

    public function test_admin_can_manage_the_other_public_content_modules(): void
    {
        foreach ([
            route('admin.hero-slides.create'),
            route('admin.pages.create'),
            route('admin.study-programs.create'),
            route('admin.facilities.create'),
            route('admin.testimonials.create'),
            route('admin.site-links.create'),
            route('admin.users.create'),
        ] as $formUrl) {
            $this->get($formUrl)->assertOk();
        }

        $this->post(route('admin.hero-slides.store'), [
            'title' => 'Hero Database',
            'subtitle' => 'Sorotan dari database.',
            'button_label' => 'Jelajahi',
            'button_url' => 'https://example.test/program',
            'position' => 0,
            'is_active' => 1,
            'image' => UploadedFile::fake()->image('hero.jpg'),
        ])->assertRedirect(route('admin.hero-slides.index'));

        $this->post(route('admin.pages.store'), [
            'type' => Page::TYPE_WELCOME,
            'title' => 'Sambutan Database',
            'content' => 'Sambutan yang dikelola admin.',
            'status' => Page::STATUS_PUBLISHED,
            'image' => UploadedFile::fake()->image('sambutan.jpg'),
        ])->assertRedirect(route('admin.pages.index'));

        $this->post(route('admin.pages.store'), [
            'type' => Page::TYPE_VISION,
            'title' => 'Visi Database',
            'content' => 'Visi yang dikelola admin.',
            'status' => Page::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.pages.index'));

        $this->post(route('admin.pages.store'), [
            'type' => Page::TYPE_MISSION,
            'title' => 'Misi Database',
            'content' => "Misi pertama\nMisi kedua",
            'status' => Page::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.pages.index'));

        $this->post(route('admin.study-programs.store'), [
            'name' => 'Program CRUD',
            'degree' => 'S1',
            'accreditation' => 'Unggul',
            'icon' => 'school',
            'description' => 'Deskripsi program.',
            'position' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.study-programs.index'));

        $this->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas CRUD',
            'description' => 'Deskripsi fasilitas.',
            'position' => 1,
            'is_active' => 1,
            'image' => UploadedFile::fake()->image('facility.png'),
        ])->assertRedirect(route('admin.facilities.index'));

        $this->post(route('admin.testimonials.store'), [
            'name' => 'Alumni CRUD',
            'role' => 'Alumni',
            'quote' => 'Kutipan testimoni.',
            'position' => 1,
            'is_active' => 1,
            'image' => UploadedFile::fake()->image('avatar.jpg'),
        ])->assertRedirect(route('admin.testimonials.index'));

        $this->post(route('admin.site-links.store'), [
            'label' => 'Sistem Akademik',
            'url' => 'https://example.test/akademik',
            'group' => 'Layanan',
            'position' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.site-links.index'));

        $this->assertDatabaseHas('hero_slides', ['title' => 'Hero Database']);
        $this->assertDatabaseHas('pages', ['type' => Page::TYPE_WELCOME, 'slug' => 'sambutan-database']);
        $this->assertDatabaseHas('study_programs', ['slug' => 'program-crud']);
        $this->assertDatabaseHas('facilities', ['slug' => 'fasilitas-crud']);
        $this->assertDatabaseHas('testimonials', ['name' => 'Alumni CRUD']);
        $this->assertDatabaseHas('site_links', ['label' => 'Sistem Akademik']);

        foreach ([
            route('admin.hero-slides.edit', HeroSlide::query()->firstOrFail()),
            route('admin.pages.edit', Page::query()->where('type', Page::TYPE_WELCOME)->firstOrFail()),
            route('admin.study-programs.edit', StudyProgram::query()->firstOrFail()),
            route('admin.facilities.edit', Facility::query()->firstOrFail()),
            route('admin.testimonials.edit', Testimonial::query()->firstOrFail()),
            route('admin.site-links.edit', SiteLink::query()->firstOrFail()),
        ] as $editUrl) {
            $this->get($editUrl)->assertOk();
        }

        $this->get(route('home'))->assertOk()->assertSee('Hero Database')->assertSee('Sambutan Database')->assertSee('Program CRUD')->assertSee('Fasilitas CRUD');
        $this->get(route('profile'))->assertOk()->assertSee('Visi yang dikelola admin.')->assertSee('Misi pertama');
    }

    public function test_admin_can_create_update_and_delete_user_accounts(): void
    {
        $this->post(route('admin.users.store'), [
            'name' => 'Editor Portal',
            'email' => 'editor@example.test',
            'role' => User::ROLE_EDITOR,
            'password' => 'EditorSecure123!',
            'password_confirmation' => 'EditorSecure123!',
        ])->assertRedirect(route('admin.users.index'));

        $editor = User::query()->where('email', 'editor@example.test')->firstOrFail();
        $this->assertSame(User::ROLE_EDITOR, $editor->role);
        $this->assertTrue(Hash::check('EditorSecure123!', $editor->password));

        $this->put(route('admin.users.update', $editor), [
            'name' => 'Editor Diperbarui',
            'email' => 'editor@example.test',
            'role' => User::ROLE_ADMIN,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['id' => $editor->id, 'name' => 'Editor Diperbarui', 'role' => User::ROLE_ADMIN]);

        $this->delete(route('admin.users.destroy', $editor))->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }
}
