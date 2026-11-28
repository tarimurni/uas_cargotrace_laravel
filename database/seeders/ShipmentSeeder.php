<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Specializing strictly in Maritime Sea Freight and Ocean Container Lines.
     */
    public function run(): void
    {
        $customer = User::where('email', 'customer@cargotrace.com')->first()
            ?? User::where('role', 'customer')->first();
        $operator = User::where('email', 'operator@cargotrace.com')->first()
            ?? User::where('role', 'operator')->first();

        // Maritime Carriers
        $maersk = Carrier::where('code', 'MAEU')->first();
        $msc = Carrier::where('code', 'MSCU')->first();
        $cmacgm = Carrier::where('code', 'CMAC')->first();
        $evergreen = Carrier::where('code', 'EGLV')->first();
        $meratus = Carrier::where('code', 'MRTS')->first();
        $samudera = Carrier::where('code', 'SMDR')->first();

        // Seaports
        $tanjungPriok = Location::where('code', 'IDTPP')->first();
        $tanjungPerak = Location::where('code', 'IDSUB')->first();
        $belawan = Location::where('code', 'IDBLW')->first();
        $singapore = Location::where('code', 'SGSIN')->first();
        $tanjungPelepas = Location::where('code', 'MYTPP')->first();
        $rotterdam = Location::where('code', 'NLRTM')->first();
        $shanghai = Location::where('code', 'CNSHA')->first();
        $losAngeles = Location::where('code', 'USLAX')->first();
        $sydney = Location::where('code', 'AUSYD')->first();
        $hamburg = Location::where('code', 'DEHAM')->first();
        $busan = Location::where('code', 'KRPUS')->first();

        // Shipment 1: 40ft FCL Container (Delivered: Jakarta -> Singapore)
        $s1 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-2026-001'],
            [
                'customer_id' => $customer->id,
                'carrier_id' => $maersk->id,
                'origin_id' => $tanjungPriok->id,
                'destination_id' => $singapore->id,
                'cargo_type' => '40ft FCL Container',
                'weight' => 18450.00,
                'volume' => 58.20,
                'expected_departure' => Carbon::parse('2026-11-10 08:00:00'),
                'expected_arrival' => Carbon::parse('2026-11-14 18:00:00'),
                'estimated_arrival' => Carbon::parse('2026-11-14 18:00:00'),
                'actual_departure' => Carbon::parse('2026-11-10 09:30:00'),
                'actual_arrival' => Carbon::parse('2026-11-14 17:15:00'),
                'current_status' => 'delivered',
                'is_delayed' => false,
                'delay_hours' => 0,
                'notes' => 'Export 40ft High Cube Container (Dry Van) - Electronic components & microchip assemblies.',
            ]
        );
        $s1->items()->delete();
        $s1->items()->createMany([
            ['item_name' => 'Printed Circuit Board Assemblies (PCBAs)', 'item_code' => 'PCBA-40FCL-01', 'quantity' => 350, 'weight' => 7200.00, 'volume' => 22.50, 'declared_value' => 85000.00],
            ['item_name' => 'Lithium-Ion Battery Storage Modules (UN3480)', 'item_code' => 'BAT-LIO-40F', 'quantity' => 180, 'weight' => 6450.00, 'volume' => 18.20, 'declared_value' => 62000.00],
            ['item_name' => 'Semiconductor Sensor Control Units', 'item_code' => 'SEMI-SNS-02', 'quantity' => 450, 'weight' => 4800.00, 'volume' => 17.50, 'declared_value' => 78000.00],
        ]);
        $s1->trackingEvents()->delete();
        $s1->trackingEvents()->createMany([
            ['location_id' => $tanjungPriok->id, 'status' => 'Gated in at Terminal', 'event_time' => Carbon::parse('2026-11-09 14:00:00'), 'description' => 'Container gated in and inspected at Jakarta International Container Terminal (JICT 1).', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPriok->id, 'status' => 'Container Loaded onto Vessel', 'event_time' => Carbon::parse('2026-11-10 07:00:00'), 'description' => 'Container loaded onto vessel MV Maersk Mc-Kinney Moller (Voyage 2601E).', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPriok->id, 'status' => 'Vessel Departed Origin Port', 'event_time' => Carbon::parse('2026-11-10 09:30:00'), 'description' => 'Vessel departed Tanjung Priok container berth en route to Singapore Hub.', 'created_by' => $operator?->id],
            ['location_id' => $singapore->id, 'status' => 'Vessel Berthed at Singapore Hub', 'event_time' => Carbon::parse('2026-11-14 12:00:00'), 'description' => 'Vessel berthed at PSA Pasir Panjang Container Terminal.', 'created_by' => $operator?->id],
            ['location_id' => $singapore->id, 'status' => 'Discharged at Destination Port', 'event_time' => Carbon::parse('2026-11-14 14:30:00'), 'description' => 'Container discharged and transferred to PSA container yard stack.', 'created_by' => $operator?->id],
            ['location_id' => $singapore->id, 'status' => 'Delivered', 'event_time' => Carbon::parse('2026-11-14 17:15:00'), 'description' => 'Container cleared customs inspection and released to consignee transport.', 'created_by' => $operator?->id],
        ]);
        $s1->exceptions()->delete();
        $s1->exceptions()->create([
            'exception_type' => 'DOCUMENTATION_ISSUE',
            'severity' => 'low',
            'status' => 'RESOLVED',
            'description' => 'Commercial invoice tariff code (HS Code) clarification requested by Singapore customs.',
            'detected_at' => Carbon::parse('2026-11-13 10:00:00'),
            'occurred_at' => Carbon::parse('2026-11-13 10:00:00'),
            'is_resolved' => true,
            'resolved_at' => Carbon::parse('2026-11-13 18:00:00'),
            'resolution_notes' => 'Revised HS Code 8542.31 submitted and accepted by TradeNet.',
        ]);

        // Shipment 2: 20ft FCL Container (Delayed: Surabaya -> Jakarta)
        $s2 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-2026-002'],
            [
                'customer_id' => $customer->id,
                'carrier_id' => $samudera->id,
                'origin_id' => $tanjungPerak->id,
                'destination_id' => $tanjungPriok->id,
                'cargo_type' => '20ft FCL Container',
                'weight' => 14200.00,
                'volume' => 31.50,
                'expected_departure' => Carbon::parse('2026-11-15 06:00:00'),
                'expected_arrival' => Carbon::parse('2026-11-18 12:00:00'),
                'estimated_arrival' => Carbon::parse('2026-11-19 16:00:00'),
                'actual_departure' => Carbon::parse('2026-11-15 08:00:00'),
                'current_status' => 'delayed',
                'is_delayed' => true,
                'delay_hours' => 28,
                'notes' => 'Domestic feeder container voyage - Export grade woven textiles & garments.',
            ]
        );
        $s2->items()->delete();
        $s2->items()->createMany([
            ['item_name' => 'Combed Cotton Yarn Rolls (20ft FCL)', 'item_code' => 'YRN-COT-20F', 'quantity' => 120, 'weight' => 7400.00, 'volume' => 16.50, 'declared_value' => 38000.00],
            ['item_name' => 'Export Finished Garments & Apparel', 'item_code' => 'GAR-DNM-20F', 'quantity' => 160, 'weight' => 6800.00, 'volume' => 15.00, 'declared_value' => 52000.00],
        ]);
        $s2->trackingEvents()->delete();
        $s2->trackingEvents()->createMany([
            ['location_id' => $tanjungPerak->id, 'status' => 'Container Loaded onto Vessel', 'event_time' => Carbon::parse('2026-11-15 05:00:00'), 'description' => 'Container loaded onto feeder vessel MV Samudera Mas (Voyage 042W).', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPerak->id, 'status' => 'Vessel Departed Origin Port', 'event_time' => Carbon::parse('2026-11-15 08:00:00'), 'description' => 'Vessel departed Tanjung Perak, Surabaya sailing westbound through Java Sea.', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPriok->id, 'status' => 'Port Congestion Delay', 'event_time' => Carbon::parse('2026-11-17 10:00:00'), 'description' => 'Port congestion at Tanjung Priok Terminal: vessel instructed to anchor at outer roads waiting for container berth.', 'created_by' => $operator?->id],
        ]);
        $s2->exceptions()->delete();
        $s2->exceptions()->create([
            'exception_type' => 'PORT_CONGESTION',
            'severity' => 'medium',
            'status' => 'INVESTIGATING',
            'description' => 'Berth queue delay at Tanjung Priok Container Terminal 2 due to bad weather and high vessel backlog.',
            'detected_at' => Carbon::parse('2026-11-17 09:30:00'),
            'occurred_at' => Carbon::parse('2026-11-17 09:30:00'),
            'is_resolved' => false,
        ]);

        // Shipment 3: Reefer Container (Delivered: Jakarta -> Singapore Cold Chain)
        $s3 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-2026-003'],
            [
                'customer_id' => $customer->id,
                'carrier_id' => $msc->id,
                'origin_id' => $tanjungPriok->id,
                'destination_id' => $singapore->id,
                'cargo_type' => 'Reefer Container',
                'weight' => 15200.00,
                'volume' => 38.00,
                'expected_departure' => Carbon::parse('2026-11-16 10:00:00'),
                'expected_arrival' => Carbon::parse('2026-11-18 16:00:00'),
                'estimated_arrival' => Carbon::parse('2026-11-18 16:00:00'),
                'actual_departure' => Carbon::parse('2026-11-16 10:45:00'),
                'actual_arrival' => Carbon::parse('2026-11-18 15:30:00'),
                'current_status' => 'delivered',
                'is_delayed' => false,
                'delay_hours' => 0,
                'notes' => 'Cold chain maritime reefer container with setpoint locked at -20°C for seafood export.',
            ]
        );
        $s3->items()->delete();
        $s3->items()->createMany([
            ['item_name' => 'Frozen Black Tiger Prawns (Export Grade)', 'item_code' => 'REEF-SHR-01', 'quantity' => 400, 'weight' => 8400.00, 'volume' => 20.50, 'declared_value' => 96000.00],
            ['item_name' => 'Yellowfin Tuna Sashimi Loins (-20C)', 'item_code' => 'REEF-TUNA-02', 'quantity' => 280, 'weight' => 6800.00, 'volume' => 17.50, 'declared_value' => 125000.00],
        ]);
        $s3->trackingEvents()->delete();
        $s3->trackingEvents()->createMany([
            ['location_id' => $tanjungPriok->id, 'status' => 'Reefer Pre-Trip Inspection Passed', 'event_time' => Carbon::parse('2026-11-16 06:00:00'), 'description' => 'PTI complete; reefer gen-set connected and locked at -20°C.', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPriok->id, 'status' => 'Container Loaded onto Vessel', 'event_time' => Carbon::parse('2026-11-16 08:30:00'), 'description' => 'Reefer container plugged into shipboard reefer monitoring on MSC Luciana.', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPriok->id, 'status' => 'Vessel Departed Origin Port', 'event_time' => Carbon::parse('2026-11-16 10:45:00'), 'description' => 'Vessel departed Tanjung Priok sailing northbound to Singapore.', 'created_by' => $operator?->id],
            ['location_id' => $singapore->id, 'status' => 'Vessel Berthed at Singapore Hub', 'event_time' => Carbon::parse('2026-11-18 12:00:00'), 'description' => 'Vessel berthed at PSA Pasir Panjang Terminal; continuous temperature log verified.', 'created_by' => $operator?->id],
            ['location_id' => $singapore->id, 'status' => 'Delivered', 'event_time' => Carbon::parse('2026-11-18 15:30:00'), 'description' => 'Container gated out to Jurong cold storage distribution center.', 'created_by' => $operator?->id],
        ]);

        // Shipment 4: 40ft FCL Container (In Transit / Delayed: Jakarta -> Rotterdam Deep Sea)
        $s4 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-2026-004'],
            [
                'customer_id' => $customer->id,
                'carrier_id' => $maersk->id,
                'origin_id' => $tanjungPriok->id,
                'destination_id' => $rotterdam->id,
                'cargo_type' => '40ft FCL Container',
                'weight' => 21800.00,
                'volume' => 54.00,
                'expected_departure' => Carbon::parse('2026-11-12 14:00:00'),
                'expected_arrival' => Carbon::parse('2026-12-05 08:00:00'),
                'estimated_arrival' => Carbon::parse('2026-12-06 06:00:00'),
                'actual_departure' => Carbon::parse('2026-11-12 16:30:00'),
                'current_status' => 'in_transit',
                'is_delayed' => true,
                'delay_hours' => 22,
                'notes' => 'Deep-sea westbound maritime container corridor in 40ft ventilated dry container.',
            ]
        );
        $s4->items()->delete();
        $s4->items()->createMany([
            ['item_name' => 'Gayo Arabica Specialty Coffee Beans', 'item_code' => 'COF-GYO-40F', 'quantity' => 320, 'weight' => 11800.00, 'volume' => 28.50, 'declared_value' => 78000.00],
            ['item_name' => 'Mandheling Lintong Arabica Beans', 'item_code' => 'COF-MDH-40F', 'quantity' => 280, 'weight' => 10000.00, 'volume' => 25.50, 'declared_value' => 72000.00],
        ]);
        $s4->trackingEvents()->delete();
        $s4->trackingEvents()->createMany([
            ['location_id' => $tanjungPriok->id, 'status' => 'Customs Cleared', 'event_time' => Carbon::parse('2026-11-11 11:00:00'), 'description' => 'Export customs PEB approved at Tanjung Priok.', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPriok->id, 'status' => 'Container Loaded onto Vessel', 'event_time' => Carbon::parse('2026-11-12 11:00:00'), 'description' => 'Container stowed aboard ultra-large container vessel MV Maersk Mc-Kinney Moller.', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPriok->id, 'status' => 'Vessel Departed Origin Port', 'event_time' => Carbon::parse('2026-11-12 16:30:00'), 'description' => 'Vessel departed Tanjung Priok on international ocean route.', 'created_by' => $operator?->id],
            ['location_id' => $singapore->id, 'status' => 'Vessel Berthed at Singapore Hub', 'event_time' => Carbon::parse('2026-11-15 14:00:00'), 'description' => 'Transshipped at PSA Singapore Hub onto westbound mainliner vessel.', 'created_by' => $operator?->id],
            ['location_id' => $rotterdam->id, 'status' => 'Maritime Weather Delay', 'event_time' => Carbon::parse('2026-11-16 08:00:00'), 'description' => 'Severe swell and Force 9 gale in Bay of Biscay causing transit speed reduction.', 'created_by' => $operator?->id],
        ]);
        $s4->exceptions()->delete();
        $s4->exceptions()->create([
            'exception_type' => 'WEATHER_DELAY',
            'severity' => 'medium',
            'status' => 'INVESTIGATING',
            'description' => 'Severe maritime swell and gale force winds in North Atlantic approaches causing 22-hour delayed ETA at Port of Rotterdam.',
            'detected_at' => Carbon::parse('2026-11-16 08:00:00'),
            'occurred_at' => Carbon::parse('2026-11-16 08:00:00'),
            'is_resolved' => false,
        ]);

        // Shipment 5: Bulk Cargo (In Transit: Medan -> Tanjung Pelepas)
        $s5 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-2026-005'],
            [
                'customer_id' => $customer->id,
                'carrier_id' => $meratus->id,
                'origin_id' => $belawan->id,
                'destination_id' => $tanjungPelepas->id,
                'cargo_type' => 'Bulk Cargo',
                'weight' => 26500.00,
                'volume' => 45.00,
                'expected_departure' => Carbon::parse('2026-11-17 08:00:00'),
                'expected_arrival' => Carbon::parse('2026-11-19 16:00:00'),
                'estimated_arrival' => Carbon::parse('2026-11-19 16:00:00'),
                'actual_departure' => Carbon::parse('2026-11-17 08:45:00'),
                'current_status' => 'in_transit',
                'is_delayed' => false,
                'delay_hours' => 0,
                'notes' => 'Maritime liquid & dry bulk cargo voyage across Malacca Strait.',
            ]
        );
        $s5->items()->delete();
        $s5->items()->createMany([
            ['item_name' => 'RBD Palm Stearin Bulk Liquid Parcel', 'item_code' => 'BLK-PLM-01', 'quantity' => 1, 'weight' => 15500.00, 'volume' => 25.00, 'declared_value' => 26500.00],
            ['item_name' => 'Refined USP Glycerin in ISO Tank', 'item_code' => 'BLK-GLY-02', 'quantity' => 1, 'weight' => 11000.00, 'volume' => 20.00, 'declared_value' => 22000.00],
        ]);
        $s5->trackingEvents()->delete();
        $s5->trackingEvents()->createMany([
            ['location_id' => $belawan->id, 'status' => 'Loaded onto Vessel', 'event_time' => Carbon::parse('2026-11-17 06:30:00'), 'description' => 'Bulk parcels loaded and secured aboard MV Meratus Deli.', 'created_by' => $operator?->id],
            ['location_id' => $belawan->id, 'status' => 'Vessel Departed Origin Port', 'event_time' => Carbon::parse('2026-11-17 08:45:00'), 'description' => 'Vessel departed Belawan entering international Malacca Strait shipping channel.', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPelepas->id, 'status' => 'In Transit', 'event_time' => Carbon::parse('2026-11-18 10:00:00'), 'description' => 'Vessel cruising past Port Klang on approach to Johor anchorage.', 'created_by' => $operator?->id],
        ]);

        // Shipment 6: LCL Sea Cargo (Pending: Jakarta -> Sydney)
        $s6 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-2026-006'],
            [
                'customer_id' => $customer->id,
                'carrier_id' => $evergreen->id,
                'origin_id' => $tanjungPriok->id,
                'destination_id' => $sydney->id,
                'cargo_type' => 'LCL Sea Cargo',
                'weight' => 4500.00,
                'volume' => 14.80,
                'expected_departure' => Carbon::parse('2026-11-18 09:00:00'),
                'expected_arrival' => Carbon::parse('2026-11-28 15:00:00'),
                'estimated_arrival' => Carbon::parse('2026-11-28 15:00:00'),
                'current_status' => 'pending',
                'is_delayed' => false,
                'delay_hours' => 0,
                'notes' => 'Less-than-Container Load consolidated maritime sea cargo palletized for ocean transit.',
            ]
        );
        $s6->items()->delete();
        $s6->items()->createMany([
            ['item_name' => 'Precision Machinery Bearings & Couplings', 'item_code' => 'LCL-MCH-01', 'quantity' => 40, 'weight' => 2600.00, 'volume' => 8.20, 'declared_value' => 42000.00],
            ['item_name' => 'Automotive Spare Parts & Cylinder Gaskets', 'item_code' => 'LCL-AUT-02', 'quantity' => 30, 'weight' => 1900.00, 'volume' => 6.60, 'declared_value' => 31000.00],
        ]);
        $s6->trackingEvents()->delete();
        $s6->trackingEvents()->createMany([
            ['location_id' => $tanjungPriok->id, 'status' => 'Cargo Consolidated at CFS', 'event_time' => Carbon::parse('2026-11-17 14:00:00'), 'description' => 'LCL crates consolidated and palletized at Tanjung Priok CFS warehouse.', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPriok->id, 'status' => 'Container Stuffed & Sealed', 'event_time' => Carbon::parse('2026-11-18 07:30:00'), 'description' => 'VGM weight verified; container stuffed and waiting for vessel berthing.', 'created_by' => $operator?->id],
        ]);

        // Shipment 7: 40ft FCL Container (Delayed: Shanghai -> Jakarta Import)
        $s7 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-2026-007'],
            [
                'customer_id' => $customer->id,
                'carrier_id' => $cmacgm->id,
                'origin_id' => $shanghai->id,
                'destination_id' => $tanjungPriok->id,
                'cargo_type' => '40ft FCL Container',
                'weight' => 20500.00,
                'volume' => 52.00,
                'expected_departure' => Carbon::parse('2026-11-14 07:00:00'),
                'expected_arrival' => Carbon::parse('2026-11-17 18:00:00'),
                'estimated_arrival' => Carbon::parse('2026-11-19 06:00:00'),
                'actual_departure' => Carbon::parse('2026-11-14 09:00:00'),
                'current_status' => 'delayed',
                'is_delayed' => true,
                'delay_hours' => 36,
                'notes' => 'East Asia to Southeast Asia maritime container line - Photovoltaic modules & clean tech.',
            ]
        );
        $s7->items()->delete();
        $s7->items()->createMany([
            ['item_name' => 'Monocrystalline Solar PV Panels 550W', 'item_code' => 'PV-SOL-40F', 'quantity' => 450, 'weight' => 14500.00, 'volume' => 38.00, 'declared_value' => 88000.00],
            ['item_name' => 'Three-Phase Hybrid Solar Inverters 15kW', 'item_code' => 'INV-SOL-40F', 'quantity' => 70, 'weight' => 6000.00, 'volume' => 14.00, 'declared_value' => 62000.00],
        ]);
        $s7->trackingEvents()->delete();
        $s7->trackingEvents()->createMany([
            ['location_id' => $shanghai->id, 'status' => 'Container Loaded onto Vessel', 'event_time' => Carbon::parse('2026-11-14 06:00:00'), 'description' => 'Container loaded at Shanghai Yangshan Deep Water Port on CMA CGM Jacques Saade.', 'created_by' => $operator?->id],
            ['location_id' => $shanghai->id, 'status' => 'Vessel Departed Origin Port', 'event_time' => Carbon::parse('2026-11-14 09:00:00'), 'description' => 'Vessel departed Shanghai en route South China Sea shipping lane.', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPriok->id, 'status' => 'Vessel Berthed at Destination Port', 'event_time' => Carbon::parse('2026-11-17 08:00:00'), 'description' => 'Vessel docked at Jakarta Tanjung Priok JICT Terminal.', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPriok->id, 'status' => 'Customs Inspection Hold', 'event_time' => Carbon::parse('2026-11-17 11:30:00'), 'description' => 'Customs inspection hold issued: physical container verification required.', 'created_by' => $operator?->id],
        ]);
        $s7->exceptions()->delete();
        $s7->exceptions()->create([
            'exception_type' => 'CUSTOMS_HOLD',
            'severity' => 'high',
            'status' => 'OPEN',
            'description' => 'Customs authority requested physical container inspection and SNI certificate matching at Tanjung Priok container yard.',
            'detected_at' => Carbon::parse('2026-11-17 11:30:00'),
            'occurred_at' => Carbon::parse('2026-11-17 11:30:00'),
            'is_resolved' => false,
        ]);

        // Shipment 8: 40ft FCL Container (Delayed: Shanghai -> Los Angeles Trans-Pacific)
        $s8 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-2026-008'],
            [
                'customer_id' => $customer->id,
                'carrier_id' => $evergreen->id,
                'origin_id' => $shanghai->id,
                'destination_id' => $losAngeles->id,
                'cargo_type' => '40ft FCL Container',
                'weight' => 23500.00,
                'volume' => 56.00,
                'expected_departure' => Carbon::parse('2026-11-10 12:00:00'),
                'expected_arrival' => Carbon::parse('2026-11-24 18:00:00'),
                'estimated_arrival' => Carbon::parse('2026-11-26 02:00:00'),
                'actual_departure' => Carbon::parse('2026-11-10 14:00:00'),
                'current_status' => 'delayed',
                'is_delayed' => true,
                'delay_hours' => 32,
                'notes' => 'Trans-Pacific eastbound maritime container service. CBP inspection hold active at Port of LA Pier 400.',
            ]
        );
        $s8->items()->delete();
        $s8->items()->createMany([
            ['item_name' => 'Ultra HD 4K Commercial Displays 32-inch', 'item_code' => 'DISP-4K-32', 'quantity' => 420, 'weight' => 12500.00, 'volume' => 30.00, 'declared_value' => 115000.00],
            ['item_name' => 'High-Density Lithium Energy Storage Packs', 'item_code' => 'ESS-LIO-40F', 'quantity' => 60, 'weight' => 11000.00, 'volume' => 26.00, 'declared_value' => 88000.00],
        ]);
        $s8->trackingEvents()->delete();
        $s8->trackingEvents()->createMany([
            ['location_id' => $shanghai->id, 'status' => 'Container Loaded onto Vessel', 'event_time' => Carbon::parse('2026-11-10 11:00:00'), 'description' => 'Container loaded aboard Ever Given at Shanghai Yangshan Terminal Berth 3.', 'created_by' => $operator?->id],
            ['location_id' => $shanghai->id, 'status' => 'Vessel Departed Origin Port', 'event_time' => Carbon::parse('2026-11-10 14:00:00'), 'description' => 'Vessel departed Shanghai sailing great circle route across North Pacific.', 'created_by' => $operator?->id],
            ['location_id' => $losAngeles->id, 'status' => 'Vessel Berthed at Destination Port', 'event_time' => Carbon::parse('2026-11-24 12:00:00'), 'description' => 'Vessel berthed at APM Terminals Pier 400, Port of Los Angeles.', 'created_by' => $operator?->id],
            ['location_id' => $losAngeles->id, 'status' => 'Customs Hold at Destination Terminal', 'event_time' => Carbon::parse('2026-11-24 15:30:00'), 'description' => 'US Customs and Border Protection (CBP) random intensive examination hold issued.', 'created_by' => $operator?->id],
        ]);
        $s8->exceptions()->delete();
        $s8->exceptions()->create([
            'exception_type' => 'CUSTOMS_HOLD',
            'severity' => 'high',
            'status' => 'OPEN',
            'description' => 'US Customs and Border Protection (CBP) random intensive examination hold at Port of Los Angeles Pier 400 container yard.',
            'detected_at' => Carbon::parse('2026-11-24 15:30:00'),
            'occurred_at' => Carbon::parse('2026-11-24 15:30:00'),
            'is_resolved' => false,
        ]);

        // Shipment 9: 40ft FCL Container (In Transit: Surabaya -> Sydney Oceania Route)
        $s9 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-2026-009'],
            [
                'customer_id' => $customer->id,
                'carrier_id' => $msc->id,
                'origin_id' => $tanjungPerak->id,
                'destination_id' => $sydney->id,
                'cargo_type' => '40ft FCL Container',
                'weight' => 16500.00,
                'volume' => 48.00,
                'expected_departure' => Carbon::parse('2026-11-08 06:00:00'),
                'expected_arrival' => Carbon::parse('2026-11-20 12:00:00'),
                'estimated_arrival' => Carbon::parse('2026-11-20 12:00:00'),
                'actual_departure' => Carbon::parse('2026-11-08 07:30:00'),
                'current_status' => 'in_transit',
                'is_delayed' => false,
                'delay_hours' => 0,
                'notes' => 'Export consignment of certified legal wood furniture to Australia.',
            ]
        );
        $s9->items()->delete();
        $s9->items()->createMany([
            ['item_name' => 'Solid Teak Outdoor Dining Sets (SVLK Certified)', 'item_code' => 'TEAK-DNG-08', 'quantity' => 130, 'weight' => 9500.00, 'volume' => 28.00, 'declared_value' => 58000.00],
            ['item_name' => 'Handcrafted Javanese Architectural Panels', 'item_code' => 'WOOD-SCU-21', 'quantity' => 160, 'weight' => 7000.00, 'volume' => 20.00, 'declared_value' => 42000.00],
        ]);
        $s9->trackingEvents()->delete();
        $s9->trackingEvents()->createMany([
            ['location_id' => $tanjungPerak->id, 'status' => 'Container Loaded onto Vessel', 'event_time' => Carbon::parse('2026-11-08 05:30:00'), 'description' => 'Container loaded aboard MSC Astrid at Tanjung Perak container dock.', 'created_by' => $operator?->id],
            ['location_id' => $tanjungPerak->id, 'status' => 'Vessel Departed Origin Port', 'event_time' => Carbon::parse('2026-11-08 07:30:00'), 'description' => 'Vessel departed Tanjung Perak, Surabaya sailing southbound towards Australia.', 'created_by' => $operator?->id],
            ['location_id' => $sydney->id, 'status' => 'Documentation Resolved', 'event_time' => Carbon::parse('2026-11-12 23:30:00'), 'description' => 'DAFF Australia biosecurity quarantine fumigation batch certificate verified and approved.', 'created_by' => $operator?->id],
            ['location_id' => $sydney->id, 'status' => 'In Transit', 'event_time' => Carbon::parse('2026-11-16 12:00:00'), 'description' => 'Vessel cruising southern ocean corridor approaching Port of Sydney Botany Bay.', 'created_by' => $operator?->id],
        ]);
        $s9->exceptions()->delete();
        $s9->exceptions()->create([
            'exception_type' => 'DOCUMENTATION_ISSUE',
            'severity' => 'medium',
            'status' => 'RESOLVED',
            'description' => 'Australian Department of Agriculture (DAFF) biosecurity treatment certificate amendment required.',
            'detected_at' => Carbon::parse('2026-11-12 09:00:00'),
            'occurred_at' => Carbon::parse('2026-11-12 09:00:00'),
            'is_resolved' => true,
            'resolved_at' => Carbon::parse('2026-11-12 23:30:00'),
            'resolution_notes' => 'Fumigation and heat treatment certificates re-issued with valid batch numbers and approved by DAFF biosecurity clearance.',
        ]);

        // Demo Notifications
        Notification::query()->delete();
        Notification::create([
            'user_id' => $customer->id,
            'shipment_id' => $s2->id,
            'title' => 'Shipment Delay Alert: CT-2026-002',
            'message' => 'Kontainer CT-2026-002 mengalami keterlambatan estimasi 28 jam akibat antrian sandar (port congestion) di Pelabuhan Tanjung Priok.',
            'type' => 'warning',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $customer->id,
            'shipment_id' => $s7->id,
            'title' => 'Customs Hold Alert: CT-2026-007',
            'message' => 'Kontainer 40ft CT-2026-007 tertahan pemeriksaan fisik pabean (Customs Hold) di Terminal Petikemas Tanjung Priok.',
            'type' => 'alert',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $customer->id,
            'shipment_id' => $s1->id,
            'title' => 'Delivery Completed: CT-2026-001',
            'message' => 'Kontainer CT-2026-001 telah berhasil dibongkar dan diserahterimakan ke consignee di Pelabuhan Singapura.',
            'type' => 'success',
            'is_read' => true,
            'read_at' => Carbon::parse('2026-11-14 18:00:00'),
        ]);

        // Demo Audit Logs
        AuditLog::create([
            'user_id' => $operator?->id,
            'action' => 'UPDATE_STATUS',
            'auditable_type' => Shipment::class,
            'auditable_id' => $s2->id,
            'old_values' => ['current_status' => 'in_transit', 'is_delayed' => false],
            'new_values' => ['current_status' => 'delayed', 'is_delayed' => true, 'delay_hours' => 28],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
        ]);

        AuditLog::create([
            'user_id' => $operator?->id,
            'action' => 'RECORD_EXCEPTION',
            'auditable_type' => Shipment::class,
            'auditable_id' => $s7->id,
            'new_values' => ['exception_type' => 'Customs Hold', 'severity' => 'high'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
        ]);
    }
}
