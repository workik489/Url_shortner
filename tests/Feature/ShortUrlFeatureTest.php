<?php

use App\Models\Company;
use App\Models\Role;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Support\Str;

beforeEach(function () {
    Role::create(['name' => 'SuperAdmin']);
    Role::create(['name' => 'Admin']);
    Role::create(['name' => 'Member']);
});

it('allows_admin_to_create_short_urls', function () {
    $company = Company::create(['name' => 'Company A', 'email' => 'a@example.com']);
    $admin = User::factory()->create([
        'role_id' => Role::where('name', 'Admin')->first()->id,
        'company_id' => $company->id,
    ]);

    actingAs($admin)
        ->post(route('short-urls.store'), [
            'original_url' => 'https://example.com/admin',
        ])
        ->assertRedirect(route('short-urls.index'));

    $this->assertDatabaseHas('short_urls', [
        'original_url' => 'https://example.com/admin',
        'user_id' => $admin->id,
        'company_id' => $company->id,
    ]);
});

it('allows_member_to_create_short_urls', function () {
    $company = Company::create(['name' => 'Company B', 'email' => 'b@example.com']);
    $member = User::factory()->create([
        'role_id' => Role::where('name', 'Member')->first()->id,
        'company_id' => $company->id,
    ]);

    actingAs($member)
        ->post(route('short-urls.store'), [
            'original_url' => 'https://example.com/member',
        ])
        ->assertRedirect(route('short-urls.index'));

    $this->assertDatabaseHas('short_urls', [
        'original_url' => 'https://example.com/member',
        'user_id' => $member->id,
        'company_id' => $company->id,
    ]);
});

it('prevents_superadmin_from_creating_short_urls', function () {
    $superAdmin = User::factory()->create([
        'role_id' => Role::where('name', 'SuperAdmin')->first()->id,
    ]);

    actingAs($superAdmin)
        ->post(route('short-urls.store'), [
            'original_url' => 'https://example.com/super',
        ])
        ->assertStatus(403);
});

it('shows_admin_only_company_short_urls', function () {
    $companyA = Company::create(['name' => 'Company A', 'email' => 'a@example.com']);
    $companyB = Company::create(['name' => 'Company B', 'email' => 'b@example.com']);

    $admin = User::factory()->create([
        'role_id' => Role::where('name', 'Admin')->first()->id,
        'company_id' => $companyA->id,
    ]);

    ShortUrl::create([
        'original_url' => 'https://example.com/a1',
        'short_code' => Str::random(6),
        'user_id' => $admin->id,
        'company_id' => $companyA->id,
    ]);

    ShortUrl::create([
        'original_url' => 'https://example.com/a2',
        'short_code' => Str::random(6),
        'user_id' => $admin->id,
        'company_id' => $companyA->id,
    ]);

    ShortUrl::create([
        'original_url' => 'https://example.com/b1',
        'short_code' => Str::random(6),
        'user_id' => User::factory()->create([
            'role_id' => Role::where('name', 'Admin')->first()->id,
            'company_id' => $companyB->id,
        ])->id,
        'company_id' => $companyB->id,
    ]);

    actingAs($admin)
        ->get(route('short-urls.index'))
        ->assertViewHas('urls', function ($urls) use ($companyA) {
            return $urls->count() === 2 && $urls->every(fn ($url) => $url->company_id === $companyA->id);
        });
});

it('shows_member_only_their_own_short_urls', function () {
    $company = Company::create(['name' => 'Company C', 'email' => 'c@example.com']);

    $member = User::factory()->create([
        'role_id' => Role::where('name', 'Member')->first()->id,
        'company_id' => $company->id,
    ]);

    ShortUrl::create([
        'original_url' => 'https://example.com/mine',
        'short_code' => Str::random(6),
        'user_id' => $member->id,
        'company_id' => $company->id,
    ]);

    ShortUrl::create([
        'original_url' => 'https://example.com/other',
        'short_code' => Str::random(6),
        'user_id' => User::factory()->create([
            'role_id' => Role::where('name', 'Member')->first()->id,
            'company_id' => $company->id,
        ])->id,
        'company_id' => $company->id,
    ]);

    actingAs($member)
        ->get(route('short-urls.index'))
        ->assertViewHas('urls', function ($urls) use ($member) {
            return $urls->count() === 1 && $urls->first()->user_id === $member->id;
        });
});

it('redirects_public_short_urls_to_original_url', function () {
    $company = Company::create(['name' => 'Company D', 'email' => 'd@example.com']);
    $user = User::factory()->create([
        'role_id' => Role::where('name', 'Member')->first()->id,
        'company_id' => $company->id,
    ]);

    $shortUrl = ShortUrl::create([
        'original_url' => 'https://example.com/public',
        'short_code' => 'pub123',
        'user_id' => $user->id,
        'company_id' => $company->id,
    ]);

    $this->get('/s/' . $shortUrl->short_code)
        ->assertRedirect('https://example.com/public');
});
