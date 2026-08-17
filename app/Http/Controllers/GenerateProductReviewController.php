<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Producto;
use Prism\Prism\Facades\Prism; // ✅ Esta es la Facade correcta
use Prism\Prism\Enums\Provider;

class GenerateProductReviewController extends Controller
{
    public function __invoke(Request $request)
    {
        $product= Producto::findOrFail($request->product_id);

        $prompt = <<<EOT
       
        Eres un analista experto en ecommerce. Basado en estos datos genera una reseña persuasiva.

        Producto: {$product->name}
        Categoría: {$product->category->name}
        Descripción: {$product->description}
        Precio: {$product->price} USD
        Calificación: {$product->rating} / 5
        Total Ventas: {$product->quantity_sold}
        Stock Disponible: {$product->stock}
        Si el producto tiene un stock menor a 10, menciona que es un producto con alta demanda y que se está agotando rápido.

        EOT;

       $reviewText = Prism::text()
            ->using(Provider::Groq, 'llama-3.1-8b-instant')
            ->withPrompt($prompt)
            ->asText();

        // Retornas directamente la variable $reviewText sin usar ->text
        return response()->json(['review' => $reviewText->text]);

    }
}
