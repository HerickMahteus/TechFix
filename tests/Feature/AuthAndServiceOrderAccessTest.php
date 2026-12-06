<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Equipment;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndServiceOrderAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_log_in_and_log_out_and_internal_routes_require_authentication(): void
    {
        $user = User::factory()->create([
            'email' => 'tech@example.test',
            'password' => 'secret-password',
        ]);

        $this->get('/login')->assertOk()->assertSee('Entrar');
        $this->get('/service-orders')->assertRedirect('/login');
        $this->get('/register')->assertNotFound();

        $this->from('/login')
            ->post('/login', [
                'email' => 'tech@example.test',
                'password' => 'incorrect',
            ])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'tech@example.test',
            'password' => 'secret-password',
        ])->assertRedirect('/service-orders');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_technicians_only_see_and_update_their_assigned_orders(): void
    {
        $technician = User::factory()->create(['role' => 'technician']);
        $otherTechnician = User::factory()->create(['role' => 'technician']);
        $assignedOrder = $this->createOrder($technician, 'OS-OWN');
        $otherOrder = $this->createOrder($otherTechnician, 'OS-OTHER');

        $this->actingAs($technician)
            ->get('/service-orders')
            ->assertOk()
            ->assertSee('OS-OWN')
            ->assertDontSee('OS-OTHER');

        $this->actingAs($technician)
            ->patch(route('service-orders.update', $assignedOrder), [
                'diagnosis' => 'Placa danificada',
                'solution' => 'Substituição da placa',
                'status' => 'completed',
                'technician_id' => $otherTechnician->id,
                'client_id' => $assignedOrder->client_id,
            ])
            ->assertRedirect(route('service-orders.index'));

        $this->assertDatabaseHas('service_orders', [
            'id' => $assignedOrder->id,
            'diagnosis' => 'Placa danificada',
            'solution' => 'Substituição da placa',
            'status' => 'completed',
            'technician_id' => $technician->id,
            'client_id' => $assignedOrder->client_id,
        ]);

        $this->actingAs($technician)
            ->patch(route('service-orders.update', $assignedOrder), [
                'diagnosis' => 'Este valor não deve ser salvo',
                'status' => 'invalid',
            ])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('service_orders', [
            'id' => $assignedOrder->id,
            'diagnosis' => 'Placa danificada',
            'status' => 'completed',
        ]);

        $this->actingAs($technician)
            ->patch(route('service-orders.update', $otherOrder), [
                'diagnosis' => 'Acesso indevido',
                'status' => 'completed',
            ])
            ->assertForbidden();
    }

    public function test_administrators_can_view_and_update_orders_for_any_technician(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $technician = User::factory()->create(['role' => 'technician']);
        $order = $this->createOrder($technician, 'OS-ADMIN');

        $this->actingAs($admin)
            ->get('/service-orders')
            ->assertOk()
            ->assertSee('OS-ADMIN');

        $this->actingAs($admin)
            ->patch(route('service-orders.update', $order), [
                'diagnosis' => 'Verificado pelo administrador',
                'solution' => null,
                'status' => 'in_progress',
            ])
            ->assertRedirect(route('service-orders.index'));

        $this->assertDatabaseHas('service_orders', [
            'id' => $order->id,
            'diagnosis' => 'Verificado pelo administrador',
            'status' => 'in_progress',
        ]);
    }

    public function test_dashboard_and_order_details_follow_service_order_visibility(): void
    {
        $technician = User::factory()->create(['role' => 'technician']);
        $otherTechnician = User::factory()->create(['role' => 'technician']);
        $ownOrder = $this->createOrder($technician, 'OS-DASH-OWN');
        $otherOrder = $this->createOrder($otherTechnician, 'OS-DASH-OTHER');

        $this->actingAs($technician)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('OS-DASH-OWN')
            ->assertDontSee('OS-DASH-OTHER');

        $this->actingAs($technician)
            ->get(route('service-orders.show', $ownOrder))
            ->assertOk()
            ->assertSee('OS-DASH-OWN');

        $this->actingAs($technician)
            ->get(route('service-orders.show', $otherOrder))
            ->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('OS-DASH-OWN')
            ->assertSee('OS-DASH-OTHER');

        $this->actingAs($admin)
            ->get(route('service-orders.show', $otherOrder))
            ->assertOk()
            ->assertSee('OS-DASH-OTHER');
    }

    private function createOrder(User $technician, string $code): ServiceOrder
    {
        $client = Client::create([
            'name' => 'Cliente de teste',
            'phone' => '11999990000',
        ]);
        $equipment = Equipment::create([
            'client_id' => $client->id,
            'category' => 'Notebook',
            'brand' => 'Tech',
            'model' => 'Model 1',
        ]);

        return ServiceOrder::create([
            'code' => $code,
            'client_id' => $client->id,
            'equipment_id' => $equipment->id,
            'technician_id' => $technician->id,
            'issue_description' => 'Não liga',
            'status' => 'open',
        ]);
    }
}
