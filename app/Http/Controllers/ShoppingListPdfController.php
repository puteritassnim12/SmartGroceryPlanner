<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ShoppingListPdfController extends Controller
{
    public function download(Request $request)
    {
        $recipeName = $request->recipe_name ?? 'Shopping List';

        $items = collect(json_decode($request->all_items, true))
            ->filter(fn ($item) =>
                isset($item['name']) && trim($item['name']) !== ''
            )
            ->values()
            ->toArray();

        $pdf = Pdf::loadView('shopping.pdf', [
            'recipeName' => $recipeName,
            'items' => $items
        ]);

        return $pdf->download(
            'shopping-list-' . str()->slug($recipeName) . '.pdf'
        );
    }
}
