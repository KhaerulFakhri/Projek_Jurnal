<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $query = User::with('role')
            ->whereHas('role', fn ($role) => $role->whereIn('nama_role', [
                RoleName::Administrasi->value,
                RoleName::BranchManager->value,
                RoleName::Nasabah->value,
            ]))
            ->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $users = $query->paginate(15)->withQueryString();

        // Cegah halaman kosong saat page yang diminta melebihi halaman tersedia.
        if ($users->currentPage() > $users->lastPage()) {
            return redirect()->to($users->url(1));
        }

        return view('admin.users.index', compact('users'));
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        abort_unless(in_array($user->role?->nama_role, [
            RoleName::Administrasi->value,
            RoleName::BranchManager->value,
            RoleName::Nasabah->value,
        ], true), 403);

        $request->validate(['status' => 'required|in:aktif,tidak_aktif']);
        $user->update(['status' => $request->status]);

        return back()->with('success', 'Status akun berhasil diperbarui.');
    }
}
