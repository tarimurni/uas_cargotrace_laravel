<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display customer portal home page.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        // Admin and operator are directed to operational dashboard
        if (!$user->isCustomer()) {
            return redirect()->route('dashboard');
        }

        $query = Shipment::query()
            ->where('customer_id', $user->id)
            ->with(['origin', 'destination', 'carrier', 'items']);

        // Quick search across shipment number, cargo type, or items
        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%")
                  ->orWhereHas('items', function ($itemQ) use ($search) {
                      $itemQ->where('item_name', 'like', "%{$search}%")
                            ->orWhere('item_code', 'like', "%{$search}%");
                  });
            });
        }

        // Summary counts for customer
        $totalCount = Shipment::where('customer_id', $user->id)->count();
        $inTransitCount = Shipment::where('customer_id', $user->id)
            ->whereIn('current_status', ['PICKED_UP', 'IN_TRANSIT'])
            ->count();
        $deliveredCount = Shipment::where('customer_id', $user->id)
            ->where('current_status', 'DELIVERED')
            ->count();
        $delayedCount = Shipment::where('customer_id', $user->id)
            ->where('is_delayed', true)
            ->count();

        // Customer's shipments list
        $shipments = $query->latest()->paginate(8)->withQueryString();

        return view('home', compact(
            'shipments',
            'totalCount',
            'inTransitCount',
            'deliveredCount',
            'delayedCount'
        ));
    }
}
