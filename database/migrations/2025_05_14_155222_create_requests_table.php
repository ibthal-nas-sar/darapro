<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestsTable extends Migration
{
    public function up()
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_id')->unique(); // زي DR-2023-042
            $table->string('damage_type'); // سكني، صحي، تعليمي
            $table->string('governorate'); // غزة، خانيونس
            $table->date('submission_date'); // تاريخ التقديم
            $table->string('severity'); // شديد، متوسط، طفيف
            $table->date('evaluation_date')->nullable(); // تاريخ التقييم
            $table->string('status'); // pending, approved, rejected
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('requests');
    }
}
