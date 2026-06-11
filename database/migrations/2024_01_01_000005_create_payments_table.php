<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id('payment_id');
            $table->foreignId('bill_id')->constrained('bills', 'bill_id')->onDelete('cascade');
            $table->foreignId('cust_id')->constrained('customers', 'cust_id')->onDelete('cascade');
            $table->decimal('amount_paid', 12, 2);
            $table->enum('payment_method', ['cash', 'mobile', 'bank'])->default('cash');
            $table->string('transaction_reference')->nullable();
            $table->date('payment_date');
            $table->foreignId('received_by')->constrained('users', 'id');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
