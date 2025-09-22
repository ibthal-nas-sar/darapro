<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');

        // البحث
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('id_number', 'like', "%{$search}%");
            });
        }

        // الإحصائيات
        $totalUsers = User::count();
        $activeUsers = User::where('updated_at', '>=', now()->subDays(7))->count();
        $totalReports = 50; // يمكن ربطها بجدول تقارير لاحقًا

        // التحميل التدريجي
        $users = $query->paginate(10);

        return view('dashboard.admin', compact('users', 'totalUsers', 'activeUsers', 'totalReports'))
            ->with('i', ($request->input('page', 1) - 1) * 10);
    }
    public function updateStatus(Request $request, $requestId)
{
    try {
        $request->validate([
            'status_id' => 'required|in:1,2,3', // 1: pending, 2: accepted, 3: rejected
            'rejection_reason' => 'required_if:status_id,3|string|max:255',
        ]);

        $damageRequest = DamageRequest::where('request_id', $requestId)->firstOrFail();
        $damageRequest->update([
            'status_id' => $request->status_id,
            'updated_at' => now(),
        ]);

        $this->notificationController->logRequestStatusChange(
            $requestId,
            $request->status_id,
            $damageRequest->user_id,
            null,
            $request->status_id == 3 ? $request->rejection_reason : null,
            null
        );

        return response()->json(['success' => true, 'message' => __('messages.status_updated')]);
    } catch (\Exception $e) {
        Log::error('Failed to update request status', ['error' => $e->getMessage()]);
        return response()->json(['success' => false, 'message' => __('messages.unexpected_error')], 500);
    }
}
}
