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
        Schema::create('case_registrations', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->integer('secretary')->nullable();
            $table->string('all_complainant_id')->nullable();
            $table->string('plaintiff_name');
            $table->string('plaintiff_lawer');
            $table->string('defendant_name');
            $table->string('defendant_lawer');
            $table->string('case_number');
            $table->integer('case_amount')->nullable()->default(0);
            $table->string('complainant');
            $table->string('second_complainant');
            $table->string('third_complainant')->nullable();
            $table->string('four_complainant')->nullable();
            $table->string('five_complainant');
            $table->string('mobile_no');
            $table->string('case_date');
            $table->string('next_date')->nullable();
            $table->string('status')->default("Pending");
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
        Schema::dropIfExists('case_registrations');
    }
};
