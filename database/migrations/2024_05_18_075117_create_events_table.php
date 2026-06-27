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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')
                ->constrained('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('id_type')
                ->constrained('types')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('id_planner')
                ->nullable()
                ->constrained('planners')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('num_of_people');
            $table->integer('budget');
            $table->foreignId('id_location')
                ->constrained('locations')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->datetime('time_date');
//            $table->date('date');
            $table->string('detail')
                ->nullable();
            $table->string('type_detail');
            $table->string('reserved');
            $table->dateTime('time_check')
                ->nullable();
            $table->dateTime('date_change')
                ->nullable();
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
        Schema::dropIfExists('events');
    }
};
