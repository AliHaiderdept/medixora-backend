<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Availability;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Availability::query()->latest('id')->get()
        );
    }

    public function staff(): JsonResponse
    {
        return response()->json(
            User::query()
                ->where('role', 'Staff/Provider')
                ->select(['id', 'name', 'email', 'role'])
                ->orderBy('name')
                ->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'staff_id' => ['required', 'integer', 'exists:users,id'],
            'day' => ['required', 'string', 'max:10'],
            'slot' => ['required', 'string', 'max:20'],
        ]);

        $requestUser = $request->user();

        if ($requestUser->role === 'Staff/Provider' && $requestUser->id !== (int) $validated['staff_id']) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $exists = Availability::query()
            ->where('staff_id', $validated['staff_id'])
            ->where('day', $validated['day'])
            ->where('slot', $validated['slot'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Availability already exists.'], 422);
        }

        $availability = Availability::query()->create($validated);

        return response()->json($availability, 201);
    }

    public function destroy(Request $request, Availability $availability): JsonResponse
    {
        $requestUser = $request->user();

        if ($requestUser->role === 'Staff/Provider' && $requestUser->id !== $availability->staff_id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $availability->delete();

        return response()->json(['message' => 'Availability removed.']);
    }
}
