<?php

namespace App\Http\Controllers;

use App\Models\Sector;
use App\Models\EducationalFacilities;
use App\Models\HealthFacilities;
use App\Models\EntertainmentSector;
use App\Models\Mosques;
use App\Models\Churches;
use App\Models\IndustrialFacilities;
use App\Models\Facility;
use App\Models\DamagedHouses;
use App\Models\Cemetery;


class HomeController extends Controller
{
    public function index()
    {
        $sectors = Sector::with(['facilities', 'subcategory'])->get();
        $educationalFacilities = EducationalFacilities::with('damageReport')->get();
        $healthFacilities = HealthFacilities::with('damageReport')->get();
        $entertainmentSectors = EntertainmentSector::with('damageReport')->get();
        $mosques = Mosques::with('damageReport')->get();
        $churches = Churches::with('damageReport')->get();
        $industrialFacilities = IndustrialFacilities::with('damageReport')->get();
        $facilities = Facility::with(['sector', 'damageReport'])->get();
        $damagedHouses = DamagedHouses::with('damageReport')->get();
        $cemeteries = Cemetery::with(['damageReport', 'category'])->get();


        return view('home', [
            'sectors' => $sectors,
            'educationalFacilities' => $educationalFacilities,
            'healthFacilities' => $healthFacilities,
            'entertainmentSectors' => $entertainmentSectors,
            'mosques' => $mosques,
            'churches' => $churches,
            'industrialFacilities' => $industrialFacilities,
            'facilities' => $facilities,
            'damagedHouses' => $damagedHouses,
            'cemeteries' => $cemeteries,

        ]);
    }
}
