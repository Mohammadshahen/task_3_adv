<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('id');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('phone')->nullable()->after('email');
            $table->string('avatar_url')->nullable()->after('phone');
            $table->text('bio')->nullable()->after('avatar_url');
            $table->foreignId('city_id')->nullable()->after('email_verified_at')->constrained('cities')->nullOnDelete();
            $table->string('role')->default('freelancer')->after('bio');
            $table->boolean('is_verified')->default(false)->after('role');
            $table->boolean('is_active')->default(true)->after('is_verified');
            $table->decimal('hourly_rate', 10, 2)->nullable()->after('is_active');
            $table->string('api_token', 80)->nullable()->unique()->after('hourly_rate');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['city_id']);
            $table->dropColumn([
                'first_name',
                'last_name',
                'phone',
                'avatar_url',
                'bio',
                'city_id',
                'role',
                'is_verified',
                'is_active',
                'hourly_rate',
                'api_token',
            ]);
        });
    }
};
