<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed default categories (optional, you can move to seeder)
        DB::table('ticket_categories')->insert([
            ['name' => 'General Query', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Technical Support', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Billing', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Account Issues', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_categories');
    }
};