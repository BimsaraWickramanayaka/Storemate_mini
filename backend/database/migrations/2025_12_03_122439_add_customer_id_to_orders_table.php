<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public $connection = 'tenant';

    public function up(): void
    {
        Schema::table('inventory.orders', function (Blueprint $table) {
            $table->foreignUuid('customer_id')
                  ->after('id')
                  ->constrained('inventory.customers')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('inventory.orders', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });
    }
};