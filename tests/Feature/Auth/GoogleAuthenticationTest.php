<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\NetworkException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Request;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\TestCase;

class GoogleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_redirect_uses_the_configured_callback_url(): void
    {
        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.redirect' => 'http://127.0.0.1:8000/auth/callback',
        ]);

        $response = $this->get(route('auth.google'));

        $response->assertRedirect();

        parse_str(parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);

        $this->assertSame(
            'http://127.0.0.1:8000/auth/callback',
            $query['redirect_uri'] ?? null,
        );
    }

    public function test_verified_google_user_can_sign_in(): void
    {
        $googleUser = GoogleUser::fake([
            'id' => 'google-user-123',
            'email' => 'google-user@example.com',
            'email_verified' => true,
        ]);
        $provider = \Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'google-user@example.com',
            'google_id' => 'google-user-123',
            'role' => 'client',
        ]);
    }

    public function test_google_user_without_a_verified_email_cannot_sign_in(): void
    {
        $googleUser = GoogleUser::fake([
            'id' => 'unverified-google-user',
            'email' => 'unverified@example.com',
            'email_verified' => false,
        ]);
        $provider = \Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', [
            'email' => 'unverified@example.com',
        ]);
    }

    public function test_google_connection_failure_returns_a_clear_login_message(): void
    {
        $provider = \Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('user')
            ->once()
            ->andThrow(new ConnectException(
                'SSL connection failed.',
                new Request('POST', 'https://www.googleapis.com/oauth2/v4/token'),
            ));

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas(
                'status',
                'Google est momentanément inaccessible depuis ce serveur. Vérifiez la connexion Internet, le pare-feu et les certificats SSL de PHP, puis réessayez.',
            );

        $this->assertGuest();
    }

    public function test_google_request_exception_returns_a_clear_login_message(): void
    {
        $provider = \Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('user')
            ->once()
            ->andThrow(new RequestException(
                'SSL read failed.',
                new Request('POST', 'https://accounts.google.com/o/oauth2/token'),
            ));

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas(
                'status',
                'Google est momentanément inaccessible depuis ce serveur. Vérifiez la connexion Internet, le pare-feu et les certificats SSL de PHP, puis réessayez.',
            );

        $this->assertGuest();
    }

    public function test_google_network_exception_returns_a_clear_login_message(): void
    {
        $provider = \Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('user')
            ->once()
            ->andThrow(new NetworkException(
                'SSL read failed.',
                new Request('POST', 'https://accounts.google.com/o/oauth2/token'),
            ));

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas(
                'status',
                'Google est momentanément inaccessible depuis ce serveur. Vérifiez la connexion Internet, le pare-feu et les certificats SSL de PHP, puis réessayez.',
            );

        $this->assertGuest();
    }

    public function test_google_invalid_state_returns_a_clear_login_message(): void
    {
        $provider = \Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('user')
            ->once()
            ->andThrow(new InvalidStateException('Invalid state.'));

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas(
                'status',
                'La connexion Google a expiré. Merci de relancer l’authentification et de réessayer.',
            );

        $this->assertGuest();
    }
}
