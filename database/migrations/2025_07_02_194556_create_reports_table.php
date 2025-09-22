<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportsTable extends Migration
{
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id('report_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('sector_id')->nullable();
            $table->string('private_subcategory')->nullable();
            $table->string('humanitarian_subcategory')->nullable();
            $table->string('martyr_id_number')->nullable();
            $table->string('martyr_name')->nullable();
            $table->date('martyr_birth_date')->nullable();
            $table->enum('martyr_gender', ['m', 'f'])->nullable();
            $table->string('head_id_number')->nullable();
            $table->string('head_name')->nullable();
            $table->string('relation_to_head')->nullable();
            $table->string('individual_id_number')->nullable();
            $table->string('individual_name')->nullable();
            $table->date('birth_date')->nullable();
            $table->integer('age')->nullable();
            $table->enum('gender', ['m', 'f'])->nullable();
            $table->enum('presence_status', ['internal', 'external'])->nullable();
            $table->string('missing_name')->nullable();
            $table->date('missing_date')->nullable();
            $table->string('place_of_loss')->nullable();
            $table->string('person_name')->nullable();
            $table->string('ID_number')->nullable();
            $table->string('governorate')->nullable();
            $table->enum('damage_status', ['severe', 'partial', 'total'])->nullable();
            $table->string('industrial_name')->nullable();
            $table->string('industrial_sector')->nullable();
            $table->string('industrial_governorate')->nullable();
            $table->enum('type_of_damage', ['severe', 'partial'])->nullable();
            $table->string('edu_name')->nullable();
            $table->string('health_name')->nullable();
            $table->string('health_facility_type')->nullable();
            $table->string('health_governorate')->nullable();
            $table->enum('status_health', ['partial', 'total', 'out_of_service'])->nullable();
            $table->string('rec_name')->nullable();
            $table->string('facility_type')->nullable();
            $table->string('damage_type')->nullable();
            $table->enum('status_entertainment', ['partial', 'total'])->nullable();
            $table->string('religious_subcategory')->nullable();
            $table->string('mosque_name')->nullable();
            $table->string('church_name')->nullable();
            $table->string('description_ch')->nullable();
            $table->string('cemetery_name')->nullable();
            $table->string('cemetery_governorate')->nullable();
            $table->string('cemetery_location_details')->nullable();
            $table->string('Facilities_name')->nullable();
            $table->enum('type_Facilities', ['police', 'municipal'])->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('category_id')->references('category_id')->on('categories')->onDelete('cascade');
            $table->foreign('sector_id')->references('sector_id')->on('sectors')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
}
