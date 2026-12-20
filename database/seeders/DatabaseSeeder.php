<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\BloodBank;
use App\Models\BloodRequest;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Inventory;
use App\Models\Notification;
use App\Models\RequestResponse;
use App\Models\User;
use Database\Factories\BadgeFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Fixed test accounts for each role
        User::factory()->admin()->create([
            'full_name' => 'Admin User',
            'email' => 'admin@bloodlink.test',
            'city' => 'Karachi',
            'password' => 'admin@123',
        ]);

        $demoDonorUser = User::factory()->donor()->create([
            'full_name' => 'Ali Raza',
            'email' => 'donor@bloodlink.test',
            'city' => 'Karachi',
            'password' => 'donor@123',
        ]);
        $demoDonor = Donor::factory()->eligible()->create([
            'user_id' => $demoDonorUser->id,
            'blood_group' => 'O+',
        ]);

        $demoRecipient = User::factory()->recipient()->create([
            'full_name' => 'Sara Khan',
            'email' => 'recipient@bloodlink.test',
            'city' => 'Karachi',
            'password' => 'recipient@123',
        ]);

        $demoBankUser = User::factory()->bloodBank()->create([
            'full_name' => 'City Blood Bank Admin',
            'email' => 'bank@bloodlink.test',
            'city' => 'Karachi',
            'password' => 'bank@123',
        ]);
        $demoBank = BloodBank::factory()->create([
            'user_id' => $demoBankUser->id,
            'name' => 'City Blood Bank',
            'city' => 'Karachi',
            'is_verified' => true,
        ]);

        // 2. Random donors (20 users + donor profiles)
        $donors = Donor::factory()->count(20)->create();
        $donors->push($demoDonor);

        // 3. Random recipients (10 users)
        $recipients = User::factory()->recipient()->count(10)->create();
        $recipients->push($demoRecipient);

        // 4. Random blood banks (5 banks + inventory for every blood group)
        $bloodBanks = BloodBank::factory()->count(5)->create();
        $bloodBanks->push($demoBank);

        foreach ($bloodBanks as $bank) {
            foreach (Donor::BLOOD_GROUPS as $group) {
                Inventory::factory()->create([
                    'blood_bank_id' => $bank->id,
                    'blood_group' => $group,
                ]);
            }
        }

        // 5. Random emergency blood requests (15 requests)
        $requests = BloodRequest::factory()
            ->count(15)
            ->recycle($recipients)
            ->create();

        // 6. Random request responses (unique donor per request)
        foreach ($requests as $request) {
            $respondingDonors = $donors->random(rand(1, 4));
            foreach ($respondingDonors as $donor) {
                RequestResponse::factory()->create([
                    'request_id' => $request->id,
                    'donor_id' => $donor->id,
                ]);
            }
        }

        // 7. Random donation history (25 donations: mix of request-linked and walk-ins)
        foreach (range(1, 25) as $i) {
            $donor = $donors->random();
            Donation::factory()->create([
                'donor_id' => $donor->id,
                'request_id' => fake()->boolean(60) ? $requests->random()->id : null,
            ]);
        }

        // 8. Random badges for donors (1 to 3 unique badges for ~12 donors)
        foreach ($donors->random(12) as $donor) {
            $selectedBadges = fake()->randomElements(BadgeFactory::BADGE_TYPES, rand(1, 3));
            foreach ($selectedBadges as $badgeType) {
                Badge::factory()->create([
                    'donor_id' => $donor->id,
                    'badge_type' => $badgeType,
                ]);
            }
        }

        // 9. Random notifications (30 alerts linked to donor users and blood requests)
        $donorUsers = $donors->map->user;
        foreach (range(1, 30) as $i) {
            Notification::factory()->create([
                'user_id' => $donorUsers->random()->id,
                'request_id' => fake()->boolean(80) ? $requests->random()->id : null,
            ]);
        }
    }
}
