<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Season;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {

        $products = Product::paginate((6));

        return view('products.index', compact('products'));
    }

    public function search(Request $request)
    {
        if ($request->anyFilled(['search', 'sort'])) {
            $query = Product::query();

            if ($request->filled('search')) {
                $query->where('name', 'like', "%{$request->search}%");
            }

            if ($request->filled('sort')) {
                if ($request->sort === 'asc') {
                    $query->orderBy('price', 'asc');
                } elseif ($request->sort == 'desc') {
                    $query->orderBy('price', 'desc');
                }
            }

            $products = $query->paginate(6);

            return view('products.search', compact('products'));
        } else {
            return redirect()->route('products.index');
        }
    }

    public function create()
    {
        $seasons = Season::all();

        return view('products.create', compact('seasons'));
    }

    public function store(ProductRequest $request)
    {
        $valideted = $request->validated();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');

            $valideted['image'] = $path;
        }

        $product = Product::create($valideted);

        if ($request->has('season_ids')) {
            $product->seasons()->attach($request->season_ids);
        }

        return redirect()->route('products.index');
    }

    public function show(Product $product)
    {
        $seasons = Season::all();

        return view('products.edit', compact('product', 'seasons'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $valideted = $request->validated();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');

            $valideted['image'] = $path;
        }

        $product->update($valideted);

        if ($request->has('season_ids')) {
            $product->seasons()->sync($request->season_ids);
        }

        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index');
    }
}
