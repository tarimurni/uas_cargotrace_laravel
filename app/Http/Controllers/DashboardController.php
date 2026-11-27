<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Handle incoming request for operational dashboard.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        // Customer is redirected to dedicated Home portal
        if ($user->isCustomer()) {
            return redirect()->route('home');
        }

        $shipmentQuery = Shipment::query();

        // MySQL Direct Aggregations
        $totalShipments = (clone $shipmentQuery)->count();
        $inTransitCount = (clone $shipmentQuery)
            ->whereRaw('UPPER(current_status) IN (?, ?)', ['IN_TRANSIT', 'PICKED_UP'])
            ->count();
        $deliveredCount = (clone $shipmentQuery)
            ->whereRaw('UPPER(current_status) = ?', ['DELIVERED'])
            ->count();
        $delayedCount = (clone $shipmentQuery)->where('is_delayed', true)->count();

        // Exceptions counts directly from MySQL
        $exceptionQuery = ShipmentException::whereHas('shipment', function ($q) use ($user) {
            if ($user->isCustomer()) {
                $q->where('customer_id', $user->id);
            }
        });

        $totalExceptionsCount = (clone $exceptionQuery)->count();
        $openExceptionsCount = (clone $exceptionQuery)
            ->whereIn('status', [ShipmentException::STATUS_OPEN, ShipmentException::STATUS_INVESTIGATING])
            ->count();

        // Calculated Rates
        $delayRate = $totalShipments > 0 ? round(($delayedCount / $totalShipments) * 100, 1) : 0;
        $exceptionRate = $totalShipments > 0 ? round(($totalExceptionsCount / $totalShipments) * 100, 1) : 0;

        // KPI 1: On-Time Delivery Rate (%)
        $onTimeDeliveredCount = (clone $shipmentQuery)
            ->whereRaw('UPPER(current_status) = ?', ['DELIVERED'])
            ->where('is_delayed', false)
            ->count();

        if ($deliveredCount > 0) {
            $onTimeDeliveryRate = round(($onTimeDeliveredCount / $deliveredCount) * 100, 1);
        } elseif ($totalShipments > 0) {
            $onTimeDeliveryRate = round((($totalShipments - $delayedCount) / $totalShipments) * 100, 1);
        } else {
            $onTimeDeliveryRate = 100.0;
        }

        // KPI 2: Average Delay Duration (jam)
        $avgDelayHours = (clone $shipmentQuery)
            ->where('is_delayed', true)
            ->where('delay_hours', '>', 0)
            ->avg('delay_hours');
        $avgDelayDuration = $avgDelayHours !== null ? round((float) $avgDelayHours, 1) : 0.0;

        // KPI 3: Average Exception Resolution Time (jam)
        $resolvedExceptions = (clone $exceptionQuery)
            ->where(function ($q) {
                $q->where('status', ShipmentException::STATUS_RESOLVED)
                  ->orWhere('is_resolved', true);
            })
            ->whereNotNull('resolved_at')
            ->get();

        if ($resolvedExceptions->isNotEmpty()) {
            $totalResolutionHours = $resolvedExceptions->sum(function ($ex) {
                $start = $ex->detected_at ?? $ex->occurred_at ?? $ex->created_at;
                $end = $ex->resolved_at;
                if ($start && $end) {
                    $minutes = abs(Carbon::parse($start)->diffInMinutes(Carbon::parse($end)));
                    return max(0.1, round($minutes / 60, 2));
                }
                return 0.0;
            });
            $avgExceptionResolutionTime = round($totalResolutionHours / $resolvedExceptions->count(), 1);
        } else {
            $avgExceptionResolutionTime = 0.0;
        }

        // Chart.js Data: Shipments by Status
        $canonicalStatuses = [
            'CREATED' => 'Created',
            'BOOKED' => 'Booked',
            'PICKED_UP' => 'Picked Up',
            'IN_TRANSIT' => 'In Transit',
            'DELIVERED' => 'Delivered',
        ];

        $statusCounts = (clone $shipmentQuery)
            ->selectRaw('UPPER(current_status) as status_name, count(*) as count')
            ->groupBy('status_name')
            ->pluck('count', 'status_name')
            ->toArray();

        $statusChartLabels = [];
        $statusChartValues = [];
        foreach ($canonicalStatuses as $code => $lbl) {
            $statusChartLabels[] = $lbl;
            $statusChartValues[] = $statusCounts[$code] ?? 0;
        }

        // Chart.js Data: Shipments by Carrier
        $carrierCounts = (clone $shipmentQuery)
            ->join('carriers', 'shipments.carrier_id', '=', 'carriers.id')
            ->selectRaw('carriers.name as carrier_name, count(shipments.id) as count')
            ->groupBy('carriers.name')
            ->orderByDesc('count')
            ->limit(6)
            ->pluck('count', 'carrier_name')
            ->toArray();

        $carrierChartLabels = array_keys($carrierCounts);
        $carrierChartValues = array_values($carrierCounts);

        // Recent Records
        $recentShipments = (clone $shipmentQuery)
            ->with(['carrier', 'origin', 'destination', 'customer'])
            ->latest()
            ->limit(5)
            ->get();

        $recentExceptions = (clone $exceptionQuery)
            ->with(['shipment.carrier'])
            ->latest()
            ->limit(5)
            ->get();

        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $totalCarriers = $user->isAdmin() ? Carrier::count() : 0;
        $totalLocations = $user->isAdmin() ? Location::count() : 0;

        // Global Shipment Map & 3D Globe Data
        $globalMapData = self::getGlobalShipmentData($user);

        return view('dashboard', compact(
            'totalShipments',
            'inTransitCount',
            'delayedCount',
            'deliveredCount',
            'openExceptionsCount',
            'totalExceptionsCount',
            'delayRate',
            'exceptionRate',
            'onTimeDeliveryRate',
            'avgDelayDuration',
            'avgExceptionResolutionTime',
            'statusChartLabels',
            'statusChartValues',
            'carrierChartLabels',
            'carrierChartValues',
            'globalMapData',
            'recentShipments',
            'recentExceptions',
            'notifications',
            'totalCarriers',
            'totalLocations'
        ));
    }

    /**
     * Get active shipment coordinates and route data for 2D map and 3D globe visualization.
     */
    public static function getGlobalShipmentData($user): array
    {
        $shipmentQuery = Shipment::query();

        // Customer sees only their own shipments
        if ($user && $user->isCustomer()) {
            $shipmentQuery->where('customer_id', $user->id);
        }

        $globalMapShipments = (clone $shipmentQuery)
            ->with(['origin', 'destination', 'carrier'])
            ->whereHas('origin', function ($q) {
                $q->whereNotNull('latitude')->whereNotNull('longitude');
            })
            ->whereHas('destination', function ($q) {
                $q->whereNotNull('latitude')->whereNotNull('longitude');
            })
            ->get();

        return $globalMapShipments->map(function ($s) {
            return [
                'id' => $s->id,
                'shipment_number' => $s->shipment_number,
                'current_status' => $s->current_status,
                'status' => strtoupper($s->current_status),
                'status_label' => str_replace('_', ' ', strtoupper($s->current_status)),
                'carrier_name' => $s->carrier?->name ?? 'N/A',
                'cargo_type' => $s->cargo_type ?? 'General Cargo',
                'is_delayed' => (bool) $s->is_delayed,
                'origin' => [
                    'name' => $s->origin?->name,
                    'code' => $s->origin?->code,
                    'city' => $s->origin?->city,
                    'country' => $s->origin?->country,
                    'lat' => (float) $s->origin?->latitude,
                    'lng' => (float) $s->origin?->longitude,
                ],
                'destination' => [
                    'name' => $s->destination?->name,
                    'code' => $s->destination?->code,
                    'city' => $s->destination?->city,
                    'country' => $s->destination?->country,
                    'lat' => (float) $s->destination?->latitude,
                    'lng' => (float) $s->destination?->longitude,
                ],
                'url' => route('shipments.show', $s),
            ];
        })->values()->toArray();
    }
}
