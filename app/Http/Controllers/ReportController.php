<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\DamageType;
use App\Models\Category;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Martyr;
use App\Models\DisplacedPerson;
use App\Models\MissingPerson;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * عرض قائمة التقارير
     */
    public function index()
{
    $reports = Report::with(['user', 'damageType', 'category', 'media'])
        ->when(request('severity'), fn($q) => $q->where('severity', request('severity')))
        ->when(request('damage_date'), fn($q) => $q->where('damage_date', request('damage_date')))
        ->when(request('user_id'), fn($q) => $q->where('user_id', request('user_id')))
        ->when(request('damage_type_id'), fn($q) => $q->where('damage_type_id', request('damage_type_id')))
        ->when(request('category_id'), fn($q) => $q->where('category_id', request('category_id')))
        ->paginate(6);

    return view('reports.index', compact('reports'));
}
    /**
     * عرض نموذج إضافة تقرير
     */
  public function create()
{
    $damageTypes = DamageType::all();
    $categories = Category::all();
    return view('reports.create', compact('damageTypes', 'categories'));
}

    /**
     * حفظ تقرير جديد
     */
  public function store(Request $request)
    {
        // الكود الحالي لتخزين التقرير
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'id_number' => 'required|digits:9',
            'phone_number' => 'required|digits:9',
            'address' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,category_id',
            'sector_id' => 'required|exists:sectors,sector_id',
            'facility_id' => 'nullable',

        ]);

        $report = new Report($validated);
        $report->user_id = Auth::id();
        $report->save();

        return redirect()->route('reports.success');
    }

    /**
     * عرض تفاصيل تقرير معين
     */
    public function show($id)
    {
        $report = Report::with(['user', 'damageType', 'category', 'media'])->findOrFail($id);
        return view('reports.show', compact('report'));
    }

    public function getSectors($categoryId)
    {
        $sectors = Sector::where('category_id', $categoryId)->get(['sector_id', 'sector_name']);
        return response()->json($sectors);
    }
    /**
     * تحميل ملف PDF للتقرير
     */
    public function download($id)
    {
        $report = Report::findOrFail($id);
        $filePath = storage_path("app/reports/{$report->report_id}.pdf");

        if (!Storage::exists("reports/{$report->report_id}.pdf")) {
            return redirect()->back()->with('error', 'الملف غير موجود.');
        }

        return response()->download($filePath);
    }

    /**
     * تصدير جميع التقارير كـ JSON
     */
    public function export()
    {
        $reports = Report::with(['user', 'damageType', 'category'])->get();
        return response()->json($reports);
    }


    public function getDamageType($damageTypeId)
    {
        $damageType = DamageType::find($damageTypeId);
        return response()->json($damageType);
    }


   public function getFacilities($sectorId)
{
    if ($sectorId == 16) { // Humanitarian sector
        $martyrs = Martyr::select('id_number_martyrs as id', 'martyrs_name as name')->get();
        $displaced = DisplacedPerson::select('id_DisplacedPersons as id', 'individual_name as name')->get();
        $missing = MissingPerson::select('id_MissingPersons as id', 'MissingPersons_name as name')->get();
        $facilities = $martyrs->concat($displaced)->concat($missing);
        return response()->json($facilities->values());
    }
    return response()->json([]);
}
}
