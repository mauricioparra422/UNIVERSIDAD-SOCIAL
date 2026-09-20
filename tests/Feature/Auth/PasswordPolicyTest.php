<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

test('password cannot be reset with invalid policy', function () {
    $user = User::factory()->create([
        'password' => Hash::make('Password1!'),
        'role' => 'estudiante',
    ]);

    $token = Password::createToken($user);

    // ❌ contraseña débil (no cumple tu política)
    $response = $this->post('/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => '12345678',
        'password_confirmation' => '12345678',
    ]);

    // Debe devolver errores de validación
    $response->assertSessionHasErrors('password');
});
