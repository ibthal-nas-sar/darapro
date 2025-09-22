<?php

namespace App\Http\Controllers;

use App\Models\DamageRequest;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\NotificationController;

class RequestController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', __('messages.must_login_first'));
        }

        $requests = auth()->user()->role_id == 2
            ? DamageRequest::with(['user', 'status', 'report', 'report.category', 'report.sector'])
                ->when(request('status_filter'), function ($query) {
                    return $query->where('status_id', request('status_filter'));
                })
                ->get()
            : DamageRequest::with(['user', 'status', 'report', 'report.category', 'report.sector'])
                ->where('user_id', auth()->id())
                ->get();

        foreach ($requests as $request) {
            // ترجمة العنوان (Address) - عرض النص الخام مع fallback
            $request->address = $request->report->address ?? __('messages.not_available');

            if ($request->report && $request->report->sector) {
                $sectorTranslations = [
                    9 => 'residential',
                    10 => 'health',
                    11 => 'education',
                    12 => 'industry',
                    13 => 'entertainment',
                    14 => 'security',
                    15 => 'religious',
                    16 => 'humanitarian',
                ];
                $request->sector_key = $sectorTranslations[$request->report->sector_id] ?? 'not_specified';
                $request->sector_name = __('messages.' . $request->sector_key);
            } else {
                $request->sector_key = 'not_specified';
                $request->sector_name = __('messages.not_specified');
            }

            if ($request->report && $request->report->category) {
                $request->sector_type_key = $request->report->category->category_id == 1 ? 'private' : 'governmental';
                $request->sector_type = __('messages.' . $request->sector_type_key);
            } else {
                $request->sector_type_key = 'not_specified';
                $request->sector_type = __('messages.not_specified');
            }

            if ($request->status) {
                $statusTranslations = [
                    'Pending' => 'pending',
                    'Approved' => 'approved',
                    'Rejected' => 'rejected',
                ];
                $request->status_key = $statusTranslations[$request->status->status_name] ?? 'not_specified';
                $request->status_name = __('messages.' . $request->status_key);
                $request->status_class = $request->status_key === 'approved' ? 'success' : ($request->status_key === 'pending' ? 'warning' : 'danger');
            } else {
                $request->status_key = 'not_specified';
                $request->status_name = __('messages.not_specified');
                $request->status_class = 'secondary';
            }

            Log::info('Request Data Prepared', [
                'request_id' => $request->request_id,
                'address' => $request->address,
                'sector_key' => $request->sector_key,
                'sector_name' => $request->sector_name,
                'sector_type_key' => $request->sector_type_key,
                'sector_type' => $request->sector_type,
                'status_key' => $request->status_key,
                'status_name' => $request->status_name,
                'status_class' => $request->status_class,
            ]);
        }

        return view('requests.index', compact('requests'));
    }

    public function getTranslatedRequests(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => __('messages.must_login_first')], 401);
        }

        if ($request->has('locale')) {
            app()->setLocale($request->locale);
        }

        $requests = auth()->user()->role_id == 2
            ? DamageRequest::with(['user', 'status', 'report', 'report.category', 'report.sector'])
                ->when($request->status_filter, function ($query) use ($request) {
                    return $query->where('status_id', $request->status_filter);
                })
                ->get()
            : DamageRequest::with(['user', 'status', 'report', 'report.category', 'report.sector'])
                ->where('user_id', auth()->id())
                ->get();

        $translatedRequests = $requests->map(function ($request) {
            $data = [
                'request_id' => $request->request_id,
                'created_at' => $request->created_at->format('Y-m-d'),
                'full_name' => $request->report->full_name ?? __('messages.not_specified'),
                'id_number' => $request->report->id_number ?? __('messages.not_specified'),
                'phone_number' => $request->report->phone_number ?? __('messages.not_specified'),
                'address' => $request->report->address ?? __('messages.not_available'),
                'sector_name' => __('messages.not_specified'),
                'sector_key' => 'not_specified',
                'sector_type' => __('messages.not_specified'),
                'sector_type_key' => 'not_specified',
                'status_name' => __('messages.not_specified'),
                'status_key' => 'not_specified',
                'status_class' => 'secondary',
            ];

            if ($request->report && $request->report->sector) {
                $sectorTranslations = [
                    9 => 'residential',
                    10 => 'health',
                    11 => 'education',
                    12 => 'industry',
                    13 => 'entertainment',
                    14 => 'security',
                    15 => 'religious',
                    16 => 'humanitarian',
                ];
                $data['sector_key'] = $sectorTranslations[$request->report->sector_id] ?? 'not_specified';
                $data['sector_name'] = __('messages.' . $data['sector_key']);
            }

            if ($request->report && $request->report->category) {
                $data['sector_type_key'] = $request->report->category->category_id == 1 ? 'private' : 'governmental';
                $data['sector_type'] = __('messages.' . $data['sector_type_key']);
            }

            if ($request->status) {
                $statusTranslations = [
                    'Pending' => 'pending',
                    'Approved' => 'approved',
                    'Rejected' => 'rejected',
                ];
                $data['status_key'] = $statusTranslations[$request->status->status_name] ?? 'not_specified';
                $data['status_name'] = __('messages.' . $data['status_key']);
                $data['status_class'] = $data['status_key'] === 'approved' ? 'success' : ($data['status_key'] === 'pending' ? 'warning' : 'danger');
            }

            Log::info('Translated Request Data Sent', [
                'request_id' => $request->request_id,
                'address' => $data['address'],
                'sector_key' => $data['sector_key'],
                'sector_name' => $data['sector_name'],
                'sector_type_key' => $data['sector_type_key'],
                'sector_type' => $data['sector_type'],
                'status_key' => $data['status_key'],
                'status_name' => $data['status_name'],
                'status_class' => $data['status_class'],
            ]);

            return $data;
        });

        return response()->json([
            'success' => true,
            'requests' => $translatedRequests,
            'is_admin' => auth()->user()->role_id == 2,
        ]);
    }

    // ... باقي الدوال كما هي (show, edit, update, approveAll, store, destroy, deleteAll) ...
    public function show($request_id)
    {
        $request = DamageRequest::with(['user', 'status', 'report'])->findOrFail($request_id);
        if (auth()->user()->role_id != 2 && $request->user_id !== auth()->id()) {
            return redirect()->route('requests.index')->with('error', __('messages.unauthorized_view_request'));
        }
        return view('requests.show', compact('request'));
    }

    public function edit($request_id)
    {
        $request = DamageRequest::with(['user', 'status', 'report'])->findOrFail($request_id);
        if (auth()->user()->role_id != 2) {
            return redirect()->route('requests.index')->with('error', __('messages.unauthorized_edit_request'));
        }
        return view('requests.edit', compact('request'));
    }

    public function update(Request $request, $request_id)
    {
        try {
            Log::info('Update request received', ['request_id' => $request_id, 'data' => $request->all()]);

            $status_id = $request->input('status_id');
            $comments = $request->input('comments');
            $rejection_reason = $request->input('rejection_reason');

            if (!in_array($status_id, [1, 2, 3])) {
                return redirect()->back()->with('error', __('messages.invalid_request_status'));
            }
            if ($status_id == 3 && empty($rejection_reason)) {
                return redirect()->back()->with('error', __('messages.rejection_reason_required'));
            }

            $damageRequest = DamageRequest::findOrFail($request_id);
            if (auth()->user()->role_id != 2) {
                return redirect()->route('requests.index')->with('error', __('messages.unauthorized_update_request'));
            }

            $updateData = [
                'status_id' => (int)$status_id,
            ];
            if ($comments !== null && trim($comments) !== '') {
                $updateData['comments'] = $comments;
            }
            if ($status_id == 3) {
                $updateData['rejection_reason'] = $rejection_reason;
            }

            $updated = $damageRequest->update($updateData);
            if (!$updated) {
                Log::error('Failed to update request', ['request_id' => $request_id, 'data' => $updateData]);
                return redirect()->back()->with('error', __('messages.request_update_failed'));
            }

            Log::info('Request updated', ['request_id' => $request_id, 'new_status' => $status_id]);
            $notificationController = app(\App\Http\Controllers\NotificationController::class);
            $userId = $damageRequest->report->user_id ?? auth()->id();
            $rejectionReason = $status_id == 3 ? $rejection_reason : null;
            $notificationComment = (trim($comments) !== '') ? $comments : null;
            $notificationController->logRequestStatusChange($request_id, $status_id, $userId, null, $rejectionReason, $notificationComment);

            return redirect()->route('requests.index')->with('success', __('messages.request_status_updated_successfully'));
        } catch (\Exception $e) {
            Log::error('Exception in update: ' . $e->getMessage(), ['request_id' => $request_id, 'data' => $request->all()]);
            return redirect()->back()->with('error', __('messages.error_occurred') . ': ' . $e->getMessage())->withInput();
        }
    }

    public function approveAll(Request $request)
    {
        if (auth()->check() && auth()->user()->role_id == 2) {
            $affected = DamageRequest::where('status_id', '!=', 2)->update(['status_id' => 2]);
            if ($affected > 0) {
                $notificationController = app(NotificationController::class);
                $requests = DamageRequest::where('status_id', 2)->pluck('request_id');
                foreach ($requests as $requestId) {
                    $damageRequest = DamageRequest::find($requestId);
                    $userId = $damageRequest->report->user_id ?? auth()->id();
                    $notificationController->logRequestStatusChange($requestId, 2, $userId);
                }
            }
            return redirect()->route('requests.index')->with('success', __('messages.all_requests_accepted_successfully'));
        } else {
            return redirect()->route('requests.index')->with('error', __('messages.unauthorized_action'));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'report_id' => 'required|exists:damage_reports,report_id',
            'status_id' => 'required|exists:request_status,status_id',
        ]);

        $damageRequest = DamageRequest::create([
            'report_id' => $request->report_id,
            'user_id' => auth()->id(),
            'status_id' => $request->status_id,
        ]);

        $notificationController = app(NotificationController::class);
        $notificationController->logRequestStatusChange($damageRequest->request_id, $request->status_id, auth()->id());

        return redirect()->route('requests.index')->with('success', __('messages.request_created_successfully'));
    }

    public function destroy($request_id)
    {
        $request = DamageRequest::findOrFail($request_id);
        if (auth()->check() && ($request->user_id === auth()->id() || auth()->user()->role_id == 2)) {
            $request->delete();
            return redirect()->route('requests.index')->with('success', __('messages.request_deleted_successfully'));
        } else {
            return redirect()->route('requests.index')->with('error', __('messages.unauthorized_delete_request'));
        }
    }

    public function deleteAll(Request $request)
    {
        Log::info('Clear All Request Received', [
            'method' => $request->method(),
            'url' => $request->url(),
            'all' => $request->all(),
            'user_id' => auth()->id(),
            'role_id' => auth()->user()->role_id ?? null
        ]);

        if (auth()->check() && auth()->user()->role_id == 2) {
            if ($request->method() === 'POST') {
                try {
                    $count = DamageRequest::count();
                    if ($count > 0) {
                        DamageRequest::truncate();
                        Log::info('All Requests Deleted', ['count_before' => $count]);
                        return response()->json(['success' => true, 'message' => __('messages.all_requests_cleared_successfully')]);
                    } else {
                        return response()->json(['success' => false, 'message' => __('messages.no_requests_to_clear')]);
                    }
                } catch (\Exception $e) {
                    Log::error('Error Deleting All Requests', ['error' => $e->getMessage()]);
                    return response()->json(['success' => false, 'message' => __('messages.error_occurred_during_clear') . ': ' . $e->getMessage()], 500);
                }
            }
            return response()->json(['success' => false, 'message' => __('messages.requires_post_method')], 400);
        }
        return response()->json(['success' => false, 'message' => __('messages.unauthorized_action')], 403);
    }
}
