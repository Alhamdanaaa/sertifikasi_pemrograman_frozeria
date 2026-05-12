<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public static function index(Request $request)
    {
        $query = Item::with('category');

        // Search by name
        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->has('category_id') && !empty($request->category_id)) {
            $query->where('category_id', $request->category_id);
        }

        return view('dashboard_item',[
            'totalItems' => Item::count(),
            'totalCategories' => Item::distinct('category_id')->count('category_id'),
            'lowStockItems' => Item::where('stock', '<', 20)->count(),
            'outStockItems' => Item::where('stock', 0)->count(),
            'items' => $query->latest()->paginate(10)->appends($request->query()),
            'categories' => Category::all(),
            'selectedCategory' => $request->category_id,
            'search' => $request->search
        ]);
    }
    public static function cek()
    {
        return [
            'totalItems' => Item::count(),
            'totalCategories' => Item::distinct('category_id')->count('category_id'),
            'lowStockItems' => Item::where('stock', '<', 20)->count(),
            'outStockItems' => Item::where('stock', 0)->count(),
            'items' => Item::with('category')->latest()->paginate(10),
            'categories' => Category::all()
        ];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('form_item', [
            'items' => null,
            'categories' => Category::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'buy_price' => 'nullable|numeric|min:0',
            'sell_price' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('items', 'public');
        }

        Item::create($validatedData);

        return redirect('/')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = Item::with('category')->findOrFail($id);
        return view('detail_item', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Item::findOrFail($id);
        return view('form_item', [
            'item' => $item,
            'categories' => Category::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'buy_price' => 'nullable|numeric|min:0',
            'sell_price' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $item = Item::findOrFail($id);
        if ($request->hasFile('image')) {
            if ($item->image){
                Storage::delete('public/' . $item->image);
            }
            $path = $request->file('image')->store('items','public');
            $validatedData['image'] = $path;
        }
        $item->update($validatedData);

        return redirect('/')->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);
        $item->delete();
        return redirect('/')->with('success', 'Barang berhasil dihapus!');
    }
}
