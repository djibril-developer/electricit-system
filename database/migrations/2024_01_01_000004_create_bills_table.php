<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id('bill_id');
            $table->foreignId('cust_id')->constrained('customers', 'cust_id')->onDelete('cascade');
            $table->foreignId('meter_id')->constrained('meters', 'meter_id')->onDelete('cascade');
            $table->decimal('units_used', 12, 2);
            $table->decimal('price_per_unit', 10, 2);
            $table->decimal('amount', 12, 2);
            $table->decimal('penalty', 10, 2)->default(0);
            $table->enum('status', ['paid', 'unpaid', 'partial'])->default('unpaid');
            $table->date('bill_date');
            $table->date('due_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bills');
    }
};
