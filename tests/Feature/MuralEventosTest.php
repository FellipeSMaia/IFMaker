<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MuralEventosTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_mural_page_is_accessible(): void
    {
        $response = $this->get('/mural');

        $response->assertOk()
            ->assertSee('Mural de Conquistas');
    }

    public function test_mural_livewire_component_renders(): void
    {
        Livewire::test('mural.index')
            ->assertOk()
            ->assertSee('Próximos eventos');
    }

    public function test_guest_cannot_access_eventos_manage(): void
    {
        $response = $this->get('/eventos/gerenciar');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_eventos_manage(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/eventos/gerenciar');

        $response->assertOk()
            ->assertSee('Laboratório em Ação');
    }

    public function test_eventos_manage_livewire_component_renders(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        Livewire::actingAs($user)
            ->test('eventos.manage')
            ->assertOk()
            ->assertSee('Laboratório em Ação');
    }
}
