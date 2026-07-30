<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('world_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('excerpt')->nullable();
            $table->json('content')->nullable();
            $table->longText('content_text')->nullable();
            $table->string('visibility')->default('players');
            $table->string('type')->default('other');
            $table->foreignId('parent_location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->json('attributes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['world_id', 'slug']);
            $table->index('parent_location_id');
            $table->index('created_by');
            $table->index('updated_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
