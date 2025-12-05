<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public $connection = 'tenant';

    public function up()
    {
        DB::connection('tenant')->statement('CREATE SCHEMA IF NOT EXISTS inventory');
        DB::connection('tenant')->statement('ALTER TABLE products     SET SCHEMA inventory');
        DB::connection('tenant')->statement('ALTER TABLE stocks       SET SCHEMA inventory');
        DB::connection('tenant')->statement('ALTER TABLE orders       SET SCHEMA inventory');
        DB::connection('tenant')->statement('ALTER TABLE order_items SET SCHEMA inventory');
    }

    public function down()
    {
        DB::connection('tenant')->statement('ALTER TABLE inventory.products     SET SCHEMA public');
        DB::connection('tenant')->statement('ALTER TABLE inventory.stocks       SET SCHEMA public');
        DB::connection('tenant')->statement('ALTER TABLE inventory.orders       SET SCHEMA public');
        DB::connection('tenant')->statement('ALTER TABLE inventory.order_items SET SCHEMA public');
    }
};