<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_the_form_and_guest_header(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('Iniciar sesión')
            ->assertSee('Crear cuenta')
            ->assertDontSee('Hola,')
            ->assertDontSee('Cerrar sesión');
    }

    public function test_fields_are_required(): void
    {
        $this->post('/login')->assertSessionHasErrors(['email', 'password']);
    }

    public function test_wrong_password_and_unknown_email_are_rejected(): void
    {
        $user = User::factory()->create();

        foreach ([$user->email, 'nadie@example.com'] as $email) {
            $this->from('/login')
                ->post('/login', ['email' => $email, 'password' => Str::random(20)])
                ->assertRedirect('/login')
                ->assertSessionHasErrors(['email' => 'Correo o contraseña incorrectos.'])
                ->assertSessionMissing('token')
                ->assertSessionMissing('name');
        }
    }

    public function test_login_stores_token_and_name_and_changes_header(): void
    {
        $password = Str::random(20);
        $user = User::factory()->create(['name' => 'Ada', 'password' => $password]);

        $this->get('/login');
        $oldId = session()->getId();

        $this->post('/login', ['email' => $user->email, 'password' => $password])
            ->assertRedirect('/')
            ->assertSessionHas('name', 'Ada')
            ->assertSessionHas('token');

        $this->assertSame(60, strlen(session('token')));
        $this->assertNotSame($oldId, session()->getId());

        $this->get('/')
            ->assertSee('Hola, Ada')
            ->assertSee('Cerrar sesión')
            ->assertDontSee('Iniciar sesión')
            ->assertDontSee('Crear cuenta');
    }

    public function test_logout_invalidates_the_session(): void
    {
        $this->withSession(['token' => 'abc', 'name' => 'Ada'])->get('/');
        $oldId = session()->getId();
        $oldCsrf = session()->token();

        $this->post('/logout')
            ->assertRedirect('/login')
            ->assertSessionMissing('token')
            ->assertSessionMissing('name');

        $this->assertNotSame($oldId, session()->getId());
        $this->assertNotSame($oldCsrf, session()->token());

        $this->get('/')
            ->assertSee('Iniciar sesión')
            ->assertSee('Crear cuenta')
            ->assertDontSee('Hola,')
            ->assertDontSee('Cerrar sesión');
    }

    public function test_routes_are_protected(): void
    {
        $this->post('/logout')->assertRedirect('/login');

        $this->withSession(['token' => 'abc', 'name' => 'Ada']);
        $this->get('/login')->assertRedirect('/');
        $this->get('/registro')->assertRedirect('/');
    }

    public function test_registration_creates_a_user_with_hashed_password(): void
    {
        $password = Str::random(20);

        $this->post('/registro', [
            'name' => 'Ada',
            'email' => 'ada@example.com',
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertRedirect('/login')->assertSessionMissing('token');

        $this->assertTrue(Hash::check($password, User::firstWhere('email', 'ada@example.com')->password));
    }
}
