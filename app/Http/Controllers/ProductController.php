<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q'));
        $status = $request->get('status');

        $products = Product::query()
            ->withCount('installations')
            ->when($q !== '', fn ($query) => $query->where('name', 'LIKE', "%{$q}%"))
            ->when(in_array($status, ['active', 'discontinued'], true), fn ($query) => $query->where('status', $status))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('products.index', compact('products', 'q', 'status'));
    }

    public function create(): View
    {
        return view('products.create', ['product' => new Product(['status' => 'active', 'amc_eligible' => true])]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        Product::create($request->validated());

        return redirect()->route('products.index')
            ->with('status', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->route('products.index')
            ->with('status', 'Product updated successfully.');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update([
            'status' => $product->status === 'active' ? 'discontinued' : 'active',
        ]);

        return back()->with('status', 'Product status updated.');
    }
}
