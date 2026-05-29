<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateAdminsTable extends AbstractMigration
{
    public function up(): void
    {
        $table = $this->table('admins');
        $table->addColumn('email',    'string', ['limit' => 255])
              ->addColumn('password', 'string', ['limit' => 255])
              ->addTimestamps()
              ->addIndex(['email'], ['unique' => true])
              ->create();
    }

    public function down(): void
    {
        $this->table('admins')->drop()->save();
    }
}
