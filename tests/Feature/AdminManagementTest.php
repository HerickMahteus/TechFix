<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Equipment;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_create_update_and_delete_clients(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get(route('clients.index'))->assertOk()->assertSee('Clientes');
        $this->get(route('clients.create'))->assertOk();

        $this->post(route('clients.store'), [
            'name' => 'Cliente A',
            'email' => 'cliente@example.test',
            'phone' => '11999990000',
            'address' => 'Rua A, 10',
        ])->assertRedirect(route('clients.index'));

        $client = Client::where('email', 'cliente@example.test')->firstOrFail();
        $this->get(route('clients.edit', $client))->assertOk();

        $this->put(route('clients.update', $client), [
            'name' => 'Cliente Atualizado',
            'email' => 'novo@example.test',
            'phone' => '11999991111',
            'address' => 'Rua B, 20',
        ])->assertRedirect(route('clients.index'));

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'name' => 'Cliente Atualizado',
            'email' => 'novo@example.test',
        ]);

        $this->delete(route('clients.destroy', $client))
            ->assertRedirect(route('clients.index'));

        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }

    public function test_client_validation_and_technician_access_are_restricted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('clients.create'))
            ->post(route('clients.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'phone' => '',
            ])
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        $technician = User::factory()->create(['role' => 'technician']);

        $this->actingAs($technician)
            ->get(route('clients.index'))
            ->assertForbidden();

        $this->actingAs($technician)
            ->get(route('equipments.index'))
            ->assertForbidden();

        $this->actingAs($technician)
            ->get(route('clients.create'))
            ->assertForbidden();
    }

    public function test_administrator_can_manage_equipment_and_client_relationship_is_validated(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = $this->createClient('Cliente Equipamentos');
        $otherClient = $this->createClient('Outro Cliente');
        $this->actingAs($admin);

        $this->get(route('equipments.index'))->assertOk()->assertSee('Equipamentos');
        $this->get(route('equipments.create'))->assertOk();

        $this->post(route('equipments.store'), [
            'client_id' => 99999,
            'category' => 'Notebook',
            'brand' => 'Marca',
            'model' => 'Modelo',
        ])->assertSessionHasErrors('client_id');

        $this->post(route('equipments.store'), [
            'client_id' => $client->id,
            'category' => 'Notebook',
            'brand' => 'Marca',
            'model' => 'Modelo 1',
            'serial_number' => 'SN-1',
        ])->assertRedirect(route('equipments.index'));

        $equipment = Equipment::where('serial_number', 'SN-1')->firstOrFail();
        $this->get(route('equipments.edit', $equipment))->assertOk();

        $this->put(route('equipments.update', $equipment), [
            'client_id' => $otherClient->id,
            'category' => 'Desktop',
            'brand' => 'Outra Marca',
            'model' => 'Modelo 2',
            'serial_number' => null,
        ])->assertRedirect(route('equipments.index'));

        $this->assertDatabaseHas('equipments', [
            'id' => $equipment->id,
            'client_id' => $otherClient->id,
            'category' => 'Desktop',
            'serial_number' => null,
        ]);

        $this->delete(route('equipments.destroy', $equipment))
            ->assertRedirect(route('equipments.index'));

        $this->assertDatabaseMissing('equipments', ['id' => $equipment->id]);
    }

    public function test_admin_creates_orders_with_unique_codes_and_matching_equipment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $technician = User::factory()->create(['role' => 'technician']);
        $client = $this->createClient('Cliente OS');
        $otherClient = $this->createClient('Outro Cliente OS');
        $equipment = $this->createEquipment($client);
        $otherEquipment = $this->createEquipment($otherClient);
        $this->actingAs($admin);

        $this->get(route('service-orders.create'))
            ->assertOk()
            ->assertSee($client->name)
            ->assertSee($equipment->model);

        $this->post(route('service-orders.store'), [
            'client_id' => $client->id,
            'equipment_id' => $otherEquipment->id,
            'issue_description' => 'Equipamento não liga',
        ])->assertSessionHasErrors('equipment_id');

        $payload = [
            'client_id' => $client->id,
            'equipment_id' => $equipment->id,
            'issue_description' => 'Equipamento não liga',
            'technician_id' => $technician->id,
        ];

        $this->post(route('service-orders.store'), $payload)
            ->assertRedirect(route('service-orders.index'));
        $this->post(route('service-orders.store'), $payload)
            ->assertRedirect(route('service-orders.index'));

        $orders = ServiceOrder::query()->orderBy('id')->get();
        $this->assertCount(2, $orders);
        $this->assertNotSame($orders[0]->code, $orders[1]->code);
        $this->assertMatchesRegularExpression('/^OS-[0-9A-F-]{36}$/', $orders[0]->code);
        $this->assertSame('open', $orders[0]->status);
        $this->assertNotNull($orders[0]->created_at);
        $this->assertTrue($orders[0]->client->is($client));
        $this->assertTrue($orders[0]->equipment->is($equipment));
        $this->assertTrue($orders[0]->technician->is($technician));
    }

    public function test_only_administrators_can_create_and_assign_orders_to_technicians(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $technician = User::factory()->create(['role' => 'technician']);
        $anotherTechnician = User::factory()->create(['role' => 'technician']);
        $client = $this->createClient('Cliente da atribuição');
        $equipment = $this->createEquipment($client);
        $order = ServiceOrder::create([
            'code' => 'OS-ASSIGN-1',
            'client_id' => $client->id,
            'equipment_id' => $equipment->id,
            'issue_description' => 'Defeito informado',
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->patch(route('service-orders.assign', $order), [
                'technician_id' => $admin->id,
            ])
            ->assertSessionHasErrors('technician_id');

        $this->actingAs($admin)
            ->patch(route('service-orders.assign', $order), [
                'technician_id' => $technician->id,
            ])
            ->assertRedirect(route('service-orders.index'));

        $this->actingAs($admin)
            ->patch(route('service-orders.assign', $order), [
                'technician_id' => $anotherTechnician->id,
            ])
            ->assertRedirect(route('service-orders.index'));

        $this->assertDatabaseHas('service_orders', [
            'id' => $order->id,
            'technician_id' => $anotherTechnician->id,
        ]);

        $this->actingAs($technician)
            ->get(route('service-orders.create'))
            ->assertForbidden();

        $this->actingAs($technician)
            ->post(route('service-orders.store'), [])
            ->assertForbidden();

        $this->actingAs($technician)
            ->patch(route('service-orders.assign', $order), [
                'technician_id' => $technician->id,
            ])
            ->assertForbidden();
    }

    public function test_client_and_equipment_with_orders_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = $this->createClient('Cliente protegido');
        $equipment = $this->createEquipment($client);
        $order = ServiceOrder::create([
            'code' => 'OS-RESTRICT-1',
            'client_id' => $client->id,
            'equipment_id' => $equipment->id,
            'issue_description' => 'Defeito informado',
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->delete(route('equipments.destroy', $equipment))
            ->assertSessionHasErrors('equipment');

        $this->actingAs($admin)
            ->delete(route('clients.destroy', $client))
            ->assertSessionHasErrors('client');

        $this->assertDatabaseHas('service_orders', ['id' => $order->id]);
    }

    private function createClient(string $name): Client
    {
        return Client::create([
            'name' => $name,
            'phone' => '11999990000',
        ]);
    }

    private function createEquipment(Client $client): Equipment
    {
        return Equipment::create([
            'client_id' => $client->id,
            'category' => 'Notebook',
            'brand' => 'Marca',
            'model' => 'Modelo '.uniqid(),
        ]);
    }
}
