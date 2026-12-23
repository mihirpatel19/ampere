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
        Schema::create('lead_followups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_id')->index();
            $table->string('mobile', 11);
            $table->date('lead_date');
            $table->unsignedSmallInteger('day_number')->comment('Days after lead date: 2, 5, 10');
            $table->string('template', 150);
            $table->string('status', 10)->comment('sent, failed');
            $table->string('message_id', 255)->nullable();
            $table->text('error')->nullable();
            $table->timestamps();

            // One message per customer per follow-up day, even if the lead was entered twice
            $table->unique(['mobile', 'lead_date', 'day_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_followups');
    }
};
