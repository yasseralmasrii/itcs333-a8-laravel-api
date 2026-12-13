<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller
{
    public function index()
    {
        return new JsonResponse(['data' => Item::all()], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
        ]);

        if ($validator->fails()) {
            return new JsonResponse(['errors' => $validator->errors()], 422);
        }

        $item = Item::create($validator->validated());

        return new JsonResponse(['data' => $item], 201);
    }

    public function show(string $id)
    {
        $item = Item::find($id);

        if (!$item) {
            return new JsonResponse(['message' => 'Item not found'], 404);
        }

        return new JsonResponse(['data' => $item], 200);
    }

    public function update(Request $request, string $id)
    {
        $item = Item::find($id);

        if (!$item) {
            return new JsonResponse(['message' => 'Item not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
        ]);

        if ($validator->fails()) {
            return new JsonResponse(['errors' => $validator->errors()], 422);
        }

        $item->update($validator->validated());

        return new JsonResponse(['data' => $item], 200);
    }

    public function destroy(string $id)
    {
        $item = Item::find($id);

        if (!$item) {
            return new JsonResponse(['message' => 'Item not found'], 404);
        }

        $item->delete();

        return new JsonResponse(['message' => 'Item deleted'], 200);
    }
}
