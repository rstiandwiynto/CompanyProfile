<?php

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\News;
use App\Models\User;
use App\Models\WebsiteSetting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('admin and editor can create, update, and delete news with image upload', function () {
    Storage::fake('public');
    $this->seed(DatabaseSeeder::class);

    $editor = User::where('role', User::ROLE_EDITOR)->firstOrFail();
    $category = Category::firstOrFail();

    $image = UploadedFile::fake()->image('rotio-promo.jpg', 800, 600);

    $this->actingAs($editor)
        ->post(route('admin.news.store'), [
            'category_id' => $category->id,
            'title' => 'Berita Uji Coba Roti O Baru',
            'excerpt' => 'Ringkasan berita uji coba.',
            'content' => 'Konten lengkap berita uji coba Roti O Indonesia.',
            'thumbnail' => $image,
            'status' => News::STATUS_PUBLISHED,
        ])
        ->assertRedirect(route('admin.news.index'));

    $news = News::where('title', 'Berita Uji Coba Roti O Baru')->firstOrFail();
    expect($news->slug)->toBe('berita-uji-coba-roti-o-baru');
    Storage::disk('public')->assertExists($news->thumbnail);

    // Update to draft
    $this->actingAs($editor)
        ->put(route('admin.news.update', $news), [
            'category_id' => $category->id,
            'title' => 'Berita Uji Coba Diedit',
            'excerpt' => 'Ringkasan diedit.',
            'content' => 'Konten berita diedit.',
            'status' => News::STATUS_DRAFT,
        ])
        ->assertRedirect(route('admin.news.index'));

    $news->refresh();
    expect($news->status)->toBe(News::STATUS_DRAFT);

    $thumbnailPath = $news->thumbnail;
    $this->actingAs($editor)
        ->delete(route('admin.news.destroy', $news))
        ->assertRedirect(route('admin.news.index'));

    expect(News::find($news->id))->toBeNull();
    Storage::disk('public')->assertMissing($thumbnailPath);
});

test('gallery validates file types and stores photo or video uploads', function () {
    Storage::fake('public');
    $this->seed(DatabaseSeeder::class);
    $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

    // Reject invalid file type for photo
    $badFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
    $this->actingAs($admin)
        ->post(route('admin.gallery.store'), [
            'title' => 'Invalid Photo',
            'type' => Gallery::TYPE_PHOTO,
            'file' => $badFile,
        ])
        ->assertSessionHasErrors('file');

    // Accept valid photo
    $photo = UploadedFile::fake()->image('gerai.png', 1024, 768);
    $this->actingAs($admin)
        ->post(route('admin.gallery.store'), [
            'title' => 'Foto Gerai Stasiun',
            'description' => 'Suasana gerai pagi hari.',
            'type' => Gallery::TYPE_PHOTO,
            'file' => $photo,
            'is_featured' => '1',
        ])
        ->assertRedirect(route('admin.gallery.index'));

    $galleryItem = Gallery::where('title', 'Foto Gerai Stasiun')->firstOrFail();
    Storage::disk('public')->assertExists($galleryItem->file_path);
});

test('admin can update company profile, website settings, and manage visitor messages', function () {
    Storage::fake('public');
    $this->seed(DatabaseSeeder::class);
    $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

    // Update profile
    $this->actingAs($admin)
        ->put(route('admin.profile.update'), [
            'company_name' => 'PT Sebastian Citra Indonesia',
            'tagline' => 'Harum Kopinya Menggoda',
            'purpose' => 'Tujuan baru perusahaan.',
            'vision' => 'Visi baru perusahaan.',
            'mission' => "Misi pertama\nMisi kedua",
        ])
        ->assertRedirect(route('admin.profile.edit'));

    expect(CompanyProfile::first()->vision)->toBe('Visi baru perusahaan.');

    // Update website settings with logo
    $newLogo = UploadedFile::fake()->image('new-logo.png', 300, 300);
    $this->actingAs($admin)
        ->put(route('admin.settings.update'), [
            'site_name' => "Roti'O Official",
            'site_tagline' => 'PT Sebastian Citra Indonesia',
            'logo' => $newLogo,
            'email' => 'care@rotio.id',
            'phone' => '0813-1899-9227',
            'instagram_url' => 'https://www.instagram.com/rotio.indonesia',
        ])
        ->assertRedirect(route('admin.settings.edit'));

    $setting = WebsiteSetting::first();
    expect($setting->site_name)->toBe("Roti'O Official");
    Storage::disk('public')->assertExists($setting->logo);

    // Read & delete contact message
    $msg = ContactMessage::where('is_read', false)->firstOrFail();
    $this->actingAs($admin)
        ->get(route('admin.messages.show', $msg))
        ->assertOk()
        ->assertSee($msg->message);

    expect($msg->fresh()->is_read)->toBeTrue();

    $this->actingAs($admin)
        ->delete(route('admin.messages.destroy', $msg))
        ->assertRedirect(route('admin.messages.index'));

    expect(ContactMessage::find($msg->id))->toBeNull();
});

test('admin and editor can manage product menu items with image upload', function () {
    Storage::fake('public');
    $this->seed(DatabaseSeeder::class);
    $editor = User::where('role', User::ROLE_EDITOR)->firstOrFail();

    $image = UploadedFile::fake()->image('cheese-bun.png', 600, 600);

    $this->actingAs($editor)
        ->post(route('admin.menus.store'), [
            'name' => 'Cheese Coffee Bun Spesial',
            'category' => Menu::CATEGORY_SIGNATURE,
            'price' => 17000,
            'badge' => 'Baru',
            'is_hot' => '1',
            'image' => $image,
            'description' => 'Roti kopi dengan isian keju meleleh.',
            'is_active' => '1',
            'sort_order' => 20,
        ])
        ->assertRedirect(route('admin.menus.index'));

    $menu = Menu::where('name', 'Cheese Coffee Bun Spesial')->firstOrFail();
    Storage::disk('public')->assertExists($menu->image);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Cheese Coffee Bun Spesial');

    $imagePath = $menu->image;
    $this->actingAs($editor)
        ->delete(route('admin.menus.destroy', $menu))
        ->assertRedirect(route('admin.menus.index'));

    expect(Menu::find($menu->id))->toBeNull();
    Storage::disk('public')->assertMissing($imagePath);

    // Deleted menu must not reappear on homepage
    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Cheese Coffee Bun Spesial')
        ->assertDontSee('Golden Butter Croissant');
});
