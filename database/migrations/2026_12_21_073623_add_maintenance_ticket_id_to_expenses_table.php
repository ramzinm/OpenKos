<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->foreignId('maintenance_ticket_id')
                ->nullable()
                ->unique()
                ->constrained('maintenance_tickets')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropForeign(['maintenance_ticket_id']);
            $table->dropUnique(['maintenance_ticket_id']);
            $table->dropColumn('maintenance_ticket_id');
        });
    }
};
