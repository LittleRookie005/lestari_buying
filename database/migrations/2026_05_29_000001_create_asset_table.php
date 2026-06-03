<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset', function (Blueprint $table) {
            $table->bigIncrements('ID');
            $table->string('SW', 20)->unique();                  // AST-00001
            $table->integer('SWOrdinal')->nullable();

            // ── Info Asset ──
            $table->string('AssetName');
            $table->string('Category', 100)->nullable();
            $table->string('ProductChinese')->nullable();
            $table->string('SerialNumber', 100)->nullable();
            $table->text('Description')->nullable();

            // ── Traceability ke SJ ──
            $table->unsignedBigInteger('LinkSJ_ID')->nullable();      // surat_jalan.ID
            $table->unsignedBigInteger('LinkSJI_ID')->nullable();     // surat_jalan_item.ID (baris item)
            $table->string('LinkSJ_SW', 30)->nullable();              // surat_jalan.SW (denormalized)
            $table->string('Supplier')->nullable();

            // ── Perolehan ──
            $table->date('AcquisitionDate')->nullable();
            $table->decimal('AcquisitionCost', 18, 2)->default(0);

            // ── Lokasi ──
            $table->string('Location')->nullable();
            $table->string('Department', 100)->nullable();
            $table->string('AssignedTo')->nullable();

            // ── Status ──
            $table->enum('Condition', ['New','Good','Fair','Poor','Disposed'])->default('New');
            $table->enum('Status', ['Active','InUse','Maintenance','Disposed','Lost'])->default('Active');
            $table->char('Active', 1)->default('A');

            $table->text('Remarks')->nullable();
            $table->string('UserName', 50)->nullable();
            $table->string('UserUpdate', 50)->nullable();
            $table->timestamps();

            $table->index('LinkSJ_ID');
            $table->index('Category');
            $table->index('Status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset');
    }
};
