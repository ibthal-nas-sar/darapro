<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $activities = AuditLog::where('user_id', $user->user_id)
            ->latest('timestamp')
            ->take(3)
            ->get()
            ->map(function ($activity) {
                $time = $activity->timestamp ? (new \DateTime($activity->timestamp))->format('Y-m-d H:i') : __('messages.unknown');

                $icon = 'bi-question-circle'; // Default icon
                $actionKey = strtolower(str_replace(' ', '_', $activity->action));
                $params = [];
                $translation_key = 'action_' . $actionKey;

                // Check if action is JSON
                $actionData = json_decode($activity->action, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($actionData['key'])) {
                    $actionKey = $actionData['key'];
                    $params = $actionData['params'] ?? [];
                    $translation_key = $actionKey; // Use the full key like 'action_request_accepted'
                }

                switch ($actionKey) {
                    case 'action_request_pending':
                        $icon = 'bi-hourglass-split';
                        break;
                    case 'action_request_accepted':
                        $icon = 'bi-check-circle';
                        break;
                    case 'action_request_rejected':
                        $icon = 'bi-x-circle';
                        break;
                    case 'action_request_unknown':
                        $icon = 'bi-question-circle';
                        break;
                    case 'change_full_name':
                        $icon = 'bi-person';
                        break;
                    case 'change_phone_number':
                        $icon = 'bi-telephone';
                        break;
                    case 'change_location':
                        $icon = 'bi-geo-alt';
                        break;
                    case 'change_password':
                        $icon = 'bi-lock';
                        break;
                    case 'login':
                        $icon = 'bi-box-arrow-in-right';
                        break;
                    case 'update_profile':
                    case 'profile_update':
                        $icon = 'bi-person-check';
                        break;
                    default:
                        $icon = 'bi-bell';
                }

                return [
                    'icon' => $icon,
                    'color' => 'primary',
                    'text' => $actionKey, // Store the action key for translation
                    'translation_key' => $translation_key, // Translation key for frontend
                    'params' => $params, // Parameters for translation
                    'time' => $time
                ];
            })->all();

        return view('profile', compact('user', 'activities'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'full_name' => 'sometimes|string|max:255',
            'phone_number' => 'sometimes|string|max:15',
            'location' => 'sometimes|string|max:255',
        ]);

        $updatedFields = [];

        if ($request->filled('full_name') && $user->full_name !== $data['full_name']) {
            $user->full_name = $data['full_name'];
            $updatedFields[] = 'action_change_full_name';
            AuditLog::create(['user_id' => $user->user_id, 'action' => 'change_full_name', 'timestamp' => now(), 'is_read' => 0]);
        }
        if ($request->filled('phone_number') && $user->phone_number !== $data['phone_number']) {
            $user->phone_number = $data['phone_number'];
            $updatedFields[] = 'action_change_phone_number';
            AuditLog::create(['user_id' => $user->user_id, 'action' => 'change_phone_number', 'timestamp' => now(), 'is_read' => 0]);
        }
        if ($request->filled('location') && $user->location !== $data['location']) {
            $user->location = $data['location'];
            $updatedFields[] = 'action_change_location';
            AuditLog::create(['user_id' => $user->user_id, 'action' => 'change_location', 'timestamp' => now(), 'is_read' => 0]);
        }

        $user->save();

        $message = __('messages.updated') . ' ';
        $message .= implode(' ' . __('messages.and') . ' ', array_map(function ($field) {
            return __('messages.' . $field);
        }, $updatedFields)) ?: __('messages.profile');
        $message .= ' ' . __('messages.successfully');

        return redirect()->route('profile.show')->with('success', $message);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|different:current_password',
            'new_password_confirmation' => 'required|same:new_password',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password_hash)) {
            return redirect()->route('profile.show')->with('error', __('messages.current_password_incorrect'));
        }

        $user->password_hash = Hash::make($request->new_password);
        $user->save();
        AuditLog::create(['user_id' => $user->user_id, 'action' => 'change_password', 'timestamp' => now(), 'is_read' => 0]);

        return redirect()->route('profile.show')->with('success', __('messages.password_changed_successfully'));
    }
}
