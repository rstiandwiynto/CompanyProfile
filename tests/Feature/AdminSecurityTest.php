<?php

use App\Models\Category;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;

test('admin routes redirect unauthenticated guests to login', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    $this->get(route('admin.news.index'))->assertRedirect(route('login'));
    $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    $this->get(route('admin.settings.edit'))->assertRedirect(route('login'));
});

test('users can authenticate and logout cleanly', function () {
    $this->seed(DatabaseSeeder::class);

    $this->post(route('login.attempt'), [
        'email' => 'admin@rotio.id',
        'password' => 'WrongPass1!',
    ])->assertSessionHasErrors('email');

    $this->post(route('login.attempt'), [
        'email' => 'admin@rotio.id',
        'password' => 'AdminRotio#2026',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticated();

    $this->post(route('logout'))->assertRedirect(route('login'));
    $this->assertGuest();
});

test('editor cannot access admin-only user management or website settings', function () {
    $this->seed(DatabaseSeeder::class);
    $editor = User::where('role', User::ROLE_EDITOR)->firstOrFail();

    $this->actingAs($editor)
        ->get(route('admin.dashboard'))
        ->assertOk();

    $this->actingAs($editor)
        ->get(route('admin.news.index'))
        ->assertOk();

    $this->actingAs($editor)
        ->get(route('admin.menus.index'))
        ->assertOk();

    $this->actingAs($editor)
        ->get(route('admin.gallery.index'))
        ->assertOk();

    $this->actingAs($editor)
        ->get(route('admin.profile.edit'))
        ->assertForbidden();

    $this->actingAs($editor)
        ->get(route('admin.messages.index'))
        ->assertForbidden();

    $this->actingAs($editor)
        ->get(route('admin.users.index'))
        ->assertForbidden();

    $this->actingAs($editor)
        ->get(route('admin.settings.edit'))
        ->assertForbidden();
});

test('admin URLs reject raw numeric IDs and require encrypted route keys', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
    $category = Category::firstOrFail();

    // Numeric ID is rejected with 404
    $this->actingAs($admin)
        ->get('/admin/categories/'.$category->id.'/edit')
        ->assertNotFound();

    // Encrypted route key resolves properly
    expect($category->getRouteKey())->not->toBe((string) $category->id);

    $this->actingAs($admin)
        ->get(route('admin.categories.edit', $category))
        ->assertOk()
        ->assertSee($category->name);
});

test('user creation enforces strong password rules and hashes password', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

    // Weak passwords fail (missing uppercase, number, symbol, or < 8 chars)
    $this->actingAs($admin)
        ->post(route('admin.users.store'), [
            'name' => 'Weak User',
            'email' => 'weak@rotio.id',
            'role' => User::ROLE_EDITOR,
            'password' => 'weakpass',
            'password_confirmation' => 'weakpass',
        ])
        ->assertSessionHasErrors('password');

    // Strong password succeeds and is hashed
    $this->actingAs($admin)
        ->post(route('admin.users.store'), [
            'name' => 'Strong Editor',
            'email' => 'strong@rotio.id',
            'role' => User::ROLE_EDITOR,
            'password' => 'RotioStrong#99',
            'password_confirmation' => 'RotioStrong#99',
        ])
        ->assertRedirect(route('admin.users.index'));

    $created = User::where('email', 'strong@rotio.id')->firstOrFail();
    expect($created->password)->not->toBe('RotioStrong#99');
    expect(Hash::check('RotioStrong#99', $created->password))->toBeTrue();
});
