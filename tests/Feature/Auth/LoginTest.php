<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('login screen can be rendered', function () {
    $response = $this->get('/login');
    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create([
        'password' => Hash::make('Password1!'),
        'role' => 'estudiante',
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'Password1!',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect('/dashboard');
});
