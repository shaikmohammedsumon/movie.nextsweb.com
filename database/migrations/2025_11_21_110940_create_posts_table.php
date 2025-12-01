<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('title');
            $table->string('category');
            $table->longText('description');

            $table->string('downloadOneTitle')->default('null');
            $table->string('downloadTwoTitle')->default('null');
            $table->string('downloadThreeTitle')->default('null');
            $table->string('downloadFourTitle')->default('null');
            $table->string('downloadFiveTitle')->default('null');
            $table->string('downloadSixTitle')->default('null');
            $table->string('downloadSevenTitle')->default('null');
            $table->string('downloadEightTitle')->default('null');
            $table->string('downloadNineTitle')->default('null');
            $table->string('downloadTenTitle')->default('null');

            $table->string('downloadOne')->default('null');
            $table->string('downloadTwo')->default('null');
            $table->string('downloadThree')->default('null');
            $table->string('downloadFour')->default('null');
            $table->string('downloadFive')->default('null');
            $table->string('downloadSix')->default('null');
            $table->string('downloadSeven')->default('null');
            $table->string('downloadEight')->default('null');
            $table->string('downloadNine')->default('null');
            $table->string('downloadTen')->default('null');
            $table->string('slug');
            $table->string('status')->default('deactive');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
