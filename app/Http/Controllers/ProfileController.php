<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function viewProfile()
    {
        $user = Auth::user();
        return view('dashboard-editView.profile', compact('user'));
    }

    public function edit(User $user)
    {
        if ($user->id !== Auth::id() && Auth::user()->role !== 'admin') abort(403);
        return view('dashboard-editView.editProfile', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->id !== Auth::id() && Auth::user()->role !== 'admin') abort(403);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'no_wa' => 'nullable|string|max:20',
            'password' => 'nullable|min:6',
        ]);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'no_wa' => $data['no_wa'] ?? $user->no_wa,
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        return redirect()->route('profile-route')->with('success', 'Profil berhasil diperbarui.');
    }
}