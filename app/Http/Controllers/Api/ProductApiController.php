<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductApiController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->query('search') . '%');
            })
            ->latest()
            ->latest('id')
            ->get();

        return ProductResource::collection($products);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['slug'] = $this->slugUnik($data['name']);
        $data['is_featured'] = $request->boolean('is_featured');

        $product = Product::create($data);

        return (new ProductResource($product))->response()->setStatusCode(201);
    }

    public function show(Product $product)
    {
        return new ProductResource($product);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules($product, parsial: true));

        if (isset($data['name'])) {
            $data['slug'] = $this->slugUnik($data['name'], $product->id);
        }

        if ($request->has('is_featured')) {
            $data['is_featured'] = $request->boolean('is_featured');
        }

        $product->update($data);

        return new ProductResource($product->refresh());
    }

    public function destroy(Product $product)
{
    $product->delete();

    return response()->noContent();
}
    private function rules(?Product $product = null, bool $parsial = false): array
    {
        $wajib = $parsial ? ['sometimes', 'required'] : ['required'];

        return [
            'name' => [...$wajib, 'string', 'max:100', Rule::unique('products', 'name')->ignore($product?->id)],
            'category' => [...$wajib, Rule::in(array_keys(Product::CATEGORIES))],
            'price' => [...$wajib, 'integer', 'min:0'],
            'stock' => [...$wajib, 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_featured' => ['sometimes', 'boolean'],
        ];
    }

    private function slugUnik(string $name, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($name);
        $slug = $dasar;
        $i = 2;

        while (
            Product::where('slug', $slug)
                ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
                ->exists()
        ) {
            $slug = "{$dasar}-{$i}";
            $i++;
        }

        return $slug;
    }
}