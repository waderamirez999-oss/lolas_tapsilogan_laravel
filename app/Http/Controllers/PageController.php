<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $favorites = Dish::where('available', true)->where('category', 'Silog')->take(4)->get();

        return view('home', compact('favorites'));
    }

    public function menu(Request $request)
    {
        $categories = ['All Menu', 'Silog', 'Sizzling', 'Ulam', 'Bilao Trays', 'Dessert'];

        $query = Dish::where('available', true);

        if ($request->filled('category') && $request->category !== 'All Menu') {
            $query->where('category', $request->category);
        }
        if ($request->boolean('spicy')) {
            $query->where('spicy', true);
        }
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        if ($request->sort === 'low') {
            $query->orderBy('price');
        } elseif ($request->sort === 'high') {
            $query->orderByDesc('price');
        } else {
            $query->orderBy('id');
        }

        return view('menu', [
            'dishes' => $query->get(),
            'categories' => $categories,
        ]);
    }

    public function food(Dish $dish)
    {
        $pairs = Dish::where('available', true)->where('id', '!=', $dish->id)->inRandomOrder()->take(3)->get();

        return view('food', compact('dish', 'pairs'));
    }
}
