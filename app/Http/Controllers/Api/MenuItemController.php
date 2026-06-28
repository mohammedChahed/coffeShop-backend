<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $query = MenuItem::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->boolean('popular')) {
            $query->where('popular', true);
        }

        $items = $query->latest()->get();

        return MenuItemResource::collection($items);
    }

    public function show(MenuItem $menuItem)
    {
        $menuItem->load('category');

        return new MenuItemResource($menuItem);
    }
}
