<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

 class damageReports extends Migration
{
    public function up()
    {
        Schema::table('damage_reports', function (Blueprint $table) {
            $table->string('full_name')->after('user_id')->nullable();
            $table->string('id_number', 9)->after('full_name')->nullable();
            $table->string('phone_number', 9)->after('id_number')->nullable();
            $table->string('address')->after('phone_number')->nullable();
            $table->string('private_subcategory')->after('category_id')->nullable();
            $table->string('humanitarian_subcategory')->after('private_subcategory')->nullable();
            $table->string('martyr_id_number', 9)->after('humanitarian_subcategory')->nullable();
            $table->string('martyr_name')->after('martyr_id_number')->nullable();
            $table->date('martyr_birth_date')->after('martyr_name')->nullable();
            $table->enum('martyr_gender', ['m', 'f'])->after('martyr_birth_date')->nullable();
            $table->string('head_id_number', 9)->after('martyr_gender')->nullable();
            $table->string('head_name')->after('head_id_number')->nullable();
            $table->string('relation_to_head')->after('head_name')->nullable();
            $table->string('individual_id_number', 9)->after('relation_to_head')->nullable();
            $table->string('individual_name')->after('individual_id_number')->nullable();
            $table->date('birth_date')->after('individual_name')->nullable();
            $table->integer('age')->after('birth_date')->nullable();
            $table->enum('gender', ['m', 'f'])->after('age')->nullable();
            $table->enum('presence_status', ['internal', 'external'])->after('gender')->nullable();
            $table->string('missing_name')->after('presence_status')->nullable();
            $table->date('missing_date')->after('missing_name')->nullable();
            $table->string('place_of_loss')->after('missing_date')->nullable();
            $table->string('person_name')->after('place_of_loss')->nullable();
            $table->string('ID_number', 9)->after('person_name')->nullable();
            $table->string('governorate')->after('ID_number')->nullable();
            $table->enum('damage_status', ['severe', 'partial', 'total'])->after('governorate')->nullable();
            $table->string('industrial_name')->after('damage_status')->nullable();
            $table->string('industrial_sector')->after('industrial_name')->nullable();
            $table->string('industrial_governorate')->after('industrial_sector')->nullable();
            $table->enum('type_of_damage', ['severe', 'partial'])->after('industrial_governorate')->nullable();
            $table->string('government_subcategory')->after('type_of_damage')->nullable();
            $table->string('edu_name')->after('government_subcategory')->nullable();
            $table->string('health_name')->after('edu_name')->nullable();
            $table->string('health_facility_type')->after('health_name')->nullable();
            $table->string('health_governorate')->after('health_facility_type')->nullable();
            $table->enum('status_health', ['partial', 'total', 'out_of_service'])->after('health_governorate')->nullable();
            $table->string('rec_name')->after('status_health')->nullable();
            $table->string('facility_type')->after('rec_name')->nullable();
            $table->string('damage_type')->after('facility_type')->nullable();
            $table->enum('status_entertainment', ['partial', 'total'])->after('damage_type')->nullable();
            $table->string('religious_subcategory')->after('status_entertainment')->nullable();
            $table->string('mosque_name')->after('religious_subcategory')->nullable();
            $table->string('church_name')->after('mosque_name')->nullable();
            $table->string('description_ch')->after('church_name')->nullable();
            $table->string('notes')->after('description_ch')->nullable();
            $table->string('cemetery_name')->after('notes')->nullable();
            $table->string('cemetery_governorate')->after('cemetery_name')->nullable();
            $table->string('cemetery_location_details')->after('cemetery_governorate')->nullable();
            $table->string('Facilities_name')->after('cemetery_location_details')->nullable();
            $table->string('type_Facilities')->after('Facilities_name')->nullable();
            $table->text('additional_notes')->after('type_Facilities')->nullable();
            $table->boolean('confirmation')->after('additional_notes')->default(false);
            $table->json('damage_images')->nullable()->after('confirmation');
            $table->json('supporting_documents')->nullable()->after('damage_images');
        });
    }

    public function down()
    {
        Schema::table('damage_reports', function (Blueprint $table) {
            $table->dropColumn([
                'full_name', 'id_number', 'phone_number', 'address', 'private_subcategory',
                'humanitarian_subcategory', 'martyr_id_number', 'martyr_name', 'martyr_birth_date',
                'martyr_gender', 'head_id_number', 'head_name', 'relation_to_head', 'individual_id_number',
                'individual_name', 'birth_date', 'age', 'gender', 'presence_status', 'missing_name',
                'missing_date', 'place_of_loss', 'person_name', 'ID_number', 'governorate', 'damage_status',
                'industrial_name', 'industrial_sector', 'industrial_governorate', 'type_of_damage',
                'government_subcategory', 'edu_name', 'health_name', 'health_facility_type',
                'health_governorate', 'status_health', 'rec_name', 'facility_type', 'damage_type',
                'status_entertainment', 'religious_subcategory', 'mosque_name', 'church_name',
                'description_ch', 'notes', 'cemetery_name', 'cemetery_governorate',
                'cemetery_location_details', 'Facilities_name', 'type_Facilities', 'additional_notes',
                'confirmation', 'damage_images', 'supporting_documents'
            ]);
        });
    }
};
