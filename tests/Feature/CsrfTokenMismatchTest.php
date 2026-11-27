<?php

namespace Tests\Feature;

use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CsrfTokenMismatchTest extends TestCase
{
    public function test_token_mismatch_redirects_gracefully_for_web_request(): void
    {
        Route::post('/test-csrf-trigger', function () {
            throw new TokenMismatchException('CSRF token mismatch.');
        });

        $response = $this->from('/login')->post('/test-csrf-trigger');

        $response->assertRedirect('/login');
        $response->assertSessionHas('status', 'Halaman diperbarui karena sesi habis, silakan ulangi.');
        $response->assertSessionHas('error', 'Halaman diperbarui karena sesi habis, silakan ulangi.');
    }

    public function test_token_mismatch_returns_json_for_api_request(): void
    {
        Route::post('/test-csrf-trigger-api', function () {
            throw new TokenMismatchException('CSRF token mismatch.');
        });

        $response = $this->postJson('/test-csrf-trigger-api');

        $response->assertStatus(419);
        $response->assertJson([
            'message' => 'CSRF token mismatch. Sesi telah habis.',
        ]);
    }
}
