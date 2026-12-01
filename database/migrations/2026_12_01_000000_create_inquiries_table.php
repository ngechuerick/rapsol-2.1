<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Contact form inquiries: a permanent copy of every message, kept
     * alongside the email so a lead is never lost to a mail problem.
     *
     * The same table is created on cPanel by importing deploy/database.sql
     * in phpMyAdmin; keep the two in step.
     */
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('company', 100)->nullable();
            $table->string('phone', 30)->nullable();
            // The ticked services, joined with commas.
            $table->string('services', 700)->nullable();
            $table->string('budget', 50)->nullable();
            $table->text('message');
            // 1 once the notification email was accepted by the mail server,
            // 0 if sending failed. A 0 means: read this one here.
            $table->boolean('emailed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
