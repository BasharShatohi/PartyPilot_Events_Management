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
        Schema::create('planner_managers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_manager')
                ->constrained('managers')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('id_planner')
                ->constrained('planners')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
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
        Schema::dropIfExists('planner_managers');
    }
};
