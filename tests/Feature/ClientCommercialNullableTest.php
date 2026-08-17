<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientCommercialNullableTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_be_created_with_a_commercial(): void
    {
        $commercial = $this->commercial('with@beaumiel.test');

        $client = Client::query()->create([
            'commercial_id' => $commercial->id,
            'name' => 'Client avec commercial',
            'phone' => '0600000001',
            'status' => 'actif',
        ]);

        $this->assertSame($commercial->id, $client->fresh()->commercial_id);
        $this->assertTrue($client->commercial->is($commercial));
    }

    public function test_client_can_be_created_without_a_commercial(): void
    {
        $client = Client::query()->create([
            'commercial_id' => null,
            'name' => 'Client vitrine',
            'phone' => '0600000002',
            'status' => 'actif',
        ]);

        $this->assertNull($client->fresh()->commercial_id);
        $this->assertNull($client->commercial);
    }

    public function test_client_with_commercial_remains_visible_to_that_commercial_only(): void
    {
        $commercialA = $this->commercial('a@beaumiel.test');
        $commercialB = $this->commercial('b@beaumiel.test');

        $clientA = Client::query()->create([
            'commercial_id' => $commercialA->id,
            'name' => 'Client A',
            'phone' => '0600000003',
            'status' => 'actif',
        ]);

        $visibleToA = Client::query()->forCommercial($commercialA->id)->pluck('id');
        $visibleToB = Client::query()->forCommercial($commercialB->id)->pluck('id');

        $this->assertTrue($visibleToA->contains($clientA->id));
        $this->assertFalse($visibleToB->contains($clientA->id));
    }

    public function test_client_without_commercial_is_not_auto_assigned_and_hidden_from_commercials(): void
    {
        $commercial = $this->commercial('c@beaumiel.test');

        $orphan = Client::query()->create([
            'commercial_id' => null,
            'name' => 'Client non attribué',
            'phone' => '0600000004',
            'status' => 'actif',
        ]);

        $this->assertNull($orphan->fresh()->commercial_id);
        $this->assertFalse(
            Client::query()->forCommercial($commercial->id)->whereKey($orphan->id)->exists()
        );
        $this->actingAs($commercial)
            ->get(route('commercial.clients.index'))
            ->assertOk()
            ->assertDontSee('Client non attribué');
    }

    public function test_admin_can_view_a_client_without_commercial(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $client = Client::query()->create([
            'commercial_id' => null,
            'name' => 'Client vitrine Admin',
            'phone' => '0600000005',
            'status' => 'actif',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.clients.show', $client))
            ->assertOk()
            ->assertSee('Client vitrine Admin')
            ->assertSee('Non attribué');
    }

    public function test_commercial_isolation_is_unchanged_with_nullable_commercial_id(): void
    {
        $commercialA = $this->commercial('iso-a@beaumiel.test');
        $commercialB = $this->commercial('iso-b@beaumiel.test');

        Client::query()->create([
            'commercial_id' => $commercialA->id,
            'name' => 'Seul A',
            'phone' => '0600000006',
            'status' => 'actif',
        ]);
        Client::query()->create([
            'commercial_id' => $commercialB->id,
            'name' => 'Seul B',
            'phone' => '0600000007',
            'status' => 'actif',
        ]);
        Client::query()->create([
            'commercial_id' => null,
            'name' => 'Orphelin',
            'phone' => '0600000008',
            'status' => 'actif',
        ]);

        $this->actingAs($commercialA)
            ->get(route('commercial.clients.index'))
            ->assertOk()
            ->assertSee('Seul A')
            ->assertDontSee('Seul B')
            ->assertDontSee('Orphelin');

        $this->actingAs($commercialB)
            ->get(route('commercial.clients.index'))
            ->assertOk()
            ->assertSee('Seul B')
            ->assertDontSee('Seul A')
            ->assertDontSee('Orphelin');
    }

    private function commercial(string $email): User
    {
        return User::factory()->create([
            'email' => $email,
            'role' => User::ROLE_COMMERCIAL,
            'status' => User::STATUS_ACTIVE,
        ]);
    }
}
