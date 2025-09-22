// نقل إنشاء CSV إلى خدمة منفصلة
public function exportCsv(Request $request)
{
try {
$validated = $request->validate([...]); // كما هو

$data = $this->getStatsData(...); // كما هو

if (empty($data)) {
return back()->with('error', 'لا توجد بيانات متاحة للتصدير');
}

$csvExporter = new CsvExporter();
return $csvExporter->export(
fileName: 'إحصائيات_' . now()->format('Ymd_His'),
headers: ['التصنيف', 'العدد', 'النسبة المئوية'],
data: $data,
callback: function($row) {
return [
$row['label'] ?? 'غير محدد',
$row['total'] ?? 0,
($row['percentage'] ?? 0) . '%'
];
}
);

} catch (ValidationException $e) {
return back()->withErrors($e->validator);
} catch (Exception $e) {
Log::error('فشل التصدير: ' . $e->getMessage());
return back()->with('error', 'حدث خطأ أثناء التصدير');
}
}