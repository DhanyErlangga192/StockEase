<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    // Memastikan hanya Admin yang dapat mengakses fitur ini
    private function authorizeAdmin()
    {
        abort_unless(Auth::user()->role === 'admin', 403, 'Access denied.');
    }

    // Memastikan akun yang diproses adalah Staff dengan status pending
    private function authorizePendingStaff(User $user)
    {
        abort_unless(
            $user->role === 'staff' && $user->status === 'pending',
            403,
            'Only pending staff accounts can be reviewed.'
        );
    }

    // Menampilkan daftar pengguna
    public function index()
    {
        $this->authorizeAdmin();

        $users = User::orderByRaw("
            CASE
                WHEN status = 'pending' THEN 1
                WHEN status = 'approved' THEN 2
                WHEN status = 'rejected' THEN 3
                ELSE 4
            END
        ")
        ->orderBy('created_at', 'desc')
        ->paginate(10);

        return view('users.index', compact('users'));
    }

    // Menyetujui pendaftaran pengguna
    public function approve(User $user)
    {
        $this->authorizeAdmin();
        $this->authorizePendingStaff($user);

        $user->update([
            'status' => 'approved',
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User account has been approved successfully.');
    }

    // Menolak pendaftaran pengguna
    public function reject(User $user)
    {
        $this->authorizeAdmin();
        $this->authorizePendingStaff($user);

        $user->update([
            'status' => 'rejected',
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User account has been rejected.');
    }
}