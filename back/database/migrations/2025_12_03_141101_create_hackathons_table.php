<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('hackathons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('organizer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('type')->nullable();
            $table->boolean('need_sponsor')->default(false);
            $table->enum('sponsor_visibility', ['public','private'])->default('public');
            $table->timestamp('sponsor_listing_expiry')->nullable();
            $table->timestamp('team_deadline')->nullable();
            $table->timestamp('submission_deadline')->nullable();
            $table->timestamp('judging_deadline')->nullable();
            $table->enum('status', ['draft','upcoming','active','closed'])->default('draft');
            $table->unsignedSmallInteger('max_team_size')->default(4);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hackathons');
    }
};
