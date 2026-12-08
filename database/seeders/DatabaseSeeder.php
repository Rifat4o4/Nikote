<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\ComplaintStatus;
use App\Enums\ParkingStatus;
use App\Enums\PaymentGatewayEnum;
use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\ParkingPhoto;
use App\Models\ParkingSpace;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Review;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $ownerRole = Role::firstOrCreate(['name' => 'owner']);
        $driverRole = Role::firstOrCreate(['name' => 'driver']);

        $defaultPassword = Hash::make('Demo@1234');

        // 2. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@nikote.com'],
            [
                'name' => 'Nikote System Admin',
                'phone' => '01711000001',
                'password' => $defaultPassword,
                'role' => UserRole::ADMIN,
                'status' => UserStatus::ACTIVE,
            ]
        );
        $admin->syncRoles([$adminRole]);

        // 3. 5 Space Owners
        $owners = [];
        $ownerProfiles = [
            ['name' => 'Kamal Hossain', 'email' => 'owner@nikote.com', 'phone' => '01711000002'],
            ['name' => 'Syeda Farhana', 'email' => 'farhana.owner@nikote.com', 'phone' => '01711000003'],
            ['name' => 'Tareq Rahman', 'email' => 'tareq.owner@nikote.com', 'phone' => '01711000004'],
            ['name' => 'Mahmudul Hasan', 'email' => 'mahmud.owner@nikote.com', 'phone' => '01711000005'],
            ['name' => 'Nusrat Jahan', 'email' => 'nusrat.owner@nikote.com', 'phone' => '01711000006'],
        ];

        foreach ($ownerProfiles as $p) {
            $owner = User::firstOrCreate(
                ['email' => $p['email']],
                [
                    'name' => $p['name'],
                    'phone' => $p['phone'],
                    'password' => $defaultPassword,
                    'role' => UserRole::OWNER,
                    'status' => UserStatus::ACTIVE,
                    'nid_front' => 'nid/demo_front.jpg',
                    'nid_back' => 'nid/demo_back.jpg',
                ]
            );
            $owner->syncRoles([$ownerRole]);
            $owners[] = $owner;
        }

        // 4. 10 Drivers
        $drivers = [];
        $driverProfiles = [
            ['name' => 'MD Rifat Driver', 'email' => 'driver@nikote.com', 'phone' => '01811000001', 'plate' => 'DHA-GA-11-2024', 'type' => 'sedan'],
            ['name' => 'Shakib Al Hasan', 'email' => 'shakib@nikote.com', 'phone' => '01811000002', 'plate' => 'DHA-HA-75-9988', 'type' => 'suv'],
            ['name' => 'Anisur Rahman', 'email' => 'anis@nikote.com', 'phone' => '01811000003', 'plate' => 'DHA-CHA-14-3456', 'type' => 'sedan'],
            ['name' => 'Tanvir Ahmed', 'email' => 'tanvir@nikote.com', 'phone' => '01811000004', 'plate' => 'DHA-GA-22-8765', 'type' => 'sedan'],
            ['name' => 'Sabrina Sultana', 'email' => 'sabrina@nikote.com', 'phone' => '01811000005', 'plate' => 'DHA-BA-09-5432', 'type' => 'bike'],
            ['name' => 'Imran Khan', 'email' => 'imran@nikote.com', 'phone' => '01811000006', 'plate' => 'DHA-KHA-18-4411', 'type' => 'microbus'],
            ['name' => 'Fahim Faisal', 'email' => 'fahim@nikote.com', 'phone' => '01811000007', 'plate' => 'DHA-GA-31-6543', 'type' => 'sedan'],
            ['name' => 'Sadia Islam', 'email' => 'sadia@nikote.com', 'phone' => '01811000008', 'plate' => 'DHA-HA-52-1122', 'type' => 'suv'],
            ['name' => 'Zubair Hossain', 'email' => 'zubair@nikote.com', 'phone' => '01811000009', 'plate' => 'DHA-BA-12-7788', 'type' => 'bike'],
            ['name' => 'Nazmul Huda', 'email' => 'nazmul@nikote.com', 'phone' => '01811000010', 'plate' => 'DHA-GA-45-9012', 'type' => 'sedan'],
        ];

        foreach ($driverProfiles as $d) {
            $driver = User::firstOrCreate(
                ['email' => $d['email']],
                [
                    'name' => $d['name'],
                    'phone' => $d['phone'],
                    'password' => $defaultPassword,
                    'role' => UserRole::DRIVER,
                    'status' => UserStatus::ACTIVE,
                ]
            );
            $driver->syncRoles([$driverRole]);

            Vehicle::firstOrCreate(
                ['plate_no' => $d['plate']],
                [
                    'user_id' => $driver->id,
                    'type' => $d['type'],
                ]
            );

            $drivers[] = $driver;
        }

        // 5. 30 Approved Parking Spaces Across Dhaka with Realistic Coordinates
        $dhakaSpots = [
            // Gulshan 1 & 2
            ['title' => 'Gulshan 1 Apartment Garage', 'address' => 'House 14, Road 11, Gulshan 1', 'area' => 'Gulshan', 'lat' => 23.7925, 'lng' => 90.4078, 'price' => 80, 'day_price' => 700, 'type' => 'sedan', 'rules' => 'Covered parking, 24/7 security guard, CCTV monitored, sedan or SUV.'],
            ['title' => 'Gulshan 2 Lake View Bay', 'address' => 'Plot 42, Road 71, Gulshan 2', 'area' => 'Gulshan', 'lat' => 23.7988, 'lng' => 90.4150, 'price' => 100, 'day_price' => 900, 'type' => 'all', 'rules' => 'Spacious basement slot with automated shutter and guard.'],
            ['title' => 'Shoppers Paradise Parking Gulshan', 'address' => 'Road 132, Gulshan 1 Avenue', 'area' => 'Gulshan', 'lat' => 23.7890, 'lng' => 90.4120, 'price' => 70, 'day_price' => 600, 'type' => 'sedan', 'rules' => 'Close to DCC market, daytime slot, ground floor.'],

            // Banani
            ['title' => 'Banani Block C Covered Parking', 'address' => 'House 56, Road 11, Block C, Banani', 'area' => 'Banani', 'lat' => 23.7937, 'lng' => 90.4042, 'price' => 100, 'day_price' => 850, 'type' => 'sedan', 'rules' => 'Covered slot, wide ramp, 24h guard on duty.'],
            ['title' => 'Banani Block F Open Driveway', 'address' => 'House 12, Road 4, Block F, Banani', 'area' => 'Banani', 'lat' => 23.7885, 'lng' => 90.4011, 'price' => 60, 'day_price' => 500, 'type' => 'all', 'rules' => 'Gated open compound with night illumination.'],
            ['title' => 'Kemal Ataturk Avenue Garage', 'address' => '44 Kemal Ataturk Avenue, Banani', 'area' => 'Banani', 'lat' => 23.7950, 'lng' => 90.4065, 'price' => 90, 'day_price' => 800, 'type' => 'suv', 'rules' => 'SUV friendly, dedicated guard, instant access.'],

            // Dhanmondi
            ['title' => 'Dhanmondi 27 Prime Garage', 'address' => 'House 31, Road 27 (Old), Dhanmondi', 'area' => 'Dhanmondi', 'lat' => 23.7540, 'lng' => 90.3765, 'price' => 70, 'day_price' => 600, 'type' => 'sedan', 'rules' => 'Peaceful residential apartment garage, CCTV security.'],
            ['title' => 'Road 9A Lakeview Slot', 'address' => 'House 18, Road 9A, Dhanmondi', 'area' => 'Dhanmondi', 'lat' => 23.7480, 'lng' => 90.3740, 'price' => 60, 'day_price' => 550, 'type' => 'all', 'rules' => 'Near Dhanmondi Lake, quiet alley, guard assistance.'],
            ['title' => 'Dhanmondi 8/A Ground Floor', 'address' => 'House 88, Road 8/A, Dhanmondi', 'area' => 'Dhanmondi', 'lat' => 23.7450, 'lng' => 90.3780, 'price' => 80, 'day_price' => 700, 'type' => 'sedan', 'rules' => 'Covered shade, sedan and compact cars only.'],

            // Mohakhali & DOHS
            ['title' => 'Mohakhali Wireless Gate Parking', 'address' => 'Wireless Gate, TB Gate Road, Mohakhali', 'area' => 'Mohakhali', 'lat' => 23.7778, 'lng' => 90.4035, 'price' => 60, 'day_price' => 500, 'type' => 'all', 'rules' => 'Close to BRAC University and ICDDR,B.'],
            ['title' => 'Mohakhali DOHS Safe Bay', 'address' => 'Lane 4, House 112, Mohakhali DOHS', 'area' => 'Mohakhali', 'lat' => 23.7820, 'lng' => 90.3950, 'price' => 90, 'day_price' => 800, 'type' => 'sedan', 'rules' => 'Ultra-safe cantonment DOHS zone, 24/7 military gated entry.'],

            // Tejgaon
            ['title' => 'Tejgaon Industrial Area Garage', 'address' => '224 Tejgaon I/A, Near Channel i', 'area' => 'Tejgaon', 'lat' => 23.7660, 'lng' => 90.3980, 'price' => 50, 'day_price' => 450, 'type' => 'all', 'rules' => 'Large compound, high ceiling, microbus and SUV welcome.'],
            ['title' => 'Tejgaon Link Road Commercial Slot', 'address' => 'Gulshan-Tejgaon Link Road', 'area' => 'Tejgaon', 'lat' => 23.7730, 'lng' => 90.4080, 'price' => 80, 'day_price' => 750, 'type' => 'sedan', 'rules' => 'Corporate building basement with security clearance.'],

            // Farmgate
            ['title' => 'Farmgate Indira Road Space', 'address' => '65 Indira Road, Farmgate', 'area' => 'Farmgate', 'lat' => 23.7585, 'lng' => 90.3870, 'price' => 60, 'day_price' => 500, 'type' => 'sedan', 'rules' => '2 minutes walk from Metro Rail station.'],
            ['title' => 'Green Road Doctors Parking', 'address' => '142 Green Road, Near Central Hospital', 'area' => 'Farmgate', 'lat' => 23.7495, 'lng' => 90.3860, 'price' => 70, 'day_price' => 600, 'type' => 'sedan', 'rules' => 'Ideal for patients visiting hospitals, CCTV on site.'],

            // Bashundhara R/A
            ['title' => 'Bashundhara Block D Secure Bay', 'address' => 'Plot 214, Road 7, Block D, Bashundhara R/A', 'area' => 'Bashundhara', 'lat' => 23.8150, 'lng' => 90.4280, 'price' => 60, 'day_price' => 500, 'type' => 'all', 'rules' => 'Wide gated garage, ideal for North South and IUB visitors.'],
            ['title' => 'Bashundhara Block G Driveway', 'address' => 'House 50, Road 18, Block G, Bashundhara', 'area' => 'Bashundhara', 'lat' => 23.8220, 'lng' => 90.4350, 'price' => 50, 'day_price' => 400, 'type' => 'sedan', 'rules' => 'Residential driveway with gate lock.'],

            // Uttara
            ['title' => 'Uttara Sector 3 Metro Slot', 'address' => 'House 22, Road 7, Sector 3, Uttara', 'area' => 'Uttara', 'lat' => 23.8680, 'lng' => 90.3980, 'price' => 70, 'day_price' => 600, 'type' => 'all', 'rules' => 'Next to Uttara North Metro Station, covered garage.'],
            ['title' => 'Uttara Sector 7 Lake View', 'address' => 'House 8, Road 14, Sector 7, Uttara', 'area' => 'Uttara', 'lat' => 23.8740, 'lng' => 90.4010, 'price' => 60, 'day_price' => 500, 'type' => 'sedan', 'rules' => 'Calm neighborhood, 24h caretaker.'],
            ['title' => 'Uttara Sector 11 Airport Road', 'address' => 'House 45, Road 2, Sector 11, Uttara', 'area' => 'Uttara', 'lat' => 23.8820, 'lng' => 90.3920, 'price' => 80, 'day_price' => 700, 'type' => 'all', 'rules' => 'Quick access to Hazrat Shahjalal International Airport.'],

            // Mirpur
            ['title' => 'Mirpur 10 Stadium Parking', 'address' => 'Block C, Section 10, Mirpur', 'area' => 'Mirpur', 'lat' => 23.8070, 'lng' => 90.3685, 'price' => 50, 'day_price' => 450, 'type' => 'all', 'rules' => 'Near Sher-e-Bangla Cricket Stadium and Metro station.'],
            ['title' => 'Mirpur 2 Commerce College Gate', 'address' => 'Section 2, Mirpur', 'area' => 'Mirpur', 'lat' => 23.8030, 'lng' => 90.3620, 'price' => 40, 'day_price' => 350, 'type' => 'bike', 'rules' => 'Motorcycle and small car parking with shade.'],
            ['title' => 'Mirpur DOHS Peace Garage', 'address' => 'Avenue 4, Mirpur DOHS', 'area' => 'Mirpur', 'lat' => 23.8350, 'lng' => 90.3680, 'price' => 80, 'day_price' => 700, 'type' => 'sedan', 'rules' => 'Gated DOHS community, quiet and 100% safe.'],

            // Mohammadpur
            ['title' => 'Mohammadpur Ring Road Bay', 'address' => '24 Ring Road, Mohammadpur', 'area' => 'Mohammadpur', 'lat' => 23.7710, 'lng' => 90.3610, 'price' => 60, 'day_price' => 500, 'type' => 'all', 'rules' => 'Covered apartment bay, wide entrance.'],
            ['title' => 'Iqbal Road Shaded Garage', 'address' => 'House 42, Iqbal Road, Mohammadpur', 'area' => 'Mohammadpur', 'lat' => 23.7620, 'lng' => 90.3660, 'price' => 50, 'day_price' => 450, 'type' => 'sedan', 'rules' => 'CCTV and guard on duty, clean floor.'],

            // Motijheel & Paltan
            ['title' => 'Motijheel Dilkusha Financial Bay', 'address' => '18 Dilkusha C/A, Motijheel', 'area' => 'Motijheel', 'lat' => 23.7290, 'lng' => 90.4180, 'price' => 100, 'day_price' => 900, 'type' => 'sedan', 'rules' => 'Heart of commercial zone, basement parking with badge access.'],
            ['title' => 'Sena Kalyan Bhaban Adjacent Space', 'address' => '195 Motijheel C/A', 'area' => 'Motijheel', 'lat' => 23.7315, 'lng' => 90.4160, 'price' => 90, 'day_price' => 800, 'type' => 'sedan', 'rules' => 'Security personnel 24/7, fire protected.'],
            ['title' => 'Paltan VIP Road Garage', 'address' => '72 Topkhana Road, Paltan', 'area' => 'Paltan', 'lat' => 23.7330, 'lng' => 90.4090, 'price' => 70, 'day_price' => 600, 'type' => 'all', 'rules' => 'Near Press Club and Secretariat, CCTV monitored.'],
            ['title' => 'Bijoy Nagar Tower Parking', 'address' => 'Kakrail-Bijoy Nagar Crossing', 'area' => 'Paltan', 'lat' => 23.7370, 'lng' => 90.4130, 'price' => 80, 'day_price' => 700, 'type' => 'sedan', 'rules' => 'Covered multi-level slot with lift and ramp.'],
            ['title' => 'Kakrail Church Road Garage', 'address' => '32 Circuit House Road, Kakrail', 'area' => 'Paltan', 'lat' => 23.7420, 'lng' => 90.4100, 'price' => 60, 'day_price' => 550, 'type' => 'all', 'rules' => 'Peaceful compound, shaded trees, 24h gate.'],
        ];

        $createdSpaces = [];
        foreach ($dhakaSpots as $index => $spot) {
            $owner = $owners[$index % count($owners)];

            $space = ParkingSpace::firstOrCreate(
                ['title' => $spot['title']],
                [
                    'owner_id' => $owner->id,
                    'address' => $spot['address'],
                    'formatted_address' => $spot['address'] . ', Dhaka, Bangladesh',
                    'place_id' => 'ChIJ_' . Str::random(12),
                    'area' => $spot['area'],
                    'latitude' => $spot['lat'],
                    'longitude' => $spot['lng'],
                    'size' => 'standard',
                    'vehicle_type' => $spot['type'],
                    'price_per_hour' => $spot['price'],
                    'price_per_day' => $spot['day_price'],
                    'rules' => $spot['rules'],
                    'status' => ParkingStatus::APPROVED,
                    'avg_rating' => 4.8,
                ]
            );

            // Photos
            ParkingPhoto::firstOrCreate([
                'parking_space_id' => $space->id,
                'path' => 'images/brand/nikote-hero.jpg',
            ]);

            // Weekly schedule (7 days: 08:00 to 22:00)
            for ($day = 0; $day <= 6; $day++) {
                Schedule::firstOrCreate([
                    'parking_space_id' => $space->id,
                    'day_of_week' => $day,
                ], [
                    'start_time' => '07:00:00',
                    'end_time' => '23:00:00',
                ]);
            }

            $createdSpaces[] = $space;
        }

        // 6. 40 Bookings with Payments, Reviews, and Complaints
        $statuses = [
            BookingStatus::COMPLETED,
            BookingStatus::COMPLETED,
            BookingStatus::COMPLETED,
            BookingStatus::CONFIRMED,
            BookingStatus::ACTIVE,
            BookingStatus::CANCELLED,
            BookingStatus::PENDING,
        ];

        $gateways = [
            PaymentGatewayEnum::MOCK,
            PaymentGatewayEnum::BKASH,
            PaymentGatewayEnum::NAGAD,
            PaymentGatewayEnum::SSLCOMMERZ,
        ];

        for ($i = 0; $i < 40; $i++) {
            $driver = $drivers[$i % count($drivers)];
            $space = $createdSpaces[$i % count($createdSpaces)];
            $status = $statuses[$i % count($statuses)];
            $gateway = $gateways[$i % count($gateways)];

            $vehicle = $driver->vehicles()->first();
            $startAt = now()->subDays(rand(1, 15))->setHour(rand(9, 14))->setMinute(0);
            $endAt = (clone $startAt)->addHours(rand(2, 6));

            if ($status === BookingStatus::CONFIRMED) {
                $startAt = now()->addHours(rand(2, 48));
                $endAt = (clone $startAt)->addHours(rand(2, 5));
            } elseif ($status === BookingStatus::ACTIVE) {
                $startAt = now()->subHour();
                $endAt = now()->addHours(2);
            }

            $hours = max(1, $startAt->diffInHours($endAt));
            $amount = $hours * (float) $space->price_per_hour;
            $commission = round($amount * 0.10, 2);

            $booking = Booking::create([
                'driver_id' => $driver->id,
                'parking_space_id' => $space->id,
                'vehicle_id' => $vehicle?->id,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'status' => $status,
                'amount' => $amount,
                'code' => 'NIK-' . strtoupper(Str::random(8)),
                'hold_expires_at' => $status === BookingStatus::PENDING ? now()->addMinutes(10) : null,
            ]);

            // Create payment for non-pending or paid bookings
            if ($status !== BookingStatus::PENDING) {
                $payStatus = match ($status) {
                    BookingStatus::COMPLETED, BookingStatus::ACTIVE, BookingStatus::CONFIRMED => PaymentStatus::PAID,
                    BookingStatus::CANCELLED => PaymentStatus::REFUNDED,
                    default => PaymentStatus::FAILED,
                };

                $payment = Payment::create([
                    'booking_id' => $booking->id,
                    'gateway' => $gateway,
                    'method' => match ($gateway) {
                        PaymentGatewayEnum::BKASH => 'bkash',
                        PaymentGatewayEnum::NAGAD => 'nagad',
                        PaymentGatewayEnum::SSLCOMMERZ => 'card',
                        PaymentGatewayEnum::MOCK => 'demo_simulated',
                    },
                    'txn_id' => 'TXN-' . strtoupper(Str::random(10)),
                    'gateway_payment_id' => 'GW-' . strtoupper(Str::random(12)),
                    'bank_tran_id' => 'BANK-' . rand(100000, 999999),
                    'amount' => $amount,
                    'commission' => $commission,
                    'currency' => 'BDT',
                    'status' => $payStatus,
                    'paid_at' => $startAt->subMinutes(15),
                    'raw_response' => ['status' => 'SUCCESS', 'gateway' => $gateway->value],
                ]);

                // Create refund record if cancelled & refunded
                if ($status === BookingStatus::CANCELLED) {
                    Refund::create([
                        'payment_id' => $payment->id,
                        'amount' => $amount,
                        'reason' => 'Driver trip cancelled 2 hours prior to start.',
                        'gateway_refund_ref' => 'REF-' . strtoupper(Str::random(8)),
                        'status' => RefundStatus::REFUNDED,
                        'processed_at' => $startAt->subMinutes(5),
                    ]);
                }

                // Create review for completed bookings
                if ($status === BookingStatus::COMPLETED && rand(0, 1) === 1) {
                    $ratings = [4, 5, 5, 4, 5];
                    $comments = [
                        'Very safe and convenient garage! Owner was polite and helpful.',
                        'Great parking in Gulshan. Clean and easy to find with the route ETA.',
                        'Highly recommended! Will definitely use Nikote again next time I visit Dhaka.',
                        'Smooth experience, gated security with 24/7 guard.',
                        'Super easy check-in and bKash payment.',
                    ];

                    Review::create([
                        'booking_id' => $booking->id,
                        'parking_space_id' => $space->id,
                        'driver_id' => $driver->id,
                        'rating' => $ratings[array_rand($ratings)],
                        'comment' => $comments[array_rand($comments)],
                    ]);
                }
            }

            // Create 5 Complaints
            if ($i < 5) {
                Complaint::create([
                    'booking_id' => $booking->id,
                    'raised_by' => $driver->id,
                    'description' => 'Owner gate was closed for 5 minutes before security opened. Please clarify bell instructions.',
                    'status' => $i === 0 ? ComplaintStatus::PENDING : ComplaintStatus::RESOLVED,
                    'resolution' => $i === 0 ? null : 'Owner contacted and instructed building security. Driver was compensated with parking credits.',
                ]);
            }
        }

        AuditLog::log('system.seeded', ['spaces' => count($dhakaSpots), 'bookings' => 40], $admin->id);
    }
}
