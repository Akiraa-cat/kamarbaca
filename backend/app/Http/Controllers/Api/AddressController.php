<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AddressResource;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /**
     * Get all addresses for the authenticated user
     * GET /api/addresses
     */
    public function index(Request $request)
    {
        $addresses = $request->user()->addresses()->get();
        return response()->json([
            'data' => AddressResource::collection($addresses),
        ]);
    }

    /**
     * Create a new address
     * POST /api/addresses
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'street_address' => 'required|string',
            'is_primary' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        // If is_primary is true, unset other primary addresses
        if ($validated['is_primary'] ?? false) {
            $request->user()->addresses()->update(['is_primary' => false]);
        }

        $address = $request->user()->addresses()->create($validated);

        return response()->json([
            'message' => 'Alamat berhasil ditambahkan.',
            'data' => new AddressResource($address),
        ], 201);
    }

    /**
     * Get a specific address
     * GET /api/addresses/{id}
     */
    public function show(Request $request, Address $address)
    {
        if ($address->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'data' => new AddressResource($address),
        ]);
    }

    /**
     * Update an address
     * PUT /api/addresses/{id}
     */
    public function update(Request $request, Address $address)
    {
        if ($address->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'recipient_name' => 'string|max:255',
            'phone_number' => 'string|max:20',
            'province' => 'string|max:100',
            'city' => 'string|max:100',
            'district' => 'string|max:100',
            'postal_code' => 'string|max:10',
            'street_address' => 'string',
            'is_primary' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        // If is_primary is true, unset other primary addresses
        if ($validated['is_primary'] ?? false) {
            $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_primary' => false]);
        }

        $address->update($validated);

        return response()->json([
            'message' => 'Alamat berhasil diperbarui.',
            'data' => new AddressResource($address),
        ]);
    }

    /**
     * Delete an address
     * DELETE /api/addresses/{id}
     */
    public function destroy(Request $request, Address $address)
    {
        if ($address->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $address->delete();

        return response()->json([
            'message' => 'Alamat berhasil dihapus.',
        ]);
    }
}
