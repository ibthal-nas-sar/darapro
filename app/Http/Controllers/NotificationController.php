<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
  public function index(Request $request)
    {
        try {
            $limit = $request->input('limit', 10);
            $unreadOnly = filter_var($request->input('unread_only', false), FILTER_VALIDATE_BOOLEAN);
            $userId = Auth::id();

            if ($userId === null) {
                Log::warning('No authenticated user found in notifications index');
                return response()->json(['notifications' => [], 'unread_count' => 0], 401);
            }

            $query = AuditLog::where('user_id', $userId);
            if ($unreadOnly) {
                $query->where('is_read', 0);
            }
            $notifications = $query->orderBy('timestamp', 'desc')->limit($limit)->get(['log_id', 'user_id', 'action', 'timestamp', 'is_read']);

            // توحيد action إلى JSON للتوافق مع JS
            $notifications = $notifications->map(function ($notification) {
                return $this->normalizeAction($notification);
            });

            $unreadCount = AuditLog::where('user_id', $userId)->where('is_read', 0)->count();

            return response()->json(['notifications' => $notifications, 'unread_count' => $unreadCount]);
        } catch (\Exception $e) {
            Log::error('Failed to load notifications: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => __('messages.failed_to_load_notifications')], 500);
        }
    }

    public function all()
    {
        try {
            $userId = Auth::id();
            if ($userId === null) {
                return redirect()->route('login')->with('error', __('messages.must_login_first'));
            }

            $notifications = AuditLog::where('user_id', $userId)
                ->orderBy('timestamp', 'desc')
                ->get(['log_id', 'action', 'timestamp', 'is_read']);

            // توحيد action إلى JSON
            $notifications = $notifications->map(function ($notification) {
                return $this->normalizeAction($notification);
            });

            return view('notifications.all', ['notifications' => $notifications]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('messages.failed_to_load_notifications'));
        }
    }

    // دالة مساعدة لتوحيد action
    private function normalizeAction($notification)
    {
        try {
            $actionData = json_decode($notification->action, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($actionData['key'])) {
                // إذا كان JSON بالفعل، استخدمه
                $key = $actionData['key'];
                $params = $actionData['params'] ?? [];
            } else {
                // إذا كان string بسيط، حوّله إلى JSON
                $key = 'action_' . strtolower(str_replace(' ', '_', $notification->action));
                $params = [];
            }
            $notification->action = json_encode(['key' => $key, 'params' => $params]);
        } catch (\Exception $e) {
            // fallback
            $notification->action = json_encode(['key' => 'action_request_unknown', 'params' => []]);
        }
        return $notification;
    }

    public function markAsRead(Request $request)
    {
        try {
            $request->validate(['log_id' => 'required|exists:audit_log,log_id']);

            $log = AuditLog::where('log_id', $request->log_id)->where('user_id', Auth::id())->firstOrFail();
            $log->update(['is_read' => 1]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => __('messages.failed_to_mark_notification')], 500);
        }
    }

    public function markAllAsRead()
    {
        try {
            $userId = Auth::id();
            if ($userId === null) {
                return response()->json(['success' => false, 'message' => __('messages.must_login_first')], 401);
            }

            AuditLog::where('user_id', $userId)->where('is_read', 0)->update(['is_read' => 1]);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => __('messages.failed_to_mark_all_notifications')], 500);
        }
    }

    public function deleteAll()
    {
        try {
            $userId = Auth::id();
            if ($userId === null) {
                Log::warning('No authenticated user found in delete all notifications');
                return response()->json(['success' => false, 'message' => __('messages.must_login_first')], 401);
            }

            $affected = AuditLog::where('user_id', $userId)->delete();
            Log::info('Deleted all notifications for user_id: ' . $userId . ', affected rows: ' . $affected);
            return response()->json(['success' => true, 'message' => __('messages.notifications_delete_success')]);
        } catch (\Exception $e) {
            Log::error('Failed to delete all notifications: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => __('messages.notifications_delete_fail')], 500);
        }
    }

    public function logRequestStatusChange($requestId, $statusId, $userId, $action = null, $rejectionReason = null, $comment = null)
    {
        try {
            $statusKey = $this->getStatusKey($statusId);
            if ($statusKey) {
                $logAction = "action_request_{$statusKey}";
                $params = ['request_id' => $requestId];
                if ($rejectionReason && $statusKey === 'rejected') {
                    $params['reason'] = $rejectionReason;
                }
                if ($comment) {
                    $params['comment'] = $comment;
                }
            } else {
                $logAction = $action ?: 'action_request_unknown';
                $params = ['request_id' => $requestId];
            }

            AuditLog::create([
                'user_id' => $userId,
                'action' => json_encode(['key' => $logAction, 'params' => $params]),
                'timestamp' => now(),
                'is_read' => 0,
            ]);

            Log::info('Logged request status change', ['request_id' => $requestId, 'action' => $logAction, 'params' => $params]);
        } catch (\Exception $e) {
            Log::error('Failed to log request status change: ' . $e->getMessage());
        }
    }

    private function getStatusKey($statusId)
    {
        $statusKeys = [
            1 => 'pending',
            2 => 'accepted',
            3 => 'rejected',
        ];
        return $statusKeys[$statusId] ?? null;
    }
}
