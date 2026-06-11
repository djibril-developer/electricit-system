<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Customer;
use App\Models\Meter;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@powerbill.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'phone' => '+250 788 000 001',
        ]);

        // Create staff user
        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@powerbill.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
            'phone' => '+250 788 000 002',
        ]);

        // Create sample customers with meter readings, bills, and payments
        $customerData = [
            [
                'name' => 'Jean Baptiste Habimana',
                'phone' => '+250 788 100 001',
                'email' => 'habimana@example.com',
                'address' => 'KG 123 St, Kacyiru, Kigali',
                'meter_number' => 'MT-10001',
                'readings' => [
                    ['previous' => 1200, 'current' => 1450],
                    ['previous' => 1450, 'current' => 1680],
                    ['previous' => 1680, 'current' => 1920],
                ],
            ],
            [
                'name' => 'Alice Nyiransabimana',
                'phone' => '+250 788 100 002',
                'email' => 'alice@example.com',
                'address' => 'KN 456 Ave, Nyarugenge, Kigali',
                'meter_number' => 'MT-10002',
                'readings' => [
                    ['previous' => 800, 'current' => 990],
                    ['previous' => 990, 'current' => 1150],
                    ['previous' => 1150, 'current' => 1340],
                ],
            ],
            [
                'name' => 'David Mugisha',
                'phone' => '+250 788 100 003',
                'email' => 'david@example.com',
                'address' => 'KK 789 Blvd, Kimironko, Kigali',
                'meter_number' => 'MT-10003',
                'readings' => [
                    ['previous' => 2100, 'current' => 2380],
                    ['previous' => 2380, 'current' => 2650],
                    ['previous' => 2650, 'current' => 2910],
                ],
            ],
            [
                'name' => 'Marie Uwimana',
                'phone' => '+250 788 100 004',
                'email' => 'marie@example.com',
                'address' => 'KG 321 St, Remera, Kigali',
                'meter_number' => 'MT-10004',
                'readings' => [
                    ['previous' => 450, 'current' => 610],
                    ['previous' => 610, 'current' => 780],
                    ['previous' => 780, 'current' => 950],
                ],
            ],
            [
                'name' => 'Patrick Niyonzima',
                'phone' => '+250 788 100 005',
                'email' => 'patrick@example.com',
                'address' => 'KN 654 Ave, Nyamirambo, Kigali',
                'meter_number' => 'MT-10005',
                'readings' => [
                    ['previous' => 3200, 'current' => 3550],
                    ['previous' => 3550, 'current' => 3890],
                    ['previous' => 3890, 'current' => 4200],
                ],
            ],
        ];

        $pricePerUnit = 150;

        foreach ($customerData as $index => $data) {
            $customer = Customer::create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'address' => $data['address'],
                'meter_number' => $data['meter_number'],
                'status' => 'active',
            ]);

            foreach ($data['readings'] as $i => $reading) {
                $readingDate = now()->subMonths(3 - $i)->startOfMonth();

                $meter = Meter::create([
                    'cust_id' => $customer->cust_id,
                    'previous_reading' => $reading['previous'],
                    'current_reading' => $reading['current'],
                    'units_consumed' => $reading['current'] - $reading['previous'],
                    'reading_date' => $readingDate,
                    'created_by' => $staff->id,
                ]);

                // Create bill for each meter reading
                $unitsUsed = $reading['current'] - $reading['previous'];
                $amount = $unitsUsed * $pricePerUnit;
                $penalty = ($i > 0 && $i % 2 === 0) ? 5000 : 0;

                $bill = Bill::create([
                    'cust_id' => $customer->cust_id,
                    'meter_id' => $meter->meter_id,
                    'units_used' => $unitsUsed,
                    'price_per_unit' => $pricePerUnit,
                    'amount' => $amount,
                    'penalty' => $penalty,
                    'status' => $i === 0 ? 'paid' : ($i === 1 ? 'partial' : 'unpaid'),
                    'bill_date' => $readingDate,
                    'due_date' => $readingDate->copy()->addDays(30),
                ]);

                // Add payments for paid and partial bills
                if ($i === 0) {
                    // Full payment for first bill
                    Payment::create([
                        'bill_id' => $bill->bill_id,
                        'cust_id' => $customer->cust_id,
                        'amount_paid' => $amount + $penalty,
                        'payment_method' => $index % 3 === 0 ? 'mobile' : ($index % 3 === 1 ? 'cash' : 'bank'),
                        'transaction_reference' => 'PAY-' . str_pad($customer->cust_id, 4, '0', STR_PAD_LEFT) . '-' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                        'payment_date' => $readingDate->copy()->addDays(rand(1, 25)),
                        'received_by' => $staff->id,
                    ]);
                } elseif ($i === 1) {
                    // Partial payment for second bill
                    Payment::create([
                        'bill_id' => $bill->bill_id,
                        'cust_id' => $customer->cust_id,
                        'amount_paid' => $amount / 2,
                        'payment_method' => 'mobile',
                        'transaction_reference' => 'PAY-' . str_pad($customer->cust_id, 4, '0', STR_PAD_LEFT) . '-' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                        'payment_date' => $readingDate->copy()->addDays(rand(1, 20)),
                        'received_by' => $admin->id,
                    ]);
                    // Bill was updated to 'partial' in the creation, let's update it here
                    $bill->update(['status' => 'partial']);
                }
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin: admin@powerbill.com / password');
        $this->command->info('Staff: staff@powerbill.com / password');
    }
}
