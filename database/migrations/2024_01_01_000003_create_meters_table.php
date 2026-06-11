<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('meters', function (Blueprint $table) {
            $table->id('meter_id');
            $table->foreignId('cust_id')->constrained('customers', 'cust_id')->onDelete('cascade');
            $table->decimal('previous_reading', 12, 2)->default(0);
            $table->decimal('current_reading', 12, 2);
            $table->decimal('units_consumed', 12, 2)->default(0);
            $table->date('reading_date');
            $table->foreignId('created_by')->constrained('users', 'id');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('meters');
    }
};
