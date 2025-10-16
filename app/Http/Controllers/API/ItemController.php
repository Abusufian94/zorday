<?php

// app/Http/Controllers/API/ItemController.php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Item;

class ItemController extends Controller
{
    public function show($id)
    {
        $item = Item::findOrFail($id);

        return response()->json([
            'data' => $item,
            'message' => 'Item fetched successfully'
        ]);
    }
}
