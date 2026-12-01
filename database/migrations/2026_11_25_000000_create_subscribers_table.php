<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Newsletter subscribers: one row per email address.
     *
     * The same table is created on cPanel by importing
     * deploy/database.sql in phpMyAdmin; keep the two in step.
     */
    public function up(): void
    {
        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            // Stored in lower case; unique, so an address can only be on the list once.
            $table->string('email', 150)->unique();
            // The page the visitor was on when they signed up.
            $table->string('source_page', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscribers');
    }
};
