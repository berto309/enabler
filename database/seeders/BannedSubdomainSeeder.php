<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BannedSubdomainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        \DB::table('banned_subdomains')->insert($this->subdomains([
            'admin',
            'my',
            'super',
            'auth',
            'app',
            'superadmin',
            'super-admin',
            'administrators',
            'administrator',
            'admins',
            'mysql',
            'email',
            'mail',
            'horizon',
            'enabler',
            'public',
            'master',
            'shared',
            'rebase',
            'workspace',
            'route',
            'register',
            'help',
            'becker',
            'default',
            'demo',
            'test',
            'demo-test',
            'database',
            'info',
            'primary',
            'delete',
            'rm-rf',
            'appspace',
            'tenant'
        ]));
    }



    private function subdomains(array $subs): array
    {
        return collect($subs)->map(function ($sub) {
            return [
                'sub' => $sub,
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ];
        })->toArray();
    }
}
