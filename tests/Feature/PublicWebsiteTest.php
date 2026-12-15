<?php

use App\Models\ContactMessage;
use App\Models\News;
use Database\Seeders\DatabaseSeeder;

test('public homepage, profile, gallery, and contact pages render with company data', function () {
    $this->seed(DatabaseSeeder::class);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee("Roti'O")
        ->assertSee('PT Sebastian Citra Indonesia');

    $this->get(route('profile'))
        ->assertOk()
        ->assertSee('Visi Perusahaan')
        ->assertSee('Misi Perusahaan')
        ->assertSee('Tujuan Perusahaan');

    $this->get(route('gallery.index'))
        ->assertOk()
        ->assertSee("Roti'O Ice Cream Series")
        ->assertSee("Video Anniversary 11 Tahun Roti'O Indonesia");

    $this->get(route('gallery.index', ['tipe' => 'photo']))
        ->assertOk()
        ->assertSee("Crombo'O Choco Hazelnut")
        ->assertSee("Roti'O Signature Coffee Bun")
        ->assertDontSee("Video Anniversary 11 Tahun Roti'O Indonesia");

    $this->get(route('gallery.index', ['tipe' => 'video']))
        ->assertOk()
        ->assertSee("Video Anniversary 11 Tahun Roti'O Indonesia")
        ->assertDontSee("Crombo'O Choco Hazelnut");

    $this->get(route('contact.index'))
        ->assertOk()
        ->assertSee('0813-1899-9227')
        ->assertSee('Instagram');
});

test('public news supports search, category filtering, pagination, and hides drafts', function () {
    $this->seed(DatabaseSeeder::class);

    $this->get(route('news.index'))
        ->assertOk()
        ->assertSee("Crombo'O Choco Hazelnut Resmi Hadir")
        ->assertDontSee('Draft: Rencana Kampanye Menu Musiman Akhir Tahun');

    $this->get(route('news.index', ['q' => 'gula aren']))
        ->assertOk()
        ->assertSee('Chocolate Brown Sugar Favorit Keluarga')
        ->assertDontSee("Crombo'O Choco Hazelnut Resmi Hadir");

    $this->get(route('news.index', ['kategori' => 'ekspansi-gerai']))
        ->assertOk()
        ->assertSee('Ekspansi Gerai Baru di Koridor Transportasi Publik Jabodetabek')
        ->assertDontSee('Chocolate Brown Sugar Favorit Keluarga');

    $published = News::where('status', News::STATUS_PUBLISHED)->firstOrFail();
    $this->get(route('news.show', $published->slug))
        ->assertOk()
        ->assertSee($published->title);

    $draft = News::where('status', News::STATUS_DRAFT)->firstOrFail();
    $this->get(route('news.show', $draft->slug))
        ->assertNotFound();
});

test('visitor contact form validates input and stores message', function () {
    $this->seed(DatabaseSeeder::class);

    $this->post(route('contact.store'), [
        'name' => '',
        'email' => 'not-an-email',
        'subject' => '',
        'message' => 'short',
    ])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

    $this->post(route('contact.store'), [
        'name' => 'Dewi Lestari',
        'email' => 'dewi@example.com',
        'phone' => '08123456789',
        'subject' => 'Pemesanan Snack Box Seminar',
        'message' => 'Mohon informasi harga untuk pemesanan 80 box Roti O Coffee Bun.',
    ])->assertRedirect();

    expect(ContactMessage::where('email', 'dewi@example.com')->exists())->toBeTrue();
});
