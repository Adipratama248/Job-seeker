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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role',['HRD','Society']);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('society', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address');
            $table->integer('phone');
            $table->date('date_of_birth');
            $table->enum('gender',['female','male']);
            $table->unsignedBigInteger('user_id')->index();
                $table->foreign('user_id')
                ->references('id')
                ->on("users")
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('portofolio', function(Blueprint $table){
            $table->id();
            $table->string('skill');
            $table->text('description');
            $table->string('file');
            $table->unsignedBigInteger('society_id')->index();
                $table->foreign('society_id')
                ->references('id')
                ->on('society')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        Schema::create('company', function(Blueprint $table){
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->integer('phone');
            $table->text('description');
            $table->unsignedBigInteger('user_id')->index();
                $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        Schema::create('available_position', function(Blueprint $table){
            $table->id();
            $table->string('position_name');
            $table->integer('capacity');
            $table->text('description');
            $table->timestamp('submission_start_date');
            $table->date('submission_end_date');
            $table->unsignedBigInteger('company_id')->index();
                $table->foreign('company_id')
                ->references('id')
                ->on('company')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        Schema::create('position_applied', function(Blueprint $table){
            $table->id();
            $table->text('description');
            $table->unsignedBigInteger('available_position_id')->index();
                $table->foreign('available_position_id')
                ->references('id')
                ->on('available_position')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->unsignedBigInteger('society_id')->index();
                $table->foreign('society_id')
                ->references('id')
                ->on('society')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->timestamp('apply_date');
            $table->enum('status', ['PENDING','ACCEPTED','REJECTED']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('society');
        Schema::dropIfExists('portofolio');
        Schema::dropIfExists('company');
        Schema::dropIfExists('available_position');
        Schema::dropIfExists('position_applied');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
