<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'freelancer'])->default('freelancer')->after('remember_token');
            $table->text('bio')->nullable()->after('role');
            $table->string('phone')->nullable()->after('bio');
            $table->string('location')->nullable()->after('phone');
            $table->decimal('hourly_rate', 10, 2)->nullable()->after('location');
            $table->decimal('day_rate', 10, 2)->nullable()->after('hourly_rate');
            $table->decimal('rating', 3, 2)->nullable()->after('day_rate');
            $table->json('social_links')->nullable()->after('rating');
            $table->json('portfolio_links')->nullable()->after('social_links');
            $table->json('skills')->nullable()->after('portfolio_links');
            $table->boolean('is_active')->default(true)->after('skills');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });

        // Update existing users to have admin role
        DB::table('users')->whereNull('role')->update(['role' => 'admin']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'role',
                'bio',
                'phone',
                'location',
                'hourly_rate',
                'day_rate',
                'rating',
                'social_links',
                'portfolio_links',
                'skills',
                'is_active',
                'last_login_at',
            ]);
        });
    }
};
