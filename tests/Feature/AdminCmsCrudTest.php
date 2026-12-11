<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCmsCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_crud_posts_with_xss_sanitization_and_image_upload(): void
    {
        Storage::fake('public');
        $super = User::where('role', 'super_admin')->firstOrFail();
        $category = Category::where('module_type', 'post')->firstOrFail();

        $this->actingAs($super)->post(route('admin.posts.store'), [
            'title' => 'Pengujian Berita Baru Madrasah',
            'category_id' => $category->id,
            'excerpt' => 'Ringkasan berita uji coba.',
            'content' => '<p>Konten sah madrasah.</p><script>alert("xss")</script>',
            'thumbnail' => UploadedFile::fake()->image('thumb.jpg'),
            'submit_action' => 'publish',
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Pengujian Berita Baru Madrasah')->firstOrFail();
        $this->assertStringNotContainsString('<script>', $post->content);
        $this->assertStringContainsString('Konten sah madrasah.', $post->content);
        Storage::disk('public')->assertExists($post->thumbnail_path);

        // Update post
        $this->actingAs($super)->put(route('admin.posts.update', $post), [
            'title' => 'Berita Diperbarui',
            'category_id' => $category->id,
            'content' => '<p>Isi diperbarui.</p>',
            'submit_action' => 'publish',
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertEquals('Berita Diperbarui', $post->fresh()->title);

        // Delete post
        $this->actingAs($super)->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'));
        $this->assertSoftDeleted('posts', ['id' => $post->id]);
    }

    public function test_admin_can_crud_teachers_galleries_documents_pages_and_settings(): void
    {
        Storage::fake('public');
        $super = User::where('role', 'super_admin')->firstOrFail();
        $galCat = Category::where('module_type', 'gallery')->firstOrFail();
        $docCat = Category::where('module_type', 'document')->firstOrFail();

        // Teacher CRUD
        $this->actingAs($super)->post(route('admin.teachers.store'), [
            'full_name' => 'Ustadz Hasan Basri, M.Pd',
            'position' => 'Guru Bahasa Arab',
            'category' => 'guru',
            'photo' => UploadedFile::fake()->image('guru.jpg'),
            'is_active' => '1',
        ])->assertRedirect(route('admin.teachers.index'));
        $this->assertDatabaseHas('teachers', ['full_name' => 'Ustadz Hasan Basri, M.Pd']);

        // Gallery Photo Upload
        $this->actingAs($super)->post(route('admin.galleries.store'), [
            'category_id' => $galCat->id,
            'media_type' => 'photo',
            'title' => 'Kegiatan Upacara Bendera',
            'image' => UploadedFile::fake()->image('upacara.jpg'),
        ])->assertRedirect(route('admin.galleries.index'));
        $this->assertDatabaseHas('galleries', ['title' => 'Kegiatan Upacara Bendera']);

        // Document Upload
        $this->actingAs($super)->post(route('admin.documents.store'), [
            'category_id' => $docCat->id,
            'title' => 'Surat Edaran Libur Semester',
            'file' => UploadedFile::fake()->create('edaran.pdf', 120, 'application/pdf'),
        ])->assertRedirect(route('admin.documents.index'));
        $this->assertDatabaseHas('documents', ['title' => 'Surat Edaran Libur Semester']);

        // Custom Page Create
        $this->actingAs($super)->post(route('admin.pages.store'), [
            'title' => 'Beasiswa Prestasi Santri',
            'content' => '<p>Informasi lengkap beasiswa.</p>',
            'is_published' => '1',
        ])->assertRedirect(route('admin.pages.index'));
        $this->assertDatabaseHas('pages', ['slug' => 'beasiswa-prestasi-santri']);

        // Settings Update
        $this->actingAs($super)->put(route('admin.settings.update'), [
            'school_name' => 'Madrasah Al-Hikmah Yogyakarta',
            'school_tagline' => 'Berilmu, Berakhlak, Berprestasi',
            'email' => 'info@madrasahalhikmah.sch.id',
            'phone' => '(0274) 558-2190',
            'address_short' => 'Sleman, DIY',
            'address_full' => 'Jl. Pendidikan Islam No. 45, Sleman',
        ])->assertRedirect(route('admin.settings.index'));

        $this->get(route('home'))->assertSee('Madrasah Al-Hikmah Yogyakarta');
    }
}
