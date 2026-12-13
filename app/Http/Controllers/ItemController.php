<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        return response()->json(['data' => Item::all()], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
        ]);

        $item = Item::create($validated);

        return response()->json(['data' => $item], 201);
    }

    public function show(string $id)
    {
        $item = Item::findOrFail($id);

        return response()->json(['data' => $item], 200);
    }

    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
        ]);

        $item->update($validated);

        return response()->json(['data' => $item], 200);
    }

    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Item deleted'], 200);
    }
}
