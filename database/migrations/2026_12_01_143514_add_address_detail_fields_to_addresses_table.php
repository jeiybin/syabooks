<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('addresses')) {
            return;
        }

        Schema::table('addresses', function (Blueprint $table) {
            if (! Schema::hasColumn('addresses', 'street_name')) {
                $table->string('street_name', 255)->nullable();
            }
            if (! Schema::hasColumn('addresses', 'building_name')) {
                $table->string('building_name', 255)->nullable();
            }
            if (! Schema::hasColumn('addresses', 'house_number')) {
                $table->string('house_number', 20)->nullable();
            }
            if (! Schema::hasColumn('addresses', 'rt')) {
                $table->string('rt', 10)->nullable();
            }
            if (! Schema::hasColumn('addresses', 'rw')) {
                $table->string('rw', 10)->nullable();
            }
            if (! Schema::hasColumn('addresses', 'note')) {
                $table->text('note')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('addresses')) {
            return;
        }

        Schema::table('addresses', function (Blueprint $table) {
            foreach (['street_name', 'building_name', 'house_number', 'rt', 'rw', 'note'] as $column) {
                if (Schema::hasColumn('addresses', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
