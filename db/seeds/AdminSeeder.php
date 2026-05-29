<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class AdminSeeder extends AbstractSeed
{
    /**
     * Seeds a default admin user.
     *
     * IMPORTANT: Change the email and password before deploying to production.
     * You can re-seed with: vendor/bin/phinx seed:run -s AdminSeeder
     */
    public function run(): void
    {
        $data = [
            [
                'email'      => 'admin@example.com',
                'password'   => password_hash('TalibPHP2026!', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->table('admins')->insert($data)->save();
    }
}
