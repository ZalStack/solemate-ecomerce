<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('analytics', function (Blueprint $table) {
            $table->id();
            $table->string('type')->index();
            $table->string('key')->index();
            $table->json('value')->nullable();
            $table->date('date');
            $table->timestamps();
            $table->unique(['type', 'key', 'date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('analytics');
    }
};
