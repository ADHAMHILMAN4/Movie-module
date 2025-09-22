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
        Schema::create('ticket_orders', function (Blueprint $table) {
            $table->uuid('id');
            $table->timestamps();
            $table->string('customer_name');
            $table->uuid('movie_ticket_id');
            $table->foreign('movie_ticket_id')
            ->references('id')->on('movie_tickets')
            ->onDelete('cascade');
            $table->integer('no_of_ticket');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_orders');
    }
};
