<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * عرض قائمة المستخدمين مع خيارات التصفية والفرز
     */
    public function index(Request $request)
    {
        try {
            $search = $request->input('search');
            $sortBy = $request->input('sort_by', 'full_name|asc');
            $rows = $request->input('rows', 10);

            [$sortField, $sortDirection] = explode('|', $sortBy);

            $validSortFields = ['full_name', 'id_number', 'phone_number'];
            $validDirections = ['asc', 'desc'];
            if (!in_array($sortField, $validSortFields) || !in_array($sortDirection, $validDirections)) {
                $sortField = 'full_name';
                $sortDirection = 'asc';
            }

            $query = User::query()->with('role');
            Log::info('Raw SQL Query: ', ['query' => $query->toSql()]);

            $users = $query->when($search, function ($query, $search) {
                return $query->where('full_name', 'like', "%{$search}%")
                             ->orWhere('id_number', 'like', "%{$search}%");
            })->orderBy($sortField, $sortDirection)->paginate($rows)->appends([
                'search' => $search,
                'sort_by' => $sortBy,
                'rows' => $rows,
            ]);

            Log::info('Users fetched for admin view: ', $users->toArray());

            return view('users.index', compact('users'));
        } catch (\Exception $e) {
            Log::error('خطأ في استرجاع قائمة المستخدمين: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->with('error', 'حدث خطأ أثناء استرجاع قائمة المستخدمين');
        }
    }

    /**
     * تحديث دور المستخدم
     */
    public function updateRole(Request $request)
    {
        try {
            $request->validate([
                'user_identifier' => 'required|string',
                'role_id' => 'required|exists:roles,role_id',
            ]);

            $user = User::where('full_name', 'like', "%{$request->user_identifier}%")
                        ->orWhere('id_number', 'like', "%{$request->user_identifier}%")
                        ->first();

            if (!$user) {
                return redirect()->back()->withErrors(['user_identifier' => 'لم يتم العثور على المستخدم بهذا الاسم أو رقم الهوية'])->withInput();
            }

            $user->role_id = $request->role_id;
            $user->save();

            Log::info('Role updated successfully for user_id: ' . $user->user_id, ['role_id' => $request->role_id]);

            return redirect()->route('users.index')->with('success', 'تم تعديل الدور بنجاح');
        } catch (\Exception $e) {
            Log::error('Error updating role: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect()->back()->withErrors(['error' => 'فشل في تعديل الدور: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * عرض تفاصيل المستخدم
     */
    public function show($id, Request $request)
    {
        $user = User::findOrFail($id);
        $redirectUrl = $request->query('redirect'); // استخدام القيمة المرسلة مباشرة
        if (!$redirectUrl) {
            $redirectUrl = route('dashboard.admin'); // الافتراضي إذا لم يكن موجودًا
        }
        return view('users.show', compact('user', 'redirectUrl'));
    }

    /**
     * عرض صفحة تعديل المستخدم
     */
    public function edit(User $user)
    {
        Log::info('Editing user: ', $user->toArray());
        return view('users.edit', compact('user'));
    }

    /**
     * تحديث بيانات المستخدم
     */
    public function update(Request $request, User $user)
    {
        try {
            $validated = $request->validate([
                'full_name' => 'required|string|max:255',
                'id_number' => 'required|string|unique:users,id_number,' . $user->user_id . ',user_id',
                'phone_number' => 'required|string|max:15',
            ]);

            Log::info('Validated data for update: ', $validated);

            $updated = $user->update($validated);

            Log::info('Update operation result: ', ['updated' => $updated]);
            Log::info('User after update: ', $user->fresh()->toArray());

            return redirect()->route('users.index')->with('success', 'تم تحديث بيانات المستخدم بنجاح');
        } catch (\Exception $e) {
            Log::error('Error updating user: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect()->back()->withErrors(['error' => 'فشل في تحديث بيانات المستخدم: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * حذف المستخدم
     */
    public function destroy(User $user)
    {
        try {
            Log::info('Deleting user: ', $user->toArray());
            $user->delete();

            Log::info('User deleted: ', ['user_id' => $user->user_id]);

            return redirect()->route('users.index')->with('success', 'تم حذف المستخدم بنجاح');
        } catch (\Exception $e) {
            Log::error('Error deleting user: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'فشل في حذف المستخدم: ' . $e->getMessage()]);
        }
    }
}
