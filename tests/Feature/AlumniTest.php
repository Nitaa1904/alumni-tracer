<?php

use App\Models\Alumni;
use App\Models\Fakultas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest cannot access alumni data', function () {
    $response = $this->get('/alumni');

    $response->assertRedirect('/login');
});

test('authenticated user can view alumni data', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get('/alumni');

    $response->assertStatus(200);
    $response->assertSee('Data Alumni');
});

test('authenticated user can create alumni', function () {
    $user = User::factory()->create();
    $fakultas = Fakultas::factory()->create();

    $response = $this->actingAs($user)
        ->post('/alumni', [
            'nama' => 'Test Alumni',
            'angkatan' => '2021',
            'email' => 'testalumni@example.com',
            'pekerjaan' => 'Backend Developer',
            'fakultas_id' => $fakultas->id,
            'status' => 'Bekerja',
            'perusahaan' => 'PT Test Indonesia',
            'jabatan' => 'Backend Developer',
            'bidang_pekerjaan' => 'Software Development',
        ]);

    $response->assertRedirect('/alumni');

    $this->assertDatabaseHas('alumni', [
        'nama' => 'Test Alumni',
        'email' => 'testalumni@example.com',
        'status' => 'Bekerja',
    ]);
});

test('alumni validation rejects invalid year', function () {
    $user = User::factory()->create();
    $fakultas = Fakultas::factory()->create();

    $response = $this->actingAs($user)
        ->post('/alumni', [
            'nama' => 'Test Alumni',
            'angkatan' => 'abcd',
            'email' => 'testinvalid@example.com',
            'fakultas_id' => $fakultas->id,
            'status' => 'Bekerja',
        ]);

    $response->assertSessionHasErrors('angkatan');

    $this->assertDatabaseMissing('alumni', [
        'email' => 'testinvalid@example.com',
    ]);
});

test('authenticated user can update alumni', function () {
    $user = User::factory()->create();
    $fakultas = Fakultas::factory()->create();

    $alumni = Alumni::factory()->create([
        'fakultas_id' => $fakultas->id,
    ]);

    $response = $this->actingAs($user)
        ->put("/alumni/{$alumni->id}", [
            'nama' => 'Alumni Updated',
            'angkatan' => '2022',
            'email' => 'updated@example.com',
            'pekerjaan' => 'Software Engineer',
            'fakultas_id' => $fakultas->id,
            'status' => 'Bekerja',
            'perusahaan' => 'PT Updated Indonesia',
            'jabatan' => 'Backend Developer',
            'bidang_pekerjaan' => 'Software Development',
        ]);

    $response->assertRedirect('/alumni');

    $this->assertDatabaseHas('alumni', [
        'id' => $alumni->id,
        'nama' => 'Alumni Updated',
        'email' => 'updated@example.com',
        'status' => 'Bekerja',
    ]);
});

test('authenticated user can delete alumni', function () {
    $user = User::factory()->create();

    $alumni = Alumni::factory()->create();

    $response = $this->actingAs($user)
        ->delete("/alumni/{$alumni->id}");

    $response->assertRedirect();

    $this->assertDatabaseMissing('alumni', [
        'id' => $alumni->id,
    ]);
});