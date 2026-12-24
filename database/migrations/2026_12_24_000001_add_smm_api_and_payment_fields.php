<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Bagong table para sa API Suppliers (hal. cheaperboostph.com)
        Schema::create('providers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., CheaperBoostPH
            $table->string('api_url'); // e.g., https://cheaperboostph.com/api/v2
            $table->string('api_key');
            $table->decimal('markup_percent', 5, 2)->default(20.00); // e.g., 20% tubo
            $table->decimal('balance', 12, 2)->default(0.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Dagdag columns sa services table
        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('provider_id')->nullable()->after('category_id')->constrained('providers')->nullOnDelete();
            $table->string('provider_service_id')->nullable()->after('provider_id');
            $table->decimal('original_price', 12, 4)->default(0)->after('description');
        });

        // 3. Dagdag columns sa orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('provider_id')->nullable()->after('service_id')->constrained('providers')->nullOnDelete();
            $table->string('provider_order_id')->nullable()->after('provider_id');
            $table->integer('start_count')->nullable()->after('price');
            $table->integer('remains')->nullable()->after('start_count');
        });

        // 4. Dagdag columns sa payments table para sa GCash / Maya / MariBank / GoTyme
        Schema::table('payments', function (Blueprint $table) {
            $table->string('reference_number')->nullable()->after('method');
            $table->string('proof_image')->nullable()->after('reference_number');
            $table->text('admin_note')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['reference_number', 'proof_image', 'admin_note']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['provider_id']);
            $table->dropColumn(['provider_id', 'provider_order_id', 'start_count', 'remains']);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['provider_id']);
            $table->dropColumn(['provider_id', 'provider_service_id', 'original_price']);
        });

        Schema::dropIfExists('providers');
    }
};
