<?php

use App\Laravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('groups the portal and logout links under the authenticated account menu', function () {
    $user = User::create([
        'name' => 'Navigation User',
        'email' => 'navigation-user@example.test',
        'password' => bcrypt('Password123!'),
    ]);

    $this->actingAs($user, 'user')
        ->get(route('web.home'))
        ->assertOk()
        ->assertSee('Navigation User')
        ->assertSee('data-bs-toggle="dropdown"', false)
        ->assertSee('User Portal')
        ->assertSee(route('portal.logout'), false)
        ->assertSee('Logout');
});
