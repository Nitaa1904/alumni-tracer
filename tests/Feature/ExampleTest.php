<?php

use App\Models\User;

it('home redirects guest to login', function () {
    $response = $this->get('/');

    $response->assertRedirect('/login');
});

it('authenticated user can access home', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/');

    $response->assertStatus(200);
});