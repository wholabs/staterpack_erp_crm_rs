<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bill_items', function (Blueprint $table) {
            $table->string('billable_type')->nullable()->change();
            $table->unsignedBigInteger('billable_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('bill_items', function (Blueprint $table) {
            $table->string('billable_type')->nullable(false)->change();
            $table->unsignedBigInteger('billable_id')->nullable(false)->change();
        });
    }
};
