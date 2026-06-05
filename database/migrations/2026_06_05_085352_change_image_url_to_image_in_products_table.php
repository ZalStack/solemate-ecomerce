<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            // Check if column exists and rename
            if (Schema::hasColumn('products', 'image_url')) {
                $table->renameColumn('image_url', 'image');
            } elseif (!Schema::hasColumn('products', 'image')) {
                $table->string('image')->nullable()->after('stock');
            }
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'image')) {
                $table->renameColumn('image', 'image_url');
            }
        });
    }
};
