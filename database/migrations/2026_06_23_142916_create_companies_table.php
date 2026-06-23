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
        Schema::create('companies', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name');

            $table->string('website')->nullable();

            $table->string('email')->nullable();

            $table->string('phone')->nullable();

            $table->string('industry')->nullable();

            $table->text('address')->nullable();

            $table->string('city')->nullable();

            $table->string('country')->nullable();

            $table->boolean('is_active')->default(true);

            $table->uuid('created_by');

            $table->uuid('updated_by');

            $table->uuid('deleted_by');

            $table->timestamps();

            $table->softDeletes();

            $table->foreign('created_by')
                ->references('id')
                ->on('users')
            ->cascadeOnDelete();

            $table->foreign('updated_by')
                ->references('id')
                ->on('users')
            ->cascadeOnDelete();

            $table->foreign('deleted_by')
                ->references('id')
                ->on('users')
            ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
