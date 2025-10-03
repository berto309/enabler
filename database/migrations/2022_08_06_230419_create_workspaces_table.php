<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('workspaces', function (Blueprint $table) {
            $table->id();
            // $table->uuid('customer_id')->index()->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->index()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('sub')->index()->unique();
            $table->string('domain')->index()->unique()->nullable();
            $table->tinyInteger('status')->default(\Enabler\Domain\Workspace\Enum\WorkspaceStatus::PENDING->value);
            $table->uuid('activation_token')->nullable();
            $table->dateTime('activation_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('workspaces');
    }
};
