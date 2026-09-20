<?php

use App\Models\User;

test('estudiante no puede acceder a tomar lista', function () {
    $user = User::factory()->create([
        'role' => 'estudiante',
    ]);

    $response = $this->actingAs($user)->get('/tomar-lista-asistencia');

    // Puede ser 403 o redirect según tu middleware role
    $response->assertStatus(403);
});

test('profesor si puede acceder a tomar lista', function () {
    $user = User::factory()->create([
        'role' => 'profesor',
    ]);

    $response = $this->actingAs($user)->get('/tomar-lista-asistencia');

    $response->assertStatus(200);
});
