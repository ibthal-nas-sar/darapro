<?php

  namespace App\Http\Controllers\Auth;

  use App\Http\Controllers\Controller;
  use App\Models\User;
  use Illuminate\Http\Request;
  use Illuminate\Support\Facades\Hash;

  class RegisterController extends Controller
  {
      public function showRegistrationForm()
      {
          return view('auth.register');
      }

      public function register(Request $request)
      {
          $request->validate([
              'full_name' => 'required|string|max:255',
              'id_number' => 'required|string|unique:users,id_number',
              'phone_number' => 'required|string|max:15',
              'family_members' => 'required|integer|min:1',
              'password' => 'required|string|min:8|confirmed',
              'role' => 'required|in:user,Admin,Stakeholder',
          ]);

          $roleId = match ($request->role) {
              'user' => 1,
              'Admin' => 2,
              'Stakeholder' => 3,
              default => 1,
          };

          User::create([
              'full_name' => $request->full_name,
              'id_number' => $request->id_number,
              'phone_number' => $request->phone_number,
              'family_members' => $request->family_members,
              'password_hash' => Hash::make($request->password),
              'role_id' => $roleId,
          ]);

          return redirect()->route('login')->with('success', 'Registration successful! Please login.');
      }
  }
