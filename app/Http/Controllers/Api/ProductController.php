<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckPermission;
use App\Models\Product;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(CheckPermission::class.':products,view',   only: ['index', 'show']),
            new Middleware(CheckPermission::class.':products,create', only: ['store']),
            new Middleware(CheckPermission::class.':products,edit',   only: ['update', 'uploadImage']),
            new Middleware(CheckPermission::class.':products,delete', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $products = Product::where('company_id', $request->company()->id)
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(20);

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:5000',
            'category' => 'nullable|string|max:100',
            'price' => 'nullable|numeric|min:0',
            'price_discount' => 'nullable|numeric|min:0',
            'url' => 'nullable|url',
            'attributes' => 'nullable|array',
        ]);

        $product = Product::create(['company_id' => $request->company()->id] + $data);

        AuditLogger::log('products', 'product.created', "Produto \"{$product->name}\" criado", [
            'subject' => $product,
            'input' => $data,
        ]);

        return response()->json($product, 201);
    }

    public function show(Request $request, Product $product)
    {
        abort_if($product->company_id !== $request->company()->id, 403);

        return response()->json($product);
    }

    public function update(Request $request, Product $product)
    {
        abort_if($product->company_id !== $request->company()->id, 403);

        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'sku' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:5000',
            'category' => 'nullable|string|max:100',
            'price' => 'nullable|numeric|min:0',
            'price_discount' => 'nullable|numeric|min:0',
            'url' => 'nullable|url',
            'attributes' => 'nullable|array',
            'active' => 'boolean',
        ]);

        $product->update($data);

        AuditLogger::log('products', 'product.updated', "Produto \"{$product->name}\" atualizado", [
            'subject' => $product,
            'input' => $data,
        ]);

        return response()->json($product);
    }

    public function destroy(Request $request, Product $product)
    {
        abort_if($product->company_id !== $request->company()->id, 403);

        $productName = $product->name;
        $product->delete();

        AuditLogger::log('products', 'product.deleted', "Produto \"{$productName}\" excluído");

        return response()->json(null, 204);
    }

    public function uploadImage(Request $request, Product $product)
    {
        abort_if($product->company_id !== $request->company()->id, 403);

        $request->validate(['image' => 'required|image|max:5120']);

        $path = $request->file('image')->store("products/{$product->id}", 'r2');

        $oldImages = json_decode($product->getRawOriginal('images'), true) ?? [];
        // Só apaga o que está na pasta deste produto: images já pode ter valores antigos
        // forjados apontando para arquivos de outras empresas/templates.
        foreach ($oldImages as $oldPath) {
            if (is_string($oldPath) && str_starts_with($oldPath, "products/{$product->id}/")) {
                Storage::disk('r2')->delete($oldPath);
            }
        }

        $product->update(['images' => [$path]]);

        AuditLogger::log('products', 'product.image_updated', "Imagem do produto \"{$product->name}\" atualizada", [
            'subject' => $product,
        ]);

        return response()->json(['path' => $path, 'url' => Storage::disk('r2')->url($path)]);
    }
}
