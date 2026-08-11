<?php

use App\Models\Alumni;
use App\Models\Fakultas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest cannot access tracer study', function () {
    $response = $this->get('/tracer-study');

    $response->assertRedirect('/login');
});

test('authenticated user can view tracer study', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get('/tracer-study');

    $response->assertStatus(200);
    $response->assertSee('Tracer Study');
    $response->assertSee('Data Tracer Study');
});

test('tracer study displays alumni statistics', function () {
    $user = User::factory()->create();
    $fakultas = Fakultas::factory()->create();

    Alumni::factory()->create([
        'fakultas_id' => $fakultas->id,
        'status' => 'Bekerja',
    ]);

    Alumni::factory()->create([
        'fakultas_id' => $fakultas->id,
        'status' => 'Wirausaha',
    ]);

    Alumni::factory()->create([
        'fakultas_id' => $fakultas->id,
        'status' => 'Melanjutkan Studi',
    ]);

    Alumni::factory()->create([
        'fakultas_id' => $fakultas->id,
        'status' => 'Belum Bekerja',
    ]);

    $response = $this->actingAs($user)
        ->get('/tracer-study');

    $response->assertStatus(200);

    $response->assertViewHas('total', 4);
    $response->assertViewHas('bekerja', 1);
    $response->assertViewHas('wirausaha', 1);
    $response->assertViewHas('studi', 1);
    $response->assertViewHas('belumBekerja', 1);
});

test('tracer study can filter alumni by name', function () {
    $user = User::factory()->create();
    $fakultas = Fakultas::factory()->create();

    Alumni::factory()->create([
        'fakultas_id' => $fakultas->id,
        'nama' => 'Andi Pratama',
        'status' => 'Bekerja',
    ]);

    Alumni::factory()->create([
        'fakultas_id' => $fakultas->id,
        'nama' => 'Budi Santoso',
        'status' => 'Wirausaha',
    ]);

    $response = $this->actingAs($user)
        ->get('/tracer-study?nama=Andi');

    $response->assertStatus(200);
    $response->assertSee('Andi Pratama');
    $response->assertDontSee('Budi Santoso');
});

test('tracer study can filter alumni by status', function () {
    $user = User::factory()->create();
    $fakultas = Fakultas::factory()->create();

    Alumni::factory()->create([
        'fakultas_id' => $fakultas->id,
        'nama' => 'Alumni Bekerja',
        'status' => 'Bekerja',
    ]);

    Alumni::factory()->create([
        'fakultas_id' => $fakultas->id,
        'nama' => 'Alumni Wirausaha',
        'status' => 'Wirausaha',
    ]);

    $response = $this->actingAs($user)
        ->get('/tracer-study?status=Bekerja');

    $response->assertStatus(200);
    $response->assertSee('Alumni Bekerja');
    $response->assertDontSee('Alumni Wirausaha');
});

test('authenticated user can export tracer study to csv', function () {
    $user = User::factory()->create();
    $fakultas = Fakultas::factory()->create();

    Alumni::factory()->create([
        'fakultas_id' => $fakultas->id,
        'nama' => 'Export Test Alumni',
        'status' => 'Bekerja',
        'email' => 'export@example.com',
    ]);

    $response = $this->actingAs($user)
        ->get('/tracer-study/export');

    $response->assertStatus(200);

    $this->assertStringContainsString(
        'data-tracer-study-',
        $response->headers->get('content-disposition')
    );
});