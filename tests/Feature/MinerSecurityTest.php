<?php
namespace Tests\Feature;

use App\Models\Miner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MinerSecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a miner owned by the given user.
     */
    private function createMinerFor(User $user, array $overrides = []): Miner
    {
        return $user->miners()->create(array_merge([
            'name'        => 'Rig 01',
            'ip_address'  => '192.168.1.10',
            'pool_url'    => 'stratum+tcp://old.example.com:3333',
            'worker_name' => 'worker01',
            'status'      => true,
        ], $overrides));
    }

    public function test_user_cannot_update_another_users_miner(): void
    {
        $owner    = User::factory()->create();
        $attacker = User::factory()->create();

        $miner = $this->createMinerFor($owner);

        $response = $this->actingAs($attacker)
            ->put(route('miners.update', $miner), [
                'name'        => 'Hijacked',
                'ip_address'  => '10.0.0.1',
                'pool_url'    => 'stratum+ssl://new.example.com:443',
                'worker_name' => 'attacker',
                'status'      => 1,
            ]);

        // Controller scopes lookups to the user's miners, so others get 404.
        $response->assertNotFound();

        $this->assertDatabaseHas('miners', [
            'id'         => $miner->id,
            'name'       => 'Rig 01',
            'pool_url'   => 'stratum+tcp://old.example.com:3333',
            'created_by' => $owner->id,
        ]);
    }

    public function test_user_cannot_delete_another_users_miner(): void
    {
        $owner    = User::factory()->create();
        $attacker = User::factory()->create();

        $miner = $this->createMinerFor($owner);

        $this->actingAs($attacker)
            ->delete(route('miners.destroy', $miner))
            ->assertNotFound();

        $this->assertDatabaseHas('miners', ['id' => $miner->id]);
    }

    public function test_user_cannot_view_another_users_miner(): void
    {
        $owner    = User::factory()->create();
        $attacker = User::factory()->create();

        $miner = $this->createMinerFor($owner);

        $this->actingAs($attacker)
            ->get(route('miners.show', $miner))
            ->assertNotFound();

        $this->actingAs($attacker)
            ->get(route('miners.edit', $miner))
            ->assertNotFound();
    }

    public function test_owner_can_update_own_miner(): void
    {
        $owner = User::factory()->create();

        $miner = $this->createMinerFor($owner);

        $this->actingAs($owner)
            ->put(route('miners.update', $miner), [
                'name'        => 'Rig 01',
                'ip_address'  => '192.168.1.10',
                'pool_url'    => 'stratum+ssl://new.example.com:443',
                'worker_name' => 'worker01',
                'status'      => 1,
            ])
            ->assertRedirect(route('miners.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('miners', [
            'id'       => $miner->id,
            'pool_url' => 'stratum+ssl://new.example.com:443',
        ]);
    }

    public function test_miner_store_is_rate_limited(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->actingAs($user)
                ->post(route('miners.store'), $this->minerPayload())
                ->assertRedirect(route('miners.index'));
        }

        $this->actingAs($user)
            ->post(route('miners.store'), $this->minerPayload())
            ->assertTooManyRequests();

        $this->assertDatabaseCount('miners', 5);
    }

    public function test_miner_update_is_rate_limited(): void
    {
        $owner = User::factory()->create();
        $miner = $this->createMinerFor($owner);

        for ($i = 0; $i < 5; $i++) {
            $this->actingAs($owner)
                ->put(route('miners.update', $miner), $this->minerPayload())
                ->assertRedirect(route('miners.index'));
        }

        $this->actingAs($owner)
            ->put(route('miners.update', $miner), $this->minerPayload(['pool_url' => 'stratum+ssl://late.example.com:443']))
            ->assertTooManyRequests();

        $this->assertDatabaseMissing('miners', ['pool_url' => 'stratum+ssl://late.example.com:443']);
    }

    public function test_rate_limit_is_per_user(): void
    {
        $first  = User::factory()->create();
        $second = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->actingAs($first)->post(route('miners.store'), $this->minerPayload());
        }

        $this->actingAs($first)
            ->post(route('miners.store'), $this->minerPayload())
            ->assertTooManyRequests();

        $this->actingAs($second)
            ->post(route('miners.store'), $this->minerPayload())
            ->assertRedirect(route('miners.index'));
    }

    /**
     * Valid miner form payload.
     */
    private function minerPayload(array $overrides = []): array
    {
        return array_merge([
            'name'        => 'Rig 02',
            'ip_address'  => '192.168.1.20',
            'pool_url'    => 'stratum+tcp://pool.example.com:3333',
            'worker_name' => 'worker02',
            'status'      => 1,
        ], $overrides);
    }

    public function test_php_file_disguised_as_jpg_is_rejected(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();

        $fakeFile = UploadedFile::fake()->createWithContent(
            'malicious.jpg',
            '<?php echo "This is not an image"; ?>'
        );

        $response = $this->actingAs($user)
            ->from(route('profile.show'))
            ->post(route('profile.photo.update'), [
                'profile_photo' => $fakeFile,
            ]);

        $response->assertRedirect(route('profile.show'));
        $response->assertSessionHasErrors('profile_photo');

        // Nothing stored and the user's photo path is unchanged.
        $this->assertEmpty(Storage::disk('local')->allFiles());
        $this->assertNull($user->fresh()->profile_photo_path);
    }
}
