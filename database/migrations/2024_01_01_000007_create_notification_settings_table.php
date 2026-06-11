<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cust_id')->constrained('customers', 'cust_id')->onDelete('cascade');
            $table->boolean('email_enabled')->default(true);
            $table->boolean('sms_enabled')->default(false);
            $table->boolean('bill_reminder')->default(true);
            $table->boolean('payment_receipt')->default(true);
            $table->boolean('due_date_alert')->default(true);
            $table->integer('reminder_days_before')->default(7);
            $table->timestamps();
        });

        Schema::create('sent_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cust_id')->nullable()->constrained('customers', 'cust_id')->nullOnDelete();
            $table->foreignId('bill_id')->nullable()->constrained('bills', 'bill_id')->nullOnDelete();
            $table->string('type'); // email, sms
            $table->string('subject');
            $table->text('message');
            $table->string('recipient');
            $table->string('status')->default('sent'); // sent, failed
            $table->string('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sent_notifications');
        Schema::dropIfExists('notification_settings');
    }
};
