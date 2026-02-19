<?php

namespace Tests\Feature;

use App\Events\NewTelemetryReceived;
use App\Models\Crop;
use App\Models\Device;
use App\Models\Farm;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class TelemetryIngestionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_ingest_telemetry_data()
    {
        Event::fake();

        // Setup
        $user = User::factory()->create();
        $team = Team::factory()->create(['user_id' => $user->id]); // Create a team for the farm
        $farm = Farm::create([
            'name' => 'Test Farm',
            'team_id' => $team->id,
            'description' => 'Test Description',
        ]);
        
        $device = Device::create([
            'farm_id' => $farm->id,
            'name' => 'Test Device',
            'device_id' => 'DEVICE_001',
            'status' => 'active',
        ]);

        $payload = [
            'device_id' => 'DEVICE_001',
            'readings' => [
                [
                    'type' => 'temperature',
                    'value' => 25.5,
                    'unit' => 'C',
                ],
                [
                    'type' => 'humidity',
                    'value' => 60,
                    'unit' => '%',
                ]
            ],
        ];

        // Act
        // Note: In a real scenario, we might need a token. 
        // For this test, we assume the route might be open or we act as the user if Sanctum is used.
        // The current api implementation in api.php doesn't seem to have auth middleware on the 'v1' group yet,
        // or it inherits? The 'v1' group was added outside the 'auth:sanctum' middleware in my edit.
        // So it should be public for now (as per "headless" discussion in plan).
        $response = $this->postJson('/api/v1/telemetry', $payload);

        // Assert
        $response->assertStatus(201);
        
        $this->assertDatabaseHas('telemetry_readings', [
            'device_id' => $device->id,
            'type' => 'temperature',
            'value' => 25.50,
        ]);
        
        $this->assertDatabaseHas('telemetry_readings', [
            'device_id' => $device->id,
            'type' => 'humidity',
            'value' => 60.00,
        ]);

        Event::assertDispatched(NewTelemetryReceived::class, 2);
    }

    public function test_it_validates_telemetry_payload()
    {
        $response = $this->postJson('/api/v1/telemetry', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['device_id', 'readings']);
    }

    public function test_it_rejects_unknown_device()
    {
        $payload = [
            'device_id' => 'UNKNOWN_DEVICE',
            'readings' => [['type' => 'temp', 'value' => 1]],
        ];

        $response = $this->postJson('/api/v1/telemetry', $payload);

        $response->assertStatus(404);
    }
}
