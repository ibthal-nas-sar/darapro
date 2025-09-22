<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\{
    Cemetery,
    Churches,
    DamagedHouses,
    EducationalFacilities,
    EntertainmentSector,
    Facilities,
    HealthFacilities,
    IndustrialFacilities,
    Martyrs,
    MissingPersons,
    Mosques,
    DisplacedPersons
};
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Dompdf\Dompdf;
use Dompdf\Options;
use ArPHP\I18N\Arabic;
use Illuminate\Support\Facades\Response;


class StatisticController extends Controller
{
    public function index()
    {
        return view('statistics');
    }

    public function filter(Request $request)
    {
        $validated = $request->validate([
            'stat_type' => 'nullable|string|in:area,damage',
            'sector_type' => 'nullable|string|in:الخاص,الحكومي',
            'subcategory' => 'nullable|string',
            'extra_subcategory' => 'nullable|string',
            'stat_mode' => 'nullable|string|in:age_group,count'
        ]);

        $data = $this->getStatsData(
            $validated['stat_type'] ?? null,
            $validated['sector_type'] ?? null,
            $validated['subcategory'] ?? null,
            $validated['extra_subcategory'] ?? null,
            $validated['stat_mode'] ?? null
        );

        return response()->json([
            'labels' => array_column($data, 'label'),
            'data' => array_column($data, 'total'),
            'percentages' => array_column($data, 'percentage')
        ]);
    }

    private function getStatsData($statType, $sectorType, $subcategory, $extraSubcategory, $statMode)
{
    try {
        if ($subcategory === 'الإنساني') {
            return $this->getHumanitarianStats($extraSubcategory, $statMode);
        }

        $models = $this->getRelevantModels($sectorType, $subcategory, $extraSubcategory);

        if (empty($models)) {
            Log::warning('No models found for criteria', [
                'sector_type' => $sectorType,
                'subcategory' => $subcategory,
                'extra_subcategory' => $extraSubcategory
            ]);
            return [];
        }

        $stats = [];
        $totalCount = 0;

        foreach ($models as $modelInfo) {
            $model = $modelInfo['model'];
            $areaColumn = $modelInfo['area_col'];
            $damageColumn = $modelInfo['damage_col'];
            $damageValues = $modelInfo['damage_vals'];

            $query = $model::query();

            if ($statType === 'area') {
                // إحصاء حسب المنطقة
                $results = $query->selectRaw("$areaColumn as label, COUNT(*) as total")
                                ->whereNotNull($areaColumn)
                                ->where($areaColumn, '<>', '')
                                ->groupBy($areaColumn)
                                ->get();
            } else {
                // إحصاء حسب نوع الضرر
                $results = $query->selectRaw("$damageColumn as label, COUNT(*) as total")
                                ->whereNotNull($damageColumn)
                                ->where($damageColumn, '<>', '')
                                ->groupBy($damageColumn)
                                ->get();

                // إذا كانت هناك قيم محددة للضرر، نضمن ظهورها جميعاً حتى لو كانت القيمة صفر
                if (!empty($damageValues)) {
                    $existingLabels = $results->pluck('label')->toArray();

                    foreach ($damageValues as $damageValue) {
                        if (!in_array($damageValue, $existingLabels)) {
                            $results->push((object)[
                                'label' => $damageValue,
                                'total' => 0
                            ]);
                        }
                    }
                }
            }

            foreach ($results as $result) {
                if (!empty($result->label)) {
                    $stats[] = [
                        'label' => $result->label,
                        'total' => (int)$result->total,
                        'percentage' => 0
                    ];
                    $totalCount += (int)$result->total;
                }
            }
        }

        // حساب النسب المئوية
        if (!empty($stats) && $totalCount > 0) {
            foreach ($stats as &$stat) {
                $stat['percentage'] = round(($stat['total'] / $totalCount) * 100, 2);
            }
        }

        // ترتيب البيانات حسب العدد (تنازلياً)
        usort($stats, function($a, $b) {
            return $b['total'] - $a['total'];
        });

        return $stats;

    } catch (\Exception $e) {
        Log::error('Error in getStatsData: ' . $e->getMessage());
        return [];
    }
}

    private function getRelevantModels($sectorType, $subcategory, $extraSubcategory = null)
{
    $tables = [
        ['model' => Cemetery::class, 'damage_col' => 'damage_status', 'area_col' => 'governorate', 'damage_vals' => ['تدمير كلي', 'ضرر جزئي']],
        ['model' => Churches::class, 'damage_col' => 'status_ch', 'area_col' => 'governorate', 'damage_vals' => ['تدمير كلي', 'تدمير جزئي']],
        ['model' => DamagedHouses::class, 'damage_col' => 'damage_status', 'area_col' => 'governorate', 'damage_vals' => ['كلي', 'جزئي', 'بليغ']],
        ['model' => EducationalFacilities::class, 'damage_col' => 'damage_status', 'area_col' => 'address', 'damage_vals' => ['تدمير كلي', 'تدمير جزئي']],
        ['model' => EntertainmentSector::class, 'damage_col' => 'status_entertainment', 'area_col' => 'governorate', 'damage_vals' => ['ضرر كلي', 'ضرر جزئي بليغ']],
        ['model' => Facilities::class, 'damage_col' => 'damage_status', 'area_col' => 'governorate', 'damage_vals' => ['تضرر جزئي', 'تضرر بشدة', 'تدمير كلي']],
        ['model' => HealthFacilities::class, 'damage_col' => 'status_health', 'area_col' => 'address', 'damage_vals' => ['تدمير كلي', 'ضرر جزئي', 'خارج الخدمة']],
        ['model' => IndustrialFacilities::class, 'damage_col' => 'type_of_damage', 'area_col' => 'governorate', 'damage_vals' => ['تدمير كامل', 'تدمير جزئي']],
        ['model' => Mosques::class, 'damage_col' => 'status', 'area_col' => 'governorate', 'damage_vals' => ['تدمير كلي', 'تدمير جزئي']],
    ];

    $selectedModels = [];

    if ($sectorType === 'الخاص') {
        switch ($subcategory) {
            case 'الإنساني':
                // سيتم معالجتها في getHumanitarianStats
                break;
            case 'السكني':
                $selectedModels = array_filter($tables, function($table) {
                    return $table['model'] === DamagedHouses::class;
                });
                break;
            case 'الصناعي':
                $selectedModels = array_filter($tables, function($table) {
                    return $table['model'] === IndustrialFacilities::class;
                });
                break;
        }
    } else {
        switch ($subcategory) {
            case 'تعليمي':
                $selectedModels = array_filter($tables, function($table) {
                    return $table['model'] === EducationalFacilities::class;
                });
                break;
            case 'صحي':
                $selectedModels = array_filter($tables, function($table) {
                    return $table['model'] === HealthFacilities::class;
                });
                break;
            case 'ترفيهي':
                $selectedModels = array_filter($tables, function($table) {
                    return $table['model'] === EntertainmentSector::class;
                });
                break;
            case 'ديني':
                switch ($extraSubcategory) {
                    case 'مساجد':
                        $selectedModels = array_filter($tables, function($table) {
                            return $table['model'] === Mosques::class;
                        });
                        break;
                    case 'كنائس':
                        $selectedModels = array_filter($tables, function($table) {
                            return $table['model'] === Churches::class;
                        });
                        break;
                    case 'مقابر':
                        $selectedModels = array_filter($tables, function($table) {
                            return $table['model'] === Cemetery::class;
                        });
                        break;
                    default:
                        // جميع المنشآت الدينية
                        $selectedModels = array_filter($tables, function($table) {
                            return in_array($table['model'], [Mosques::class, Churches::class, Cemetery::class]);
                        });
                }
                break;
            case 'أمني':
                $selectedModels = array_filter($tables, function($table) {
                    return $table['model'] === Facilities::class;
                });
                break;
        }
    }

    return array_values($selectedModels);
}

private function getHumanitarianStats($extraSubcategory, $statMode)
{
    $stats = [];

    try {
        // جلب البيانات مع التحقق من وجودها
        $martyrs = in_array($extraSubcategory, ['الكل', 'شهداء']) ? Martyrs::all() : collect();
        $missing = in_array($extraSubcategory, ['الكل', 'مفقودين']) ? MissingPersons::all() : collect();
        $displaced = in_array($extraSubcategory, ['الكل', 'نازحين']) ? DisplacedPersons::all() : collect();

        // تسجيل عدد السجلات للتحقق
        Log::debug('عدد السجلات المسترجعة', [
            'شهداء' => $martyrs->count(),
            'مفقودين' => $missing->count(),
            'نازحين' => $displaced->count()
        ]);

        // حالة الإحصائية الكلية
        if ($statMode === 'count') {
            if ($martyrs->isNotEmpty()) {
                $stats[] = $this->createStatItem('شهداء', $martyrs->count());
            }
            if ($missing->isNotEmpty()) {
                $stats[] = $this->createStatItem('مفقودين', $missing->count());
            }
            if ($displaced->isNotEmpty()) {
                $stats[] = $this->createStatItem('نازحين', $displaced->count());
            }
        }
        // حالة الفئة العمرية
        elseif ($statMode === 'age_group') {
            if ($martyrs->isNotEmpty()) {
                $stats = array_merge($stats, $this->generateMartyrsAgeStats($martyrs));
            }
            if ($missing->isNotEmpty()) {
                $stats = array_merge($stats, $this->generateMissingAgeStats($missing));
            }
            if ($displaced->isNotEmpty()) {
                $stats = array_merge($stats, $this->generateDisplacedAgeStats($displaced));
            }
        }

    } catch (\Exception $e) {
        Log::error('خطأ في getHumanitarianStats: '.$e->getMessage());
    }

    return $stats;
}

// دالة خاصة بالشهداء (تستخدم birth_date)
private function generateMartyrsAgeStats($records)
{
    return $this->generateAgeStats('شهداء', $records, true);
}

// دالة خاصة بالمفقودين (تستخدم age)
private function generateMissingAgeStats($records)
{
    return $this->generateAgeStats('مفقودين', $records, false);
}

// دالة خاصة بالنازحين (تستخدم birth_date)
private function generateDisplacedAgeStats($records)
{
    return $this->generateAgeStats('نازحين', $records, true);
}

// دالة أساسية لتوليد الإحصائيات العمرية
private function generateAgeStats($prefix, $records, $useBirthDate)
{
    $groups = [
        'رضع (0-2)' => 0,
        'أطفال (3-12)' => 0,
        'مراهقين (13-17)' => 0,
        'شباب (18-35)' => 0,
        'كبار (36-60)' => 0,
        'كبار السن (60+)' => 0
    ];

    foreach ($records as $record) {
        try {
            if ($useBirthDate) {
                // حساب العمر من تاريخ الميلاد
                $age = Carbon::parse($record->birth_date)->age;
            } else {
                // استخدام حقل العمر مباشرة
                $age = (int)$record->age;

                // التحقق من أن العمر رقم صحيح موجب
                if ($age < 0) {
                    Log::warning("قيمة عمر غير صالحة في سجل {$prefix}: {$record->id}");
                    continue;
                }
            }

            // تصنيف العمر
            switch (true) {
                case $age <= 2: $groups['رضع (0-2)']++; break;
                case $age <= 12: $groups['أطفال (3-12)']++; break;
                case $age <= 17: $groups['مراهقين (13-17)']++; break;
                case $age <= 35: $groups['شباب (18-35)']++; break;
                case $age <= 60: $groups['كبار (36-60)']++; break;
                default: $groups['كبار السن (60+)']++;
            }
        } catch (\Exception $e) {
            Log::error("خطأ في معالجة العمر لسجل {$prefix}: {$record->id} - ".$e->getMessage());
            continue;
        }
    }

    return $this->formatAgeStats($prefix, $groups);
}

// تنسيق نتائج الفئات العمرية
private function formatAgeStats($prefix, $groups)
{
    $total = array_sum($groups);
    $result = [];

    foreach ($groups as $label => $count) {
        if ($count > 0) {
            $result[] = [
                'label' => "$prefix - $label",
                'total' => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100, 2) : 0
            ];
        }
    }

    return $result;
}

// دالة مساعدة لإنشاء عنصر إحصائي
private function createStatItem($label, $total)
{
    return [
        'label' => $label,
        'total' => $total,
        'percentage' => 100
    ];
}

// تصدير ل Csv
public function exportCsv(Request $request)
{
    try {
        $validated = $request->validate([
            'stat_type' => 'nullable|string|in:area,damage',
            'sector_type' => 'nullable|string|in:الخاص,الحكومي',
            'subcategory' => 'nullable|string',
            'extra_subcategory' => 'nullable|string',
            'stat_mode' => 'nullable|string|in:age_group,count'
        ]);

        $data = $this->getStatsData(
            $validated['stat_type'] ?? null,
            $validated['sector_type'] ?? null,
            $validated['subcategory'] ?? null,
            $validated['extra_subcategory'] ?? null,
            $validated['stat_mode'] ?? null
        );

        if (empty($data)) {
            return response()->json(['message' => 'لا توجد بيانات متاحة للتصدير'], 404);
        }

        // إنشاء اسم الملف مع جميع التفاصيل
        $fileName = $this->generateFileName($validated);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() use ($data, $validated) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");

            // معلومات التصنيفات
            fputcsv($file, ['معلومات التصنيف', 'القيمة']);
            fputcsv($file, ['نوع الإحصائية', $validated['stat_type'] ?? 'غير محدد']);
            fputcsv($file, ['نوع القطاع', $validated['sector_type'] ?? 'غير محدد']);
            fputcsv($file, ['القسم الفرعي', $validated['subcategory'] ?? 'غير محدد']);
            if (!empty($validated['extra_subcategory'])) {
                fputcsv($file, ['القسم الإضافي', $validated['extra_subcategory']]);
            }
            fputcsv($file, ['']);

            // البيانات
            fputcsv($file, ['التصنيف', 'العدد', 'النسبة']);
            foreach ($data as $row) {
                fputcsv($file, [
                    $row['label'] ?? 'غير محدد',
                    $row['total'] ?? 0,
                    ($row['percentage'] ?? 0) . '%'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);

    } catch (\Exception $e) {
        Log::error('خطأ في التصدير: ' . $e->getMessage());
        return response()->json(['message' => 'حدث خطأ: ' . $e->getMessage()], 500);
    }
}

/*
private function generateFileName($validated)
{
    $parts = ['إحصائيات'];

    if (!empty($validated['stat_type'])) {
        $parts[] = $this->translateStatType($validated['stat_type']);
    }

    if (!empty($validated['subcategory'])) {
        $parts[] = $validated['subcategory'];
    }

    if (!empty($validated['extra_subcategory'])) {
        $parts[] = $validated['extra_subcategory'];
    }

    $parts[] = now()->format('Y-m-d');

    return implode('_', $parts) . '.csv';
}


private function getStatsDataWithTableName($statType, $sectorType, $subcategory, $extraSubcategory, $statMode)
{
    // تحديد اسم الجدول بناءً على نوع الإحصائية
    $tableName = match($statType) {
        'area' => 'المناطق',
        'damage' => 'الأضرار',
        default => 'البيانات_الرئيسية'
    };

    $data = $this->getStatsData($statType, $sectorType, $subcategory, $extraSubcategory, $statMode);

    return [
        'table_name' => $tableName,
        'data' => $data
    ];
}
*/

    /**
 * ترجمة النصوص مع وجود قيمة افتراضية إذا لم توجد ترجمة
 */
/*private function transWithDefault($key, $default, $locale = null)
{
    $translation = trans($key, [], $locale);
    return $translation === $key ? $default : $translation;
}



    /**
     * تصدير البيانات إلى PDF - الحل النهائي لعلامات الاستفهام
     */

  private function generateFileName($validated)
{
    $parts = ['إحصائيات'];

    if (!empty($validated['stat_type'])) {
        $parts[] = $this->translateStatType($validated['stat_type']);
    }

    if (!empty($validated['subcategory'])) {
        $parts[] = $validated['subcategory'];
    }

    if (!empty($validated['extra_subcategory'])) {
        $parts[] = $validated['extra_subcategory'];
    }

    $parts[] = now()->format('Y-m-d');

    return implode('_', $parts) . '.csv';
}


private function getStatsDataWithTableName($statType, $sectorType, $subcategory, $extraSubcategory, $statMode)
{
    // تحديد اسم الجدول بناءً على نوع الإحصائية
    $tableName = match($statType) {
        'area' => 'المناطق',
        'damage' => 'الأضرار',
        default => 'البيانات_الرئيسية'
    };

    $data = $this->getStatsData($statType, $sectorType, $subcategory, $extraSubcategory, $statMode);

    return [
        'table_name' => $tableName,
        'data' => $data
    ];
}


public function generatePDF()
{
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);

    // هنا لو عندك Blade View لازم تحوله لـ HTML
    $html = view('pdf.invoice', ['data' => 'test'])->render();

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    return $dompdf->stream('invoice.pdf');
}


    /**
     * إنشاء المجلدات اللازمة
     */
    private function createNecessaryDirectories()
    {
        $directories = [
            storage_path('fonts'),
            storage_path('app/dompdf/tmp'),
            public_path('fonts')
        ];

        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }
    }


    /**
     * تصدير التقرير كملف PDF
     */
    public function exportPdf(Request $request)
    {
        try {
            $validated = $request->validate([
                'stat_type' => 'nullable|string|in:area,damage',
                'sector_type' => 'nullable|string|in:الخاص,الحكومي',
                'subcategory' => 'nullable|string|max:100',
                'extra_subcategory' => 'nullable|string|max:100',
                'stat_mode' => 'nullable|string|in:age_group,count'
            ]);

            $data = $this->getStatsData(
                $validated['stat_type'] ?? null,
                $validated['sector_type'] ?? null,
                $validated['subcategory'] ?? null,
                $validated['extra_subcategory'] ?? null,
                $validated['stat_mode'] ?? null
            );

            if (empty($data)) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد بيانات متاحة للتصدير'
                ], 404);
            }

            $fileName = $this->generateDetailedFileName($validated);
            $formattedData = $this->formatPdfData($data);
            $filters = $this->prepareFilters($validated);

            $html = $this->generatePdfHtmlWithFixedText(
                'التقرير الإحصائي',
                $formattedData,
                $filters,
                $this->translateStatType($validated['stat_type'] ?? 'عام'),
                now()->format('Y-m-d H:i'),
                $validated
            );

            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true);
            $options->set('defaultFont', 'DejaVu Sans');
            $options->set('isPhpEnabled', true);
            $options->set('isUnicodeEnabled', true);
            $options->set('fontDir', storage_path('fonts'));
            $options->set('fontCache', storage_path('fonts'));
            $options->set('tempDir', storage_path('app/dompdf/tmp'));

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            // إصلاح مشكلة الـ header - استخدام Response::make بدلاً من response()
            $output = $dompdf->output();

            return Response::make($output, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);

        } catch (\Exception $e) {
            Log::error('خطأ في تصدير PDF: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ غير متوقع أثناء التصدير: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * إصلاح النصوص العربية للعرض الصحيح
     */
   /**
 * إصلاح النصوص العربية للعرض الصحيح في PDF
 */
private function fixArabicTextForDisplay($text)
{
    if (!is_string($text) || trim($text) === '') {
        return $text;
    }

    // التأكد من أن النص UTF-8
    if (!mb_check_encoding($text, 'UTF-8')) {
        $text = mb_convert_encoding($text, 'UTF-8', 'auto');
    }

    // استخدام مكتبة ArPHP لمعالجة النصوص العربية
    if (class_exists('ArPHP\I18N\Arabic')) {
        $ar = new \ArPHP\I18N\Arabic('Glyphs');

        // 'rtl' لضمان اتصال الأحرف العربية بشكل صحيح
        // true لتجاهل الأرقام والرموز (حتى لا تنعكس)
        $text = $ar->utf8Glyphs($text, 'rtl');
    }

    // إضافة قناع Unicode BiDi لضمان اتجاه النص عند الطباعة
    $text = "\u{202B}" . $text . "\u{202C}";

    return $text;
}



    /**
     * تنسيق بيانات PDF
     */
    private function formatPdfData($data)
    {
        $total = array_sum(array_column($data, 'total'));

        $headers = ['التصنيف', 'العدد', 'النسبة المئوية'];

        foreach ($headers as &$header) {
            $header = $this->fixArabicTextForDisplay($header);
        }

        $rows = [];
        foreach ($data as $item) {
            $percentage = $total > 0 ? round(($item['total'] / $total) * 100, 2) : 0;

            $label = $item['label'] ?? 'غير محدد';

            $rows[] = [
                $this->fixArabicTextForDisplay($label),
                number_format($item['total'] ?? 0),
                $percentage . '%'
            ];
        }

        return [
            'headers' => $headers,
            'rows' => $rows,
            'total' => $total
        ];
    }

    /**
     * إنشاء HTML للتقرير مع إضافة معلومات القطاع والتصنيفات
     */
private function generatePdfHtmlWithFixedText($title, $data, $filters, $tableName, $exportDate, $validated = [])
{
    $title = $this->fixArabicTextForDisplay($title);
    $tableName = $this->fixArabicTextForDisplay($tableName);

    $sectorInfo = '';
    if (!empty($validated['sector_type'])) {
        $sectorInfo .= '<p>' . $this->fixArabicTextForDisplay($validated['sector_type']) . ' <strong>' . $this->fixArabicTextForDisplay('نوع القطاع:') . '</strong></p>';
    }
    if (!empty($validated['subcategory'])) {
        $sectorInfo .= '<p>' . $this->fixArabicTextForDisplay($validated['subcategory']) . ' <strong>' . $this->fixArabicTextForDisplay('القسم الفرعي:') . '</strong></p>';
    }
    if (!empty($validated['extra_subcategory'])) {
        $sectorInfo .= '<p>' . $this->fixArabicTextForDisplay($validated['extra_subcategory']) . ' <strong>' . $this->fixArabicTextForDisplay('التصنيف الإضافي:') . '</strong></p>';
    }

    $html = '<!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>' . $title . '</title>
        <style>
            @font-face { font-family: "Amiri"; src: url("' . storage_path('fonts/Amiri-Regular.ttf') . '") format("truetype"); }
            body { font-family: "Amiri", DejaVu Sans, sans-serif; direction: rtl; unicode-bidi: bidi-override; font-size: 14px; line-height: 1.6; margin: 0; padding: 20px; color: #333; }
            .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #2B6CB0; padding-bottom: 15px; }
            h1 { color: #2B6CB0; margin: 0 0 10px 0; font-size: 24px; }
            .report-info { background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-right: 4px solid #2B6CB0; direction: rtl; text-align: right; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
            th, td { border: 1px solid #ddd; padding: 10px; text-align: right; direction: rtl; }
            th { background-color: #2B6CB0; color: white; font-weight: bold; }
            tr:nth-child(even) { background-color: #f2f2f2; }
            .total-row { font-weight: bold; background-color: #e6f7ff; }
            .percentage-bar { height: 15px; background: #eee; border-radius: 3px; margin-top: 5px; }
            .percentage-fill { height: 100%; background: #4299E1; border-radius: 3px; }
            .footer { text-align: center; margin-top: 30px; padding-top: 15px; border-top: 1px solid #ddd; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class="header"><h1>' . $title . '</h1></div>
        <div class="report-info">
            <p>' . $exportDate . ' <strong>' . $this->fixArabicTextForDisplay('تم إنشاء التقرير في:') . '</strong></p>
            <p>' . $tableName . ' <strong>' . $this->fixArabicTextForDisplay('نوع التقرير:') . '</strong></p>
            ' . $sectorInfo . '
        </div>

        <table>
            <thead><tr>';

    foreach ($data['headers'] as $header) {
        $html .= '<th>' . $this->fixArabicTextForDisplay($header) . '</th>';
    }
    $html .= '<th>' . $this->fixArabicTextForDisplay('التمثيل البياني') . '</th></tr></thead><tbody>';

    foreach ($data['rows'] as $row) {
        $numericValue = is_numeric($row[1]) ? $row[1] : (float) str_replace([',','%'], '', $row[1]);
        $percentage = $data['total'] > 0 ? ($numericValue / $data['total']) * 100 : 0;

        $html .= '<tr>';
        $html .= '<td>' . $this->fixArabicTextForDisplay($row[0]) . '</td>';
        $html .= '<td>' . $row[1] . '</td>';
        $html .= '<td>' . $row[2] . '</td>';
        $html .= '<td><div class="percentage-bar"><div class="percentage-fill" style="width:' . $percentage . '%"></div></div><small>' . number_format($percentage,1) . '%</small></td>';
        $html .= '</tr>';
    }

    $html .= '<tr class="total-row">';
    $html .= '<td>' . $this->fixArabicTextForDisplay('المجموع') . '</td>';
    $html .= '<td>' . number_format($data['total']) . '</td>';
    $html .= '<td>100%</td>';
    $html .= '<td><div class="percentage-bar"><div class="percentage-fill" style="width:100%"></div></div></td>';
    $html .= '</tr>';

    $html .= '</tbody></table>
        <div class="footer">' . $this->fixArabicTextForDisplay('تم إنشاء هذا التقرير بواسطة DARA - ') . date('Y') . '</div>
    </body></html>';

    return $html;
}


    /**
     * إنشاء اسم ملف تفصيلي مع إضافة معلومات القطاع
     */
    private function generateDetailedFileName($validated)
    {
        $parts = ['report']; // أو "report" بالانجليزية حتى يضمن السلامة في HTTP Header

    if (!empty($validated['stat_type'])) {
        $parts[] = $validated['stat_type'];
    }

    if (!empty($validated['sector_type'])) {
        $parts[] = $validated['sector_type'];
    }

    $parts[] = date('Y-m-d_His');

    // ⚠️ لا تستخدم fixArabicTextForDisplay هنا
    return implode('_', $parts) . '.pdf';


    }

    /**
     * ترجمة نوع الإحصائية
     */
    private function translateStatType($type)
    {
        $translations = [
            'area' => 'المناطق',
            'damage' => 'الأضرار',
            'general' => 'عام'
        ];

        return $translations[$type] ?? $type;
    }

    /**
     * تحضير الفلاتر للعرض
     */
    private function prepareFilters($validated)
    {
        $filters = [];

        if (!empty($validated['stat_type'])) {
            $filters['نوع الإحصائية'] = $this->translateStatType($validated['stat_type']);
        }

        if (!empty($validated['sector_type'])) {
            $filters['نوع القطاع'] = $validated['sector_type'];
        }

        if (!empty($validated['subcategory'])) {
            $filters['القسم الفرعي'] = $validated['subcategory'];
        }

        if (!empty($validated['extra_subcategory'])) {
            $filters['التصنيف الإضافي'] = $validated['extra_subcategory'];
        }

        if (!empty($validated['stat_mode'])) {
            $modeValue = $validated['stat_mode'] == 'count' ? 'العدد الكلي' : 'حسب الفئة العمرية';
            $filters['نمط الإحصائية'] = $modeValue;
        }

        return $filters;
    }







}