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
        Schema::create('master_molds', function (Blueprint $table) {
            $table->id();
            $table->string('mold_code')->unique();
            $table->string('name');
            $table->string('category')->default('Ring');
            $table->string('mold_type')->default('Natural Rubber'); // Natural Rubber, High-Temp Silicone, Cold RTV, Cast Bronze / Metal
            $table->integer('cavity_count')->default(1); // 1 = Single Design, 2+ = Multi-Design
            $table->string('shelf_location')->nullable(); // e.g. Vault Drawer A-04
            $table->string('rubber_hardness')->nullable(); // e.g. Gold Label 38-40 Duro
            $table->decimal('shrinkage_rate', 5, 2)->default(2.50); // % shrinkage
            $table->string('status')->default('active'); // active, in_use, maintenance, archived
            $table->text('notes')->nullable();
            $table->string('image_url')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('production_products', function (Blueprint $table) {
            $table->foreignId('master_mold_id')->nullable()->after('mold_id')->constrained('master_molds')->onDelete('set null');
            $table->string('mold_source')->nullable()->after('master_mold_id'); // 'none', 'existing', 'new'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('production_products', function (Blueprint $table) {
            $table->dropForeign(['master_mold_id']);
            $table->dropColumn(['master_mold_id', 'mold_source']);
        });

        Schema::dropIfExists('master_molds');
    }
};
