<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');
    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Password1!',
        'password_confirmation' => 'Password1!',
        'role' => 'estudiante',
    ]);

    $this->assertGuest();

    $response->assertRedirect(route('login', absolute: false));

    $response->assertSessionHas('status');
});
