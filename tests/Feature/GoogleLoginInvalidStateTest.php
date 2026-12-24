<?php

namespace Tests\Feature;

use Tests\TestCase;

class GoogleLoginInvalidStateTest extends TestCase
{
    public function test_callback_without_matching_session_state_returns_to_login(): void
    {
        config([
            'app.url' => 'http://localhost',
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);

        $response = $this->get('/auth/google/callback?code=fake-code&state=wrong-state');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', __('auth.oauth_session_expired'));
    }
}
