<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Enabler\Domain\Member\Models\Member;
use Enabler\Domain\Customer\Models\Customer;
use Enabler\Domain\Workspace\Models\Workspace;
use Enabler\Domain\Customer\Enums\CustomerStatus;
use Enabler\Domain\Workspace\Enum\WorkspaceStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ExtraWorkspaceSeeder extends Seeder
{
    const CUSTOMERS = 2;
    const WORKSPACES_PER_CUSTOMER = 3;
    const MEMBERS_PER_WORKSPACE = 10;
    const PERSONAL_PASSWORD = 'password';
    const PERSONAL_SUB = 'extra';
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = fake();
        $faker->addProvider(new \Faker\Provider\en_US\Person($faker));
        $faker->addProvider(new \Faker\Provider\en_US\Address($faker));
        $faker->addProvider(new \Faker\Provider\en_US\PhoneNumber($faker));
        $faker->addProvider(new \Faker\Provider\en_US\Company($faker));
        $faker->addProvider(new \Faker\Provider\Lorem($faker));
        $faker->addProvider(new \Faker\Provider\Internet($faker));


        for ($i = 0; $i < self::CUSTOMERS; ++$i) {

            $name = $faker->unique()->name;
            $email = $faker->unique()->safeEmail();

            $customer = Customer::manager()->create([
                'name' => $name,
                'email' => $email,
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

            $member = Member::manager()->create([
                'name' => $customer->name,
                'email' => $faker->unique()->safeEmail(),
                'customer_id' => $customer->id,
                'password' => Hash::make(self::PERSONAL_PASSWORD),
                'created_at' => now(),
                'updated_at' => now(),
            ]);



            for ($j = 0; $j < self::WORKSPACES_PER_CUSTOMER; $j++) {
                // $sub = $j === 1 ? self::PERSONAL_SUB : self::PERSONAL_SUB.'-'.$j;
                $sub = $faker->unique()->slug(0.5);
                $name = ucfirst($sub);

                $workspace = Workspace::manager()->create([
                    'customer_id' => $customer->id,
                    'name' => $name,
                    'sub' => $sub,
                    'status' => WorkspaceStatus::ACTIVE
                ]);

                // Add member to workspace
                \DB::connection('shared')->table('member_workspace')->insert([
                    'member_id' => $member->id,
                    'workspace_id' => $workspace->id,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                //



                $otherMembers = [];
                for ($k = 0; $k < self::MEMBERS_PER_WORKSPACE; ++$k) {

                    $otherMembers[] =  [
                        'name' => $faker->unique()->name,
                        'email' => $faker->unique()->safeEmail,
                        'customer_id'=> $customer->id,
                        'password' => Hash::make(self::PERSONAL_PASSWORD),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    // MemberRepository::factory($member)->attachToWorkspace($workspace->id);
                }

                \DB::connection('shared')->table('members')->insert($otherMembers);

                $count = Member::count();
                $skip = $count - self::MEMBERS_PER_WORKSPACE;

                // if ($k = 1) {

                    $newMembers = Member::all()->skip($skip)->pluck('id')->toArray();
                    // Role::modelFactory()->addWorkspaceRole($this->generateRandomRole(), $workspace->id,  $otherMembers->id);
                    Workspace::manager()->attachMembers(
                        workspace: $workspace,
                        members: $newMembers,
                        additionalData: ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]
                    );


                $code = Artisan::call('migrate:workspaces', [
                    'workspaceID' => (string) $workspace->id,
                    // '--rebase' => true,
                ]);
            }
        }
    }
}
