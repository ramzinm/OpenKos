<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->foreignId('unit_id')
                ->nullable()
                ->after('property_id')
                ->constrained()
                ->restrictOnDelete();

            $table->index(['unit_id', 'expense_date']);
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropIndex(['unit_id', 'expense_date']);
            $table->dropConstrainedForeignId('unit_id');
        });
    }
};