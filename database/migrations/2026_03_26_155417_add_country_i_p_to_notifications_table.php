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
        Schema::table('notifications', function (Blueprint $table) {

            $table->ipAddress('countryIP')->nullable();
            $table->string("value1")->nullable();
            $table->string("value2")->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {

               $table->dropColumn('countryIP');
               $table->dropColumn('value1');
               $table->dropColumn('value2');

        });
    }
};
