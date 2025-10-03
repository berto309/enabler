<?php

namespace Database\Seeders;

use Enabler\Domain\Customer\Enums\CustomerStatus;
use Faker\Provider\Lorem;
use Illuminate\Database\Seeder;
use Faker\Provider\en_US\Person;
use Faker\Provider\en_US\Address;
use Faker\Provider\en_US\Company;
use Faker\Provider\en_GB\Internet;
use Illuminate\Support\Facades\Hash;
use Faker\Provider\en_US\PhoneNumber;
use Illuminate\Support\Facades\Artisan;
use Enabler\Domain\Member\Models\Member;
use Enabler\Domain\Customer\Models\Customer;
use Enabler\Domain\Workspace\Models\Workspace;
use Enabler\Domain\Workspace\Enum\WorkspaceStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PersonalWorkspaceSeeder extends Seeder
{
    public const MEMBERS_PER_WORKSPACE = 10;
    public const WORKSPACES = 2;
    public const PERSONAL_NAME = 'Robert Ntim';
    public const PERSONAL_EMAIL = 'rob@gmail.com';
    public const PERSONAL_PASSWORD = 'password';
    public const PERSONAL_SUB = 'rob';
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = fake();
        $faker->addProvider(new Person($faker));
        $faker->addProvider(new Address($faker));
        $faker->addProvider(new PhoneNumber($faker));
        $faker->addProvider(new Company($faker));
        $faker->addProvider(new Lorem($faker));
        $faker->addProvider(new Internet($faker));

        $customer = Customer::manager()->create([
            'name' => self::PERSONAL_NAME,
            'email' => self::PERSONAL_EMAIL,
            'line1' => $faker->streetAddress,
            'status' => CustomerStatus::PENDING->value,
            'city' => $faker->city,
            'state' => $faker->stateAbbr,
            'postal_code' => $faker->postcode,
            'agreed_to_terms' => true,
            'agreed_to_privacy' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // $code = Artisan::call('migrate:workspaces', [
        //     'customerID' => $customer->id,
        // ]);

        // if ($code === 0) {
            $member = Member::manager()->create([
                'name' => self::PERSONAL_NAME,
                'email' => self::PERSONAL_EMAIL,
                'customer_id' => $customer->id,
                'password' => Hash::make(self::PERSONAL_PASSWORD),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Role::modelFactory()->addAccountOwner($member->id);

            for ($i = 1; $i <= self::WORKSPACES; $i++) {
                $sub = $i === 1 ? self::PERSONAL_SUB : self::PERSONAL_SUB.'-'.$i;

                $workspace = Workspace::manager()->create([
                    'customer_id' => $customer->id,
                    'name' => 'Personal Test Workspace '.$i,
                    'sub' => $sub,
                    'status' => WorkspaceStatus::ACTIVE
                ]);

                \DB::connection('shared')->table('member_workspace')->insert([
                    'member_id' => $member->id,
                    'workspace_id' => $workspace->id,
                    'is_active' => true,
                    'created_at' => now()->toDateTimeString(),
                    'updated_at' => now()->toDateTimeString(),
                ]);

                $otherMembers = [];
                for ($k = 1; $k <= self::MEMBERS_PER_WORKSPACE; $k++) {
                    $otherMembers[] =  [
                        'name' => $faker->unique()->name,
                        'email' => $faker->unique()->safeEmail(),
                        'customer_id' => $customer->id,
                        'password' => Hash::make(self::PERSONAL_PASSWORD),
                        'created_at' => now()->toDateTimeString(),
                        'updated_at' => now()->toDateTimeString(),
                    ];

                }
                \DB::connection('shared')->table('members')->insert($otherMembers);

                if ($k = 1) {
                    $newMembers = Member::all()->skip(1)->take(10)->pluck('id')->toArray();
                    // Role::modelFactory()->addWorkspaceRole($this->generateRandomRole(), $workspace->id,  $otherMembers->id);
                    Workspace::manager()->attachMembers(
                        workspace: $workspace,
                        members: $newMembers,
                        additionalData: ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]
                    );
                }else {
                    $newMembers = Member::all()->skip(11)->pluck('id')->toArray();

                    Workspace::manager()->attachMembers(
                        workspace: $workspace,
                        members: $newMembers,
                        additionalData: ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]
                    );
                }

                $code = Artisan::call('migrate:workspaces', [
                        'workspaceID' =>(string) $workspace->id,
                    ]);
            }



    }
}
