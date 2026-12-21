<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('bookings')
            ->where('status', 'rejected')
            ->update(['status' => 'refused']);
    }

    public function down(): void
    {
        DB::table('bookings')
            ->where('status', 'refused')
            ->update(['status' => 'rejected']);
    }
};
