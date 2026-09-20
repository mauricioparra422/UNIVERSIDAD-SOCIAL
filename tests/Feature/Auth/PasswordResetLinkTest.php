<?php

use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Auth\Notifications\ResetPassword;

test('password reset link screen can be rendered', function () {
    $response = $this->get('/forgot-password');
    $response->assertStatus(200);
});

test('password reset link can be requested', function () {
    Notification::fake();

    $user = User::factory()->create([
        'role' => 'estudiante',
    ]);

    $response = $this->post('/forgot-password', [
        'email' => $user->email,
    ]);

    $response->assertStatus(302);

    Notification::assertSentTo($user, ResetPassword::class);
});
