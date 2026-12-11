<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('configurations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('cle', 100)->unique();
            $table->text('valeur');
            $table->string('type', 50)->default('string');
            $table->string('groupe', 50)->default('general');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->index('cle');
            $table->index('groupe');
        });
    }

    public function down()
    {
        Schema::dropIfExists('configurations');
    }
};