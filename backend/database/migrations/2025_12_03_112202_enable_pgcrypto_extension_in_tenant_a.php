<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public $connection = 'tenant';

    public function up()
    {
        DB::connection('tenant')->statement('CREATE EXTENSION IF NOT EXISTS "pgcrypto";');
    }

    public function down()
    {
        DB::connection('tenant')->statement('DROP EXTENSION IF EXISTS "pgcrypto";');
    }
};