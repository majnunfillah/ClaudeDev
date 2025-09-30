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
        Schema::create('browse_configurations', function (Blueprint $table) {
            $table->id();
            $table->integer('kodebrows')->unique()->comment('Browse code from Delphi system');
            $table->string('name')->comment('Human readable name for this browse type');
            $table->text('sql_query')->comment('SQL query to execute for data retrieval');
            $table->json('columns_config')->comment('Column headers, widths, and display configuration');
            $table->json('search_fields')->nullable()->comment('Fields that can be searched/filtered');
            $table->json('parameters')->nullable()->comment('Additional parameters and configuration');
            $table->boolean('is_active')->default(true)->comment('Whether this browse config is active');
            $table->string('category')->nullable()->comment('Category grouping (valas, gudang, perkiraan, etc.)');
            $table->text('description')->nullable()->comment('Description of what this browse does');
            $table->timestamps();

            $table->index('kodebrows');
            $table->index('category');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('browse_configurations');
    }
};
