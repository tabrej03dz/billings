<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Register form me business email optional hai, par column khaali nahi leta tha aur register fail hota tha. */
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Khaali email wali dukaan bann chuki hongi, isliye wapas NOT NULL nahi karte.
    }
};
