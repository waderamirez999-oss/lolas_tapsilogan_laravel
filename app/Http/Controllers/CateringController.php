<?php

namespace App\Http\Controllers;

use App\Models\CateringRequest;
use App\Services\Notifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CateringController extends Controller
{
    public function index(Request $request)
    {
        $events = ['All Settings', 'Birthdays', 'Family Reunions', 'Corporate', 'Fiestas'];
        $selected = $request->query('event', 'All Settings');

        $tiers = collect(config('lolas.tiers'));
        if ($selected !== 'All Settings') {
            $tiers = $tiers->filter(fn ($t) => in_array($selected, $t['events']))->values();
        }

        return view('catering', compact('events', 'selected', 'tiers'));
    }

    public function packages(Request $request)
    {
        $filters = ['All Packages', 'Birthdays', 'Reunions', 'Fiestas', 'Corporate'];
        $selected = $request->query('filter', 'All Packages');

        $packages = collect(config('lolas.packages'));
        if ($selected !== 'All Packages') {
            $packages = $packages->filter(fn ($p) => in_array($selected, $p['events']))->values();
        }

        return view('packages', compact('filters', 'selected', 'packages'));
    }

    public function create(Request $request)
    {
        return view('catering-request', [
            'cfg' => config('lolas.catering'),
            'pax' => max(10, (int) $request->query('pax', 50)),
            'package' => $request->query('package'),
        ]);
    }

    public function store(Request $request)
    {
        $cfg = config('lolas.catering');

        $data = $request->validate([
            'customer' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:120',
            'event_type' => ['required', Rule::in($cfg['events'])],
            'event_date' => 'required|date|after_or_equal:today',
            'event_time' => ['nullable', Rule::in($cfg['times'])],
            'venue' => 'nullable|string|max:200',
            'pax' => 'required|integer|min:10|max:1000',
            'dishes' => 'array',
            'dishes.*' => [Rule::in(array_keys($cfg['dishes']))],
            'service' => ['required', Rule::in(array_keys($cfg['services']))],
            'notes' => 'nullable|string|max:500',
            'package' => 'nullable|string|max:80',
        ]);

        // The price is always calculated here on the server.
        $pax = (int) $data['pax'];
        $dishes = $data['dishes'] ?? [];
        $extraPerGuest = collect($dishes)->sum(fn ($d) => $cfg['dishes'][$d]['extra']);
        $svc = $cfg['services'][$data['service']];
        $total = $pax * $cfg['per_guest'] + $extraPerGuest * $pax + $svc['flat'] + $svc['per_guest'] * $pax;

        $notes = trim(($data['package'] ? 'Package: ' . $data['package'] . '. ' : '') . ($data['notes'] ?? ''));

        $req = CateringRequest::create([
            'customer' => $data['customer'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'event_type' => $data['event_type'],
            'event_date' => $data['event_date'],
            'event_time' => $data['event_time'] ?? null,
            'venue' => $data['venue'] ?? null,
            'pax' => $pax,
            'dishes' => $dishes,
            'notes' => $notes ?: null,
            'service' => $data['service'],
            'total' => $total,
            'status' => 0,
        ]);

        Notifier::cateringReceived($req);

        return redirect()->route('catering.index')->with(
            'status',
            'Request #CAT-' . str_pad((string) $req->id, 4, '0', STR_PAD_LEFT) . ' sent! Lola will send your official quotation within 24 hours.'
        );
    }
}
