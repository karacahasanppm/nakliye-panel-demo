<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate')->unique();
            $table->string('brand_model');
            $table->string('type')->default('cekici'); // cekici, kamyon
            $table->unsignedSmallInteger('model_year')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('base_salary', 12, 2)->default(0);
            $table->date('started_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // musteri, tedarikci
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $table->string('city')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('account_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            // hizmet: müşteriye kesilen taşıma bedeli (alacak artar)
            // tahsilat: müşteriden alınan ödeme (alacak azalır)
            // alim: tedarikçiden alınan mal/hizmet (borç artar)
            // odeme: tedarikçiye yapılan ödeme (borç azalır)
            $table->string('type');
            $table->decimal('amount', 12, 2);
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('finance_entries', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('kind'); // gelir, gider
            $table->string('category');
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('account_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('fuel_entries', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('liters', 10, 2);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total', 12, 2);
            $table->unsignedInteger('odometer_km')->nullable();
            $table->string('station')->nullable();
            $table->timestamps();
        });

        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->decimal('cost', 12, 2);
            $table->unsignedInteger('odometer_km')->nullable();
            $table->string('workshop')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('driver_payments', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('driver_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // maas, prim, avans
            $table->decimal('amount', 12, 2);
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_payments');
        Schema::dropIfExists('maintenance_records');
        Schema::dropIfExists('fuel_entries');
        Schema::dropIfExists('finance_entries');
        Schema::dropIfExists('account_transactions');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('drivers');
        Schema::dropIfExists('vehicles');
    }
};
