<?php

namespace App\Http\Controllers\Api;

use App\Events\NewTelemetryReceived;
use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\TelemetryReading;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TelemetryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'device_id' => 'required|string', // This is the hardware ID string, not the database ID
            'readings' => 'required|array',
            'readings.*.type' => 'required|string',
            'readings.*.value' => 'required|numeric',
            'readings.*.unit' => 'nullable|string',
        ]);

        // Find the device by its hardware ID string
        $device = Device::where('device_id', $request->device_id)->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        $savedReadings = [];

        foreach ($request->readings as $readingData) {
            $reading = TelemetryReading::create([
                'device_id' => $device->id,
                'type' => $readingData['type'],
                'value' => $readingData['value'],
                'unit' => $readingData['unit'] ?? null,
                'recorded_at' => now(), // Or use timestamp from device if provided
            ]);

            // Dispatch event for real-time updates
            // We dispatch for each reading to ensure granular updates, 
            // but for bulk we arguably could dispatch once. 
            // For now, per-reading is safer for the generic listener.
            $reading->load('device'); // Ensure relationship (and farm_id) is loaded for the event
            NewTelemetryReceived::dispatch($reading);

            $savedReadings[] = $reading;
        }

        return response()->json([
            'message' => 'Telemetry processed',
            'count' => count($savedReadings)
        ], 201);
    }
    public function handleGetRequest(Request $request)
    {
        $this->logDataToJson($request->all());

        return response()->json(['message' => 'Data logged successfully']);
    }

    private function logDataToJson($data)
    {
        $filePath = storage_path('app/telemetry_log.json');
        // Appending as new line JSON objects (NDJSON)
        file_put_contents($filePath, json_encode($data) . PHP_EOL, FILE_APPEND);
    }
}
