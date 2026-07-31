<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Approval akunting untuk Purchase Order.
 * Alur: Draft -> Waiting Approval -> Approved -> Sent.
 * Kolom Status (existing) menampung nilai baru 'Waiting Approval' & 'Approved';
 * di sini hanya menambah metadata approval.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchaseorder', function (Blueprint $table) {
            // Type: 'Y' = Internal, 'N' = Eksternal (tampilan user tetap Internal/Eksternal).
            $table->char('Type', 1)->nullable()->after('Status');
            $table->string('ApprovedBy', 50)->nullable()->after('Type');
            $table->timestamp('ApprovedAt')->nullable()->after('ApprovedBy');
        });
    }

    public function down(): void
    {
        Schema::table('purchaseorder', function (Blueprint $table) {
            $table->dropColumn(['Type', 'ApprovedBy', 'ApprovedAt']);
        });
    }
};
