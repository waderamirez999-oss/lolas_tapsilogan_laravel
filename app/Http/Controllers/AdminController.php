<?php

namespace App\Http\Controllers;

use App\Models\CateringRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Services\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $count = fn ($day) => Order::confirmed()->whereDate('created_at', $day)->count();
        $revenue = fn ($day) => (float) Order::confirmed()->whereDate('created_at', $day)->sum('total');
        $change = fn ($now, $prev) => $prev > 0 ? round(($now - $prev) / $prev * 100) : null;

        $ordersToday = $count(today());
        $revToday = $revenue(today());
        $oc = $change($ordersToday, $count(today()->subDay()));
        $rc = $change($revToday, $revenue(today()->subDay()));

        $stats = [
            ['Orders Today', (string) $ordersToday, $oc === null ? 'First day of data' : ($oc >= 0 ? '+' : '') . $oc . '% vs yesterday', 'text-green-700'],
            ['Revenue', '₱' . number_format($revToday), $rc === null ? 'First day of data' : ($rc >= 0 ? '+' : '') . $rc . '% vs yesterday', 'text-green-700'],
            ['Pending', (string) Order::confirmed()->where('status', 0)->count(), 'Needs action', 'text-brand'],
            ['Preparing', (string) Order::confirmed()->where('status', 1)->count(), 'In kitchen now', 'text-amber-700'],
            ['Catering Leads', (string) CateringRequest::where('status', 0)->count(), 'Quotes to send', 'text-brand'],
        ];

        $days = collect(range(6, 0))->map(fn ($i) => today()->subDays($i));
        $sales = $days->map(fn ($d) => ['label' => $d->format('D'), 'total' => $revenue($d)]);

        $top = OrderItem::select('dish_id', DB::raw('SUM(qty) as sold'))
            ->whereNotNull('dish_id')
            ->whereHas('order', fn ($q) => $q->confirmed()->whereDate('created_at', today()))
            ->groupBy('dish_id')->orderByDesc('sold')->with('dish')->take(3)->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recent' => Order::confirmed()->withCount('items')->latest()->take(6)->get(),
            'sales' => $sales,
            'top' => $top,
            'queue' => Order::confirmed()->with('items')->where('status', '<', 3)->orderBy('created_at')->take(3)->get(),
            'newOrders' => Order::confirmed()->where('status', 0)->count(),
            'toVerify' => Order::where('payment_status', 'verifying')->count(),
            'pendingQuotes' => CateringRequest::where('status', 0)->count(),
            'upcoming' => CateringRequest::where('status', '<', 2)->whereDate('event_date', '>=', today())->orderBy('event_date')->take(3)->get(),
        ]);
    }

    public function kitchen(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $map = ['new' => 0, 'cooking' => 1, 'ready' => 2];

        $all = Order::confirmed()->with('items')->where('status', '<', 3)->orderBy('created_at')->get();
        $counts = [0 => $all->where('status', 0)->count(), 1 => $all->where('status', 1)->count(), 2 => $all->where('status', 2)->count()];

        $list = isset($map[$filter]) ? $all->where('status', $map[$filter])->values() : $all;
        $selected = $list->firstWhere('id', (int) $request->query('order')) ?? $list->first();

        return view('admin.kitchen', compact('list', 'selected', 'counts', 'filter'));
    }

    public function orderStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => 'required|integer|between:0,3']);
        $order->update(['status' => $data['status']]);
        Notifier::orderStatus($order);

        return back();
    }

    // ---------- GCash payments ----------
    public function payments()
    {
        return view('admin.payments', [
            'pending' => Order::where('payment_status', 'verifying')->oldest()->get(),
            'waiting' => Order::where('payment_status', 'unpaid')->latest()->take(8)->get(),
            'recent' => Order::where('payment_status', 'paid')->latest('paid_at')->take(8)->get(),
            'qr' => Setting::get('gcash_qr'),
            'gcashName' => Setting::get('gcash_name'),
            'gcashNumber' => Setting::get('gcash_number'),
        ]);
    }

    public function verifyPayment(Order $order)
    {
        $order->update(['payment_status' => 'paid', 'paid_at' => now()]);
        Notifier::paymentVerified($order);

        return back()->with('status', "{$order->reference} marked as paid. The receipt was emailed to {$order->email}.");
    }

    public function rejectPayment(Order $order)
    {
        if ($order->payment_proof) {
            Storage::disk('local')->delete($order->payment_proof);
        }
        $order->update(['payment_status' => 'unpaid', 'payment_ref' => null, 'payment_proof' => null]);
        Notifier::paymentRejected($order);

        return back()->with('status', "{$order->reference} payment rejected. The customer was emailed.");
    }

    /** Payment screenshots are private: only a logged-in admin can open them. */
    public function proof(Order $order)
    {
        abort_unless($order->payment_proof && Storage::disk('local')->exists($order->payment_proof), 404);

        return Storage::disk('local')->response($order->payment_proof);
    }

    public function saveGcash(Request $request)
    {
        $data = $request->validate([
            'gcash_name' => 'nullable|string|max:80',
            'gcash_number' => 'nullable|string|max:20',
            'qr' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        Setting::put('gcash_name', $data['gcash_name'] ?? null);
        Setting::put('gcash_number', $data['gcash_number'] ?? null);

        if ($request->hasFile('qr')) {
            if ($old = Setting::get('gcash_qr')) {
                Storage::disk('public')->delete($old);
            }
            Setting::put('gcash_qr', $request->file('qr')->store('gcash', 'public'));
        }

        return back()->with('status', 'GCash details saved.');
    }

    // ---------- Catering ----------
    public function catering(Request $request)
    {
        $filter = $request->query('status', 'all');

        $query = CateringRequest::query()->orderBy('event_date');
        if (in_array($filter, ['0', '1', '2'], true)) {
            $query->where('status', (int) $filter);
        }

        $all = CateringRequest::all();

        return view('admin.catering', [
            'events' => $query->get(),
            'filter' => $filter,
            'revenue' => $all->where('status', '>', 0)->sum('total'),
            'count' => $all->count(),
            'guests' => $all->where('status', '>', 0)->sum('pax'),
            'pending' => $all->where('status', 0)->count(),
            'upcoming' => CateringRequest::where('status', '<', 2)->orderBy('event_date')->take(6)->get(),
        ]);
    }

    public function cateringStatus(Request $request, CateringRequest $cateringRequest)
    {
        $data = $request->validate([
            'status' => 'required|integer|between:0,2',
            'total' => 'nullable|numeric|min:0',
        ]);

        $update = ['status' => $data['status']];
        if (isset($data['total'])) {
            $update['total'] = $data['total'];
        }
        $cateringRequest->update($update);

        if ((int) $data['status'] === 1) {
            Notifier::cateringConfirmed($cateringRequest);
        }

        return back()->with('status', 'Request updated.');
    }
}
