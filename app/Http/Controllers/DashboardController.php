<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Report;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * عرض لوحة تحكم المستخدم العادي
     */
    public function userDashboard()
    {
        $user = Auth::user();
        return view('dashboard.user', compact('user'));
    }

    /**
     * عرض لوحة تحكم الأدمن مع خيارات البحث والفرز
     */
    public function adminDashboard(Request $request)
    {
        try {
            $user = Auth::user();
            $search = $request->input('search');
            $sortBy = $request->input('sort_by', 'full_name|asc');
            $rows = $request->input('rows', 10);

            // تحليل sort_by إلى حقل واتجاه
            [$sortField, $sortDirection] = explode('|', $sortBy);

            // التحقق من صحة الحقل والاتجاه
            $validSortFields = ['full_name', 'id_number', 'phone_number'];
            $validDirections = ['asc', 'desc'];
            if (!in_array($sortField, $validSortFields) || !in_array($sortDirection, $validDirections)) {
                $sortField = 'full_name';
                $sortDirection = 'asc';
            }

            $query = User::query()->with('role');

            // تطبيق البحث إذا وُجد
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                      ->orWhere('id_number', 'like', "%{$search}%");
                });
            }

            // الإحصائيات
            $totalUsers = User::count();
            $activeUsers = User::where('updated_at', '>=', now()->subDays(7))->count();
            $totalReports = Report::count();

            // تطبيق الفرز والترقيم
            $users = $query->orderBy($sortField, $sortDirection)->paginate($rows)->appends([
                'search' => $search,
                'sort_by' => $sortBy,
                'rows' => $rows,
            ]);

            Log::info('Users fetched for admin dashboard: ', $users->toArray());

            return view('dashboard.admin', compact('user', 'users', 'totalUsers', 'activeUsers', 'totalReports'));
        } catch (\Exception $e) {
            Log::error('خطأ في استرجاع لوحة تحكم الأدمن: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->with('error', 'حدث خطأ أثناء استرجاع لوحة تحكم الأدمن');
        }
    }

    /**
     * عرض لوحة تحكم المشارك (تم تعطيلها لأن role_id=3 تم إلغاؤه)
     */
    public function stakeholderDashboard()
    {
        return redirect()->route('dashboard.user')->with('error', 'لوحة تحكم المشارك غير متاحة');
    }

    /**
     * توجيه المستخدم إلى لوحة التحكم المناسبة
     */
    public function tempDashboard()
    {
        $user = Auth::user();
        if ($user->role_id == 2) { // Admin
            return redirect()->route('dashboard.admin');
        } else {
            return redirect()->route('dashboard.user');
        }
    }
}
?>
