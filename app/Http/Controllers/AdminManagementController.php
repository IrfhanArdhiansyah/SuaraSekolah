<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminManagementController extends Controller
{
    public function kategoriIndex(): View
    {
        return view('admin.kategori', [
            'kategoris' => Kategori::withCount('aspirasis')->orderBy('nama_kategori')->get(),
        ]);
    }

    public function kategoriStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'min:2', 'max:100', 'unique:kategoris,nama_kategori'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.min' => 'Nama kategori minimal 2 karakter.',
            'nama_kategori.unique' => 'Kategori tersebut sudah ada.',
        ]);

        Kategori::create($validated);

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function kategoriUpdate(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('kategoris', 'nama_kategori')->ignore($kategori->id),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $kategori->update($validated);

        return back()->with('success', 'Nama kategori berhasil diperbarui.');
    }

    public function kategoriDestroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->aspirasis()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki aspirasi terkait.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function penggunaIndex(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $role = $request->string('role')->toString();

        $query = User::withCount('aspirasis')->latest();

        if (in_array($role, ['admin', 'user'], true)) {
            $query->where('role', $role);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return view('admin.pengguna', [
            'users' => $query->paginate(15)->withQueryString(),
            'totalAdmin' => User::where('role', 'admin')->count(),
            'totalUser' => User::where('role', 'user')->count(),
            'filters' => [
                'q' => $search,
                'role' => $role,
            ],
        ]);
    }

    public function penggunaUpdateRole(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['admin', 'user'])],
        ]);

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'Role pengguna ' . $user->name . ' berhasil diubah menjadi ' . $validated['role'] . '.');
    }

    public function penggunaDestroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
