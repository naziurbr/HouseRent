<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use App\Models\House;
use App\Models\Floor;
use App\Models\HousePicture;
use App\Models\Booking;
use App\Models\Agreement;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Favorite;
use App\Models\Message;
use App\Models\Maintenance;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Import Hash!

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a specific user for YOU to log in with
        // Using Hash::make() is the "gold standard" to avoid Bcrypt errors
        User::factory()->create([
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'), 
            'address' => 'Test Street 123',
            'role' => 'tenant', // Adding role back since we restored it
        ]);

        // 2. Call your custom currency seeder
        $this->call(CurrencyRateSeeder::class);

        // 3. Seed Admins
        // Ensure AdminFactory ALSO uses Hash::make() inside it!
        Admin::factory()->count(3)->create();

        // 4. Create Specific Test Users
        $testLandlord = User::factory()->create([
            'full_name' => 'Test Landlord',
            'email' => 'landlord@example.com',
            'role' => 'landlord',
            'password' => Hash::make('password123'),
        ]);

        $testTenant = User::factory()->create([
            'full_name' => 'Test Tenant',
            'email' => 'tenant@example.com',
            'role' => 'tenant',
            'password' => Hash::make('password123'),
        ]);

        // 5. Create 20 Random Users
        $users = User::factory(20)->create();

        // --- LEVEL 2: PROPERTY TABLES ---
        $houses = House::factory(15)->create()->each(function ($house) {
            Floor::factory()->count(rand(1, 3))->create(['house_id' => $house->id]);
            HousePicture::factory()->count(4)->create(['house_id' => $house->id]);
        });

        // --- LEVEL 3: TRANSACTIONAL TABLES ---
        $bookings = Booking::factory(10)->create([
            'tenant_id' => $testTenant->id,
        ]);

        Favorite::factory(20)->create();

        // --- LEVEL 4: LEGAL & FINANCIAL ---
        $bookings->where('status', 'completed')->each(function ($booking) {
            $agreement = Agreement::factory()->create(['booking_id' => $booking->id]);
            
            Payment::factory()->count(2)->create(['agreement_id' => $agreement->id]);
            
            Review::factory()->create([
                'booking_id' => $booking->id,
                'house_id' => $booking->house_id,
                'user_id' => $booking->tenant_id,
            ]);
        });

        // --- LEVEL 5: SUPPORT & COMMUNICATION ---
        Message::factory(30)->create();
        Maintenance::factory(5)->create();
    }
}