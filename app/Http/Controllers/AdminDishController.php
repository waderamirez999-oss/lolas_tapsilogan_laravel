<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Menu management: add, edit, hide and delete dishes. */
class AdminDishController extends Controller
{
    public function index(Request $request)
    {
        $query = Dish::query();
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        return view('admin.dishes.index', [
            'dishes' => $query->orderBy('category')->orderBy('name')->get(),
            'categories' => config('lolas.dish_categories'),
        ]);
    }

    public function create()
    {
        return view('admin.dishes.form', [
            'dish' => new Dish(['available' => true]),
            'categories' => config('lolas.dish_categories'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('dishes', 'public');
        }
        Dish::create($data);

        return redirect()->route('admin.dishes.index')->with('status', 'Dish added.');
    }

    public function edit(Dish $dish)
    {
        return view('admin.dishes.form', ['dish' => $dish, 'categories' => config('lolas.dish_categories')]);
    }

    public function update(Request $request, Dish $dish)
    {
        $data = $this->validated($request, $dish);

        if ($request->hasFile('image')) {
            $this->deleteImage($dish);
            $data['image'] = $request->file('image')->store('dishes', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($dish);
            $data['image'] = null;
        }

        $dish->update($data);

        return redirect()->route('admin.dishes.index')->with('status', 'Dish updated.');
    }

    public function destroy(Dish $dish)
    {
        $this->deleteImage($dish);
        $dish->delete(); // past orders keep their own copy of the name and price

        return redirect()->route('admin.dishes.index')->with('status', 'Dish deleted.');
    }

    /** Show or hide a dish on the website without deleting it. */
    public function toggle(Dish $dish)
    {
        $dish->update(['available' => ! $dish->available]);

        return back();
    }

    private function validated(Request $request, ?Dish $dish = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('dishes', 'name')->ignore($dish?->id)],
            'description' => 'required|string|max:200',
            'price' => 'required|numeric|min:1|max:100000',
            'category' => ['required', Rule::in(config('lolas.dish_categories'))],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        return [
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'category' => $data['category'],
            'spicy' => $request->boolean('spicy'),
            'available' => $request->boolean('available'),
        ];
    }

    private function deleteImage(Dish $dish): void
    {
        if ($dish->image) {
            Storage::disk('public')->delete($dish->image);
        }
    }
}
