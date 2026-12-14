<?php

namespace App\Support;

use App\Models\Dish;

/**
 * The tray lives in the session. Each line looks like:
 * ['dish_id' => 1, 'name' => 'Tapsilog', 'qty' => 2, 'options' => ['Egg: ...'], 'unit' => 165.0]
 */
class Cart
{
    public static function raw(): array
    {
        return session('cart', []);
    }

    public static function add(Dish $dish, int $qty = 1, array $options = [], ?float $unit = null): void
    {
        $cart = self::raw();
        $key = $dish->id . '-' . md5(json_encode($options));

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $qty;
        } else {
            $cart[$key] = [
                'dish_id' => $dish->id,
                'name' => $dish->name,
                'qty' => $qty,
                'options' => $options,
                'unit' => $unit ?? $dish->price,
            ];
        }
        session(['cart' => $cart]);
    }

    public static function setQty(string $key, int $qty): void
    {
        $cart = self::raw();
        if (! isset($cart[$key])) {
            return;
        }
        if ($qty <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['qty'] = min($qty, 99);
        }
        session(['cart' => $cart]);
    }

    public static function lines(): array
    {
        $out = [];
        foreach (self::raw() as $key => $line) {
            $out[] = $line + ['key' => $key, 'total' => $line['unit'] * $line['qty']];
        }

        return $out;
    }

    public static function count(): int
    {
        return (int) collect(self::raw())->sum('qty');
    }

    public static function subtotal(): float
    {
        return (float) collect(self::raw())->sum(fn ($l) => $l['unit'] * $l['qty']);
    }

    public static function discount(): float
    {
        $sub = self::subtotal();
        if (session('promo') === config('lolas.promo_code') && $sub > 0) {
            return (float) min(config('lolas.promo_amount'), $sub);
        }

        return 0.0;
    }

    public static function clear(): void
    {
        session()->forget(['cart', 'promo']);
    }
}
