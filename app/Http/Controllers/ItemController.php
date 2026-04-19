<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    private function getData() {
        if (!Storage::exists('items.json')) {
            Storage::put('items.json', json_encode([]));
        }

        return json_decode(Storage::get('items.json'), true);
    }

    private function saveData($data) {
        Storage::put('items.json', json_encode($data, JSON_PRETTY_PRINT));
    }

    public function index() {
        return response()->json($this->getData());
    }

    public function show($id) {
        $items = $this->getData();

        foreach ($items as $item) {
            if ($item['id'] == $id) {
                return response()->json($item);
            }
        }

        return response()->json([
            'message' => "Produk dengan ID $id tidak ditemukan"
        ], 404);
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category' => 'required'
        ]);

        $items = $this->getData();

        $newItem = [
            'id' => count($items) + 1,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'category' => $request->category
        ];

        $items[] = $newItem;
        $this->saveData($items);

        return response()->json($newItem, 201);
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category' => 'required'
        ]);

        $items = $this->getData();

        foreach ($items as &$item) {
            if ($item['id'] == $id) {
                $item['name'] = $request->name;
                $item['price'] = $request->price;
                $item['stock'] = $request->stock;
                $item['category'] = $request->category;

                $this->saveData($items);
                return response()->json($item);
            }
        }

        return response()->json(['message' => 'Produk tidak ditemukan'], 404);
    }

    public function patch(Request $request, $id) {
        $items = $this->getData();

        foreach ($items as &$item) {
            if ($item['id'] == $id) {

                if ($request->has('name')) {
                    $item['name'] = $request->name;
                }

                if ($request->has('price')) {
                    $item['price'] = $request->price;
                }

                if ($request->has('stock')) {
                    $item['stock'] = $request->stock;
                }

                if ($request->has('category')) {
                    $item['category'] = $request->category;
                }

                $this->saveData($items);
                return response()->json($item);
            }
        }

        return response()->json(['message' => 'Produk tidak ditemukan'], 404);
    }

    public function destroy($id) {
        $items = $this->getData();

        foreach ($items as $index => $item) {
            if ($item['id'] == $id) {
                array_splice($items, $index, 1);
                $this->saveData($items);

                return response()->json(['message' => 'Produk berhasil dihapus']);
            }
        }

        return response()->json(['message' => 'Produk tidak ditemukan'], 404);
    }
}