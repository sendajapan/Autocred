<?php

use App\Models\Category;
use App\Models\User;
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
        Schema::create('credentials', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Category::class)->constrained()->cascadeOnDelete();
            $table->string('title'); // e.g., AWS Root Account, Contabo VPS
            $table->string('username')->nullable();
            $table->string('email')->nullable();
            $table->text('password')->nullable();
            $table->text('api_key')->nullable();
            $table->string('url')->nullable();
            $table->text('description')->nullable();
            $table->foreignIdFor(User::class, 'created_by')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->foreignIdFor(User::class, 'updated_by')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credentials');
    }
};
