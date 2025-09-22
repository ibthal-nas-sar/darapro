<?php

namespace App\Http\Controllers;

use App\Models\DamageReport;
use App\Models\DamageRequest;
use App\Models\Category;
use App\Models\DamagedHouses;
use App\Models\EducationalFacilities;
use App\Models\EntertainmentSector;
use App\Models\Facilities;
use App\Models\HealthFacilities;
use App\Models\IndustrialFacilities;
use App\Models\Martyrs;
use App\Models\DisplacedPersons;
use App\Models\MissingPersons;
use App\Models\Mosques;
use App\Models\Churches;
use App\Models\Cemetery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class DamageReportController extends Controller
{
    protected $notificationController;

    public function __construct(NotificationController $notificationController)
    {
        $this->notificationController = $notificationController;
    }

    /**
     * عرض نموذج إنشاء تقرير ضرر جديد
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $categories = Category::all();
        return view('reports.create', compact('categories'));
    }

    /**
     * تخزين تقرير ضرر جديد في قاعدة البيانات
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
   public function store(Request $request)
    {
        Log::info('Form Data Received', ['data' => $request->all()]);
        Log::info('Damage Report Submission Started', ['data' => $request->except(['_token'])]);

        try {
            // التأكد من تسجيل دخول المستخدم
            if (!auth()->check()) {
                Log::warning('محاولة إرسال تقرير بدون تسجيل دخول');
                return response()->json([
                    'success' => false,
                    'message' => 'يجب تسجيل الدخول أولاً',
                ], 401);
            }

            // التحقق من عدد التقارير لهذا رقم الهوية (حد أقصى 10)
            $idNumber = $request->input('id_number');
            $idNumberCount = DamageReport::where('id_number', $idNumber)->count();

            if ($idNumberCount >= 10) {
                Log::warning('محاولة تسجيل تقرير إضافي بعد الـ10 لنفس رقم الهوية', ['id_number' => $idNumber, 'count' => $idNumberCount]);
                return response()->json([
                    'success' => false,
                    'message' => 'لقد سجلت 10 تقارير بالفعل بهذا رقم الهوية. لا يمكنك تسجيل المزيد. يرجى استخدام رقم هوية آخر إذا لزم الأمر.',
                ], 422);
            }

            // قواعد التحقق الأساسية (أزل إضافة unique هنا، لأن التحقق أعلاه يغطيها)
            $baseRules = [
                'full_name' => 'required|string|max:255',
                'id_number' => 'required|string|size:9',
                'phone_number' => 'required|string|size:9',
                'address' => 'required|string|max:255',
                'category_id' => 'required|integer|exists:categories,category_id',
                'damage_date' => 'sometimes|nullable|date',
                'description_r' => 'sometimes|nullable|string',
                'confirmation' => 'required|accepted',
            ];

            // الحصول على قواعد التحقق الشرطية بناءً على الفئة
            $conditionalRules = $this->getConditionalValidationRules($request);
            $validationRules = array_merge($baseRules, $conditionalRules);

            $validatedData = $request->validate($validationRules, [
                'confirmation.required' => 'يجب تأكيد صحة المعلومات قبل الإرسال',
                'confirmation.accepted' => 'يجب الموافقة على التأكيد',
                'required' => 'حقل :attribute مطلوب',
                'unique' => 'قيمة :attribute مستخدمة مسبقاً أكثر من 10 مرات',
                'in' => 'القيمة المختارة لـ :attribute غير صالحة',
                'size' => 'حقل :attribute يجب أن يحتوي على :size أرقام',
            ]);

            // تعيين معرف القطاع بناءً على الفئة والفئة الفرعية
            $sectorIdMap = [
                'residential' => 9,
                'industrial' => 12,
                'humanitarian' => 16,
                'educational' => 11,
                'health' => 10,
                'recreational' => 13,
                'religious' => 15,
                'security' => 14,
            ];

            $sector_id = null;
            $subcategory = null;
            if ($validatedData['category_id'] == 1) {
                $subcategory = $validatedData['private_subcategory'] ?? null;
                $sector_id = $sectorIdMap[$subcategory] ?? 9; // الافتراضي: سكني
                Log::info('القطاع الخاص', ['subcategory' => $subcategory, 'sector_id' => $sector_id]);
            } elseif ($validatedData['category_id'] == 2) {
                $subcategory = $validatedData['government_subcategory'] ?? null;
                $sector_id = $sectorIdMap[$subcategory] ?? 11; // الافتراضي: تعليمي
                Log::info('القطاع الحكومي', ['subcategory' => $subcategory, 'sector_id' => $sector_id]);
            }

            if (!array_key_exists($subcategory, $sectorIdMap)) {
                Log::warning('تم اختيار فئة فرعية غير صالحة', ['subcategory' => $subcategory, 'category_id' => $validatedData['category_id']]);
                $sector_id = ($validatedData['category_id'] == 1) ? 9 : 11; // الاحتياط
            }

            // إنشاء تقرير الضرر الرئيسي
            $report = DamageReport::create([
                'full_name' => $validatedData['full_name'],
                'id_number' => $validatedData['id_number'],
                'phone_number' => $validatedData['phone_number'],
                'address' => $validatedData['address'],
                'category_id' => $validatedData['category_id'],
                'sector_id' => $sector_id,
                'user_id' => auth()->id(),
                'damage_date' => $validatedData['damage_date'] ?? now(),
                'description_r' => $validatedData['description_r'] ?? null,
            ]);

            // تحديث التقرير لضمان توفر report_id
            $report = $report->fresh();
            if (!$report || !$report->report_id) {
                Log::error('فشل استرجاع معرف التقرير بعد الإنشاء', ['report' => $report]);
                throw new \Exception('فشل استرجاع معرف التقرير');
            }
            Log::info('تم إنشاء تقرير الضرر', ['report_id' => $report->report_id, 'sector_id' => $sector_id]);

            // إنشاء طلب ضرر مرتبط بحالة مبدئية
            $damageRequest = DamageRequest::create([
                'report_id' => $report->report_id,
                'user_id' => auth()->id(),
                'status_id' => 1, // الحالة المبدئية: قيد الانتظار
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            Log::info('تم إنشاء طلب الضرر', ['request_id' => $damageRequest->request_id, 'report_id' => $report->report_id]);

            // معالجة بيانات الفئة الفرعية
            $this->handleSubcategoryData($report->report_id, $request, $validatedData);

            // تسجيل إشعار إرسال التقرير
            $this->notificationController->logRequestStatusChange(
                $damageRequest->request_id,
                1, // الحالة: قيد الانتظار
                auth()->id(),
                'new_report',
                null,
                null,
                $report->report_id
            );

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال التقرير بنجاح! رقم التقرير: ' . $report->report_id,
            ]);

        } catch (ValidationException $e) {
            Log::error('أخطاء التحقق من الصحة', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'يوجد أخطاء في البيانات المدخلة: ' . implode(', ', array_merge(...array_values($e->errors()))),
            ], 422);

        } catch (\Exception $e) {
            Log::error('فشل إرسال التقرير', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ غير متوقع: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * الحصول على قواعد التحقق الشرطية بناءً على الفئة والفئة الفرعية
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    private function getConditionalValidationRules(Request $request)
    {
        $rules = [];
        $categoryId = $request->input('category_id');

        if ($categoryId == 1) { // القطاع الخاص
            $rules['private_subcategory'] = 'required|in:residential,industrial,humanitarian';

            if ($request->input('private_subcategory') == 'residential') {
                $rules += [
                    'person_name' => 'required|string|max:50',
                    'ID_number' => 'required|string|size:9',
                    'residential_governorate' => 'required|string|max:50',
                    'damage_status_hou' => 'required|in:جزئي,كلي,بليغ',
                    'phone_number_res' => 'required|string|size:9',
                ];
            } elseif ($request->input('private_subcategory') == 'industrial') {
                $rules += [
                    'industrial_name' => 'required|string|max:255',
                    'industrial_sector' => 'required|string|max:255',
                    'industrial_governorate' => 'required|string|max:255',
                    'type_of_damage' => 'required|in:تدمير جزئي,ضرر كلي',
                ];
            } elseif ($request->input('private_subcategory') == 'humanitarian') {
                $rules['humanitarian_subcategory'] = 'required|in:martyrs,displaced,missing';

                if ($request->input('humanitarian_subcategory') == 'martyrs') {
                    $rules += [
                        'martyr_id_number' => 'required|string|size:9|unique:martyrs,id_number_martyrs',
                        'martyr_name' => 'required|string|max:255',
                        'martyr_birth_date' => 'required|date',
                        'martyr_gender' => 'required|in:m,f',
                    ];
                } elseif ($request->input('humanitarian_subcategory') == 'displaced') {
                    $rules += [
                        'head_id_number' => 'required|string|size:9',
                        'head_name' => 'required|string|max:255',
                        'relation_to_head' => 'required|string|max:50',
                        'individual_id_number' => 'required|string|size:9',
                        'individual_name' => 'required|string|max:255',
                        'birth_date' => 'required|date',
                        'displaced_age' => 'required|numeric|between:0,999.99',
                        'phone_number_dis' => 'required|string|size:10',

                        'presence_status' => 'required|in:present,absent',
                        'displaced_from' => 'nullable|string|max:50',
                    ];
                } elseif ($request->input('humanitarian_subcategory') == 'missing') {
                    $rules += [
                        'missing_name' => 'required|string|max:50',
                        'date_of_loss' => 'required|date',
                        'age' => 'required|integer|min:0',
                        'place_of_loss' => 'required|string|max:50',
                    ];
                }
            }
        } elseif ($categoryId == 2) { // القطاع الحكومي
            $rules['government_subcategory'] = 'required|in:educational,health,recreational,religious,security';

            if ($request->input('government_subcategory') == 'educational') {
                $rules += [
                    'edu_name' => 'required|string|max:100',
                    'edu_governorate' => 'required|string|max:150',
                    'damage_status_edu' => 'required|in:تدمير جزئي,تدمير كلي',
                    'additional_details' => 'sometimes|nullable|string',
                ];
            } elseif ($request->input('government_subcategory') == 'health') {
                $rules += [
                    'health_name' => 'required|string|max:50',
                    'health_facility_type' => 'sometimes|nullable|string|max:50',
                    'health_governorate' => 'sometimes|nullable|string|max:50',
                    'status_health' => 'sometimes|nullable|string|max:20|in:ضرر جزئي,تدمير كلي,خارج الخدمة',
                ];
            } elseif ($request->input('government_subcategory') == 'recreational') {
                $rules += [
                    'rec_name' => 'required|string|max:100',
                    'facility_type' => 'required|string|max:100',
                    'damage_type' => 'required|in:اقتصادي,اجتماعي,بيئي,ثقافي',
                    'governorate' => 'required|string|max:50',
                    'geo_location' => 'required|string|max:50',
                    'description_entertainment' => 'sometimes|nullable|string',
                    'status_entertainment' => 'required|in:ضرر كلي,ضرر جزئي بليغ',
                ];
            } elseif ($request->input('government_subcategory') == 'religious') {
                $rules['religious_subcategory'] = 'required|in:mosque,church,cemetery';

                if ($request->input('religious_subcategory') == 'mosque') {
                    $rules += [
                        'mosque_name' => 'required|string|max:100',
                        'mosque_governorate' => 'required|string|max:50',
                        'mosque_address' => 'required|string|max:255',
                        'mosque_status' => 'required|in:تدمير كلي,تدمير جزئي',
                        'mosque_area' => 'nullable|numeric|between:0,99999999.99',
                        'mosque_floors' => 'nullable|string|max:50',
                        'mosque_cost' => 'nullable|numeric|between:0,9999999999999.99',
                    ];
                } elseif ($request->input('religious_subcategory') == 'church') {
                    $rules += [
                        'church_name' => 'required|string|max:100',
                        'church_governorate' => 'required|string|max:50',
                        'church_address' => 'required|string|max:200',
                        'church_status' => 'required|in:تدمير كلي,تدمير جزئي',
                        'description_ch' => 'nullable|string',
                        'church_notes' => 'nullable|string',
                    ];
                } elseif ($request->input('religious_subcategory') == 'cemetery') {
                    $rules += [
                        'cemetery_name' => 'required|string|max:100',
                        'cemetery_governorate' => 'required|string|max:50',
                        'cemetery_location_details' => 'nullable|string',
                        'cemetery_damage_status' => 'nullable|in:تدمير كلي,ضرر جزئي',
                    ];
                }
            } elseif ($request->input('government_subcategory') == 'security') {
                $rules += [
                    'Facilities_name' => 'required|string|max:50',
                    'security_governorate' => 'required|string|max:50',
                    'type_Facilities' => 'required|in:بلدية,مركز شرطة',
                    'damage_status' => 'required|in:تضرر جزئي,تضرر بشدة,تدمير كلي',
                ];
            }
        }

        return $rules;
    }

    /**
     * معالجة بيانات الفئة الفرعية بناءً على الفئة والفئة الفرعية
     *
     * @param int $reportId
     * @param \Illuminate\Http\Request $request
     * @param array $validatedData
     * @return void
     */
    private function handleSubcategoryData($reportId, Request $request, array $validatedData)
    {
        $categoryId = $validatedData['category_id'];

        // تعيين حالات منشآت الصحة
        $statusHealthMap = [
            'ضرر جزئي' => 'ضرر جزئي',
            'تدمير كلي' => 'تدمير كلي',
            'خارج الخدمة' => 'خارج الخدمة',
        ];

        if ($categoryId == 1) { // القطاع الخاص
            $subcategory = $validatedData['private_subcategory'];

            if ($subcategory == 'residential') {
                DamagedHouses::create([
                    'person_name' => $validatedData['person_name'],
                    'ID_number' => $validatedData['ID_number'],
                    'phone_number' => $validatedData['phone_number_res'],
                    'governorate' => $validatedData['residential_governorate'],
                    'damage_status' => $validatedData['damage_status_hou'],
                    'damage_report_id' => $reportId,
                ]);
            } elseif ($subcategory == 'industrial') {
                IndustrialFacilities::create([
                    'facility_name' => $validatedData['industrial_name'],
                    'industrial_sector' => $validatedData['industrial_sector'],
                    'governorate' => $validatedData['industrial_governorate'],
                    'type_of_damage' => $validatedData['type_of_damage'],
                    'damage_report_id' => $reportId,
                ]);
            } elseif ($subcategory == 'humanitarian') {
                $humanitarianSubcat = $validatedData['humanitarian_subcategory'];

                if ($humanitarianSubcat == 'martyrs') {
                    Log::info('محاولة إنشاء سجل شهيد', ['data' => $validatedData, 'report_id' => $reportId]);
                    if ($reportId) {
                        $martyr = Martyrs::create([
                            'id_number_martyrs' => $validatedData['martyr_id_number'],
                            'martyrs_name' => $validatedData['martyr_name'],
                            'birth_date' => $validatedData['martyr_birth_date'],
                            'gender' => $validatedData['martyr_gender'],
                            'damage_report_id' => $reportId,
                        ]);
                        Log::info('تم إنشاء سجل شهيد', ['martyr_id' => $martyr->id]);
                    } else {
                        Log::error('فشل إنشاء سجل شهيد: معرف التقرير فارغ', ['report_id' => $reportId]);
                    }
                } elseif ($humanitarianSubcat == 'displaced') {
                    DisplacedPersons::create([
                        'head_id_number' => $validatedData['head_id_number'],
                        'head_name' => $validatedData['head_name'],
                        'relation_to_head' => $validatedData['relation_to_head'],
                        'individual_id_number' => $validatedData['individual_id_number'],
                        'individual_name' => $validatedData['individual_name'],
                        'birth_date' => $validatedData['birth_date'],
                        'age' => $validatedData['displaced_age'],
                        'phone_number' => $validatedData['phone_number_dis'],

                        'presence_status' => $validatedData['presence_status'],
                        'displaced_from' => $validatedData['displaced_from'] ?? null,
                        'damage_report_id' => $reportId,
                    ]);
                } elseif ($humanitarianSubcat == 'missing') {
                    MissingPersons::create([
                        'MissingPersons_name' => $validatedData['missing_name'],
                        'place_of_loss' => $validatedData['place_of_loss'],
                        'age' => $validatedData['age'],
                        'date_of_loss' => $validatedData['date_of_loss'],
                        'damage_report_id' => $reportId,
                        'id_humanitariansector' => $categoryId == 1 ? 3 : null,
                    ]);
                }
            }
        } elseif ($categoryId == 2) { // القطاع الحكومي
            $govSubcategory = $validatedData['government_subcategory'];

            if ($govSubcategory == 'educational') {
                EducationalFacilities::create([
                    'Educational_name' => $validatedData['edu_name'],
                    'address' => $validatedData['edu_governorate'],
                    'damage_status' => $validatedData['damage_status_edu'],
                    'additional_details' => $validatedData['additional_details'] ?? null,
                    'id_subcategory' => 3,
                    'damage_report_id' => $reportId,
                ]);
            } elseif ($govSubcategory == 'health') {
                HealthFacilities::create([
                    'health_facility_name' => $validatedData['health_name'],
                    'health_facility_type' => $validatedData['health_facility_type'] ?? null,
                    'address' => $validatedData['health_governorate'] ?? null,
                    'status_health' => isset($validatedData['status_health']) ? ($statusHealthMap[$validatedData['status_health']] ?? null) : null,
                    'id_subcategory' => 6,
                    'damage_report_id' => $reportId,
                ]);
            } elseif ($govSubcategory == 'recreational') {
                Log::info('إنشاء سجل قطاع الترفيه', ['data' => $validatedData]);
                EntertainmentSector::create([
                    'facility_name' => $validatedData['rec_name'],
                    'facility_type' => $validatedData['facility_type'],
                    'damage_type' => $validatedData['damage_type'],
                    'governorate' => $validatedData['governorate'],
                    'geo_location' => $validatedData['geo_location'],
                    'description_entertainment' => $validatedData['description_entertainment'] ?? null,
                    'status_entertainment' => $validatedData['status_entertainment'],
                    'id_subcategory' => 4,
                    'damage_report_id' => $reportId,
                ]);
            } elseif ($govSubcategory == 'religious') {
                $religiousSubcat = $validatedData['religious_subcategory'];

                if ($religiousSubcat == 'mosque') {
                    Mosques::create([
                        'mosque_name' => $validatedData['mosque_name'],
                        'governorate' => $validatedData['mosque_governorate'],
                        'address' => $validatedData['mosque_address'],
                        'status' => $validatedData['mosque_status'],
                        'area' => $validatedData['mosque_area'] ?? null,
                        'number_of_floors' => $validatedData['mosque_floors'] ?? null,
                        'estimated_cost' => $validatedData['mosque_cost'] ?? null,
                        'damage_report_id' => $reportId,
                    ]);
                } elseif ($religiousSubcat == 'church') {
                    Churches::create([
                        'church_name' => $validatedData['church_name'],
                        'governorate' => $validatedData['church_governorate'],
                        'address' => $validatedData['church_address'],
                        'status_ch' => $validatedData['church_status'],
                        'description_ch' => $validatedData['description_ch'] ?? null,
                        'notes' => $validatedData['church_notes'] ?? null,
                        'damage_report_id' => $reportId,
                    ]);
                } elseif ($religiousSubcat == 'cemetery') {
                    Cemetery::create([
                        'cemetery_name' => $validatedData['cemetery_name'],
                        'governorate' => $validatedData['cemetery_governorate'],
                        'location_details' => $validatedData['cemetery_location_details'] ?? null,
                        'damage_status' => $validatedData['cemetery_damage_status'] ?? null,
                        'category_id' => 2,
                        'id_subcategory' => 1,
                        'damage_report_id' => $reportId,
                    ]);
                }
            } elseif ($govSubcategory == 'security') {
                Facilities::create([
                    'Facilities_name' => $validatedData['Facilities_name'],
                    'governorate' => $validatedData['security_governorate'],
                    'type_Facilities' => $validatedData['type_Facilities'],
                    'damage_status' => $validatedData['damage_status'],
                    'id_subcategory' => 5,
                    'damage_report_id' => $reportId,
                ]);
            }
        }
    }
}
