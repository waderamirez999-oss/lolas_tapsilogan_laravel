<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /** Quick add from the menu or home page. */
    public function add(Dish $dish)
    {
        Cart::add($dish);

        return back()->with('status', "{$dish->name} added to your order.");
    }

    /** Add from the food details page, with options. */
    public function store(Request $request, Dish $dish)
    {
        $data = $request->validate([
            'qty' => 'required|integer|min:1|max:50',
            'egg' => 'nullable|string',
            'rice' => 'nullable|string',
            'sauces' => 'array',
            'sauces.*' => 'string',
            'extras' => 'array',
            'extras.*' => 'string',
            'instructions' => 'nullable|string|max:300',
        ]);

        $config = config('lolas.options');
        $unit = $dish->price;
        $options = [];

        // Only accept choices that really exist in the config (price can't be faked).
        foreach (['egg' => 'Egg', 'rice' => 'Rice'] as $field => $label) {
            $choice = $data[$field] ?? null;
            if ($choice && isset($config[$field][$choice])) {
                $unit += $config[$field][$choice];
                $options[] = "$label: $choice";
            }
        }
        foreach (['sauces' => 'Sauce', 'extras' => 'Add-on'] as $field => $label) {
            foreach ($data[$field] ?? [] as $choice) {
                if (isset($config[$field][$choice])) {
                    $unit += $config[$field][$choice];
                    $options[] = "$label: $choice";
                }
            }
        }
        if (! empty($data['instructions'])) {
            $options[] = 'Note: ' . $data['instructions'];
        }

        Cart::add($dish, (int) $data['qty'], $options, $unit);

        if ($request->has('buy_now')) {
            return redirect()->route('order.create');
        }

        return back()->with('status', "{$dish->name} added to your tray.");
    }

    public function update(Request $request, string $key)
    {
        Cart::setQty($key, (int) $request->input('qty'));

        return back();
    }

    public function remove(string $key)
    {
        Cart::setQty($key, 0);

        return back();
    }

    public function clear()
    {
        Cart::clear();

        return back()->with('status', 'Your tray was cleared.');
    }

    public function promo(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('code')));

        if ($code === '') {
            session()->forget('promo');

            return back()->with('status', 'Promo removed.');
        }
        if ($code !== config('lolas.promo_code')) {
            return back()->with('promo_error', 'Sorry, that promo code is not valid.');
        }
        session(['promo' => $code]);

        return back()->with('status', "Promo {$code} applied.");
    }
}
