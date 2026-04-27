<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Availability;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Appointment::query()->latest('id')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:users,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'service_title' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'day' => ['required', 'string', 'max:10'],
            'slot' => ['required', 'string', 'max:20'],
        ]);

        $requestUser = $request->user();

        if ($requestUser->role === 'Customer' && $requestUser->id !== (int) $validated['customer_id']) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $alreadyBooked = Appointment::query()
            ->whereDate('date', $validated['date'])
            ->where('slot', $validated['slot'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($alreadyBooked) {
            return response()->json(['message' => 'This slot is already booked.'], 422);
        }

        $assignedAvailability = Availability::query()
            ->where('day', $validated['day'])
            ->where('slot', $validated['slot'])
            ->first();

        $appointment = Appointment::query()->create([
            ...$validated,
            'status' => 'pending',
            'assigned_staff_id' => $assignedAvailability?->staff_id,
        ]);

        return response()->json($appointment, 201);
    }

    public function update(Request $request, Appointment $appointment): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['sometimes', 'required', 'in:pending,approved,completed,cancelled'],
            'day' => ['sometimes', 'required', 'string', 'max:10'],
            'slot' => ['sometimes', 'required', 'string', 'max:20'],
            'date' => ['sometimes', 'required', 'date'],
        ]);

        $requestUser = $request->user();

        if ($requestUser->role === 'Customer' && $requestUser->id !== $appointment->customer_id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if (isset($validated['date']) || isset($validated['slot'])) {
            $targetDate = $validated['date'] ?? $appointment->date?->format('Y-m-d');
            $targetSlot = $validated['slot'] ?? $appointment->slot;

            $alreadyBooked = Appointment::query()
                ->whereKeyNot($appointment->id)
                ->whereDate('date', $targetDate)
                ->where('slot', $targetSlot)
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($alreadyBooked) {
                return response()->json(['message' => 'This slot is already booked.'], 422);
            }
        }

        $appointment->update($validated);

        return response()->json($appointment->fresh());
    }

    public function destroy(Request $request, Appointment $appointment): JsonResponse
    {
        $requestUser = $request->user();

        if ($requestUser->role === 'Customer' && $requestUser->id !== $appointment->customer_id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $appointment->update(['status' => 'cancelled']);

        return response()->json(['message' => 'Appointment cancelled.']);
    }
}
