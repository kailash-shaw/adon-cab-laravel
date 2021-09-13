<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCampaignImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('campaign_images', function (Blueprint $table) {
            $table->id();
            $table->integer('campaign_id')->unsigned()->nullable()->default(12);
            $table->integer('user_id')->unsigned()->nullable()->default(12);
            $table->string('name', 100)->nullable()->default('text');
            $table->string('extension', 10)->nullable()->default('text');
            $table->string('path', 191)->nullable()->default('text');
            $table->string('location', 191)->nullable()->default('text');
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
        Schema::dropIfExists('campaign_images');
    }
}
