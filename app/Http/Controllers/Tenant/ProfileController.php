<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Services\Tenant\ProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class ProfileController extends Controller
{
    public function index()
    {
        return view('tenant.profile.index');
    }

    public function update(Request $request, ProfileService $profileService)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        try {
            $profileService->update(
                userId: Auth::id(),
                data: $request->only([
                    'name',
                    'email',
                    'phone',
                ])
            );
            return back()->with(
                'success',
                'Profil berhasil diperbarui.'
            );
        } catch (Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Gagal memperbarui profil.'
            );
        }
    }

    public function updatePassword(Request $request, ProfileService $profileService)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        try {

            $profileService->updatePassword(
                userId: Auth::id(),
                currentPassword: $request->current_password,
                newPassword: $request->password
            );

            return back()->with(
                'success',
                'Password berhasil diperbarui.'
            );
        } catch (Throwable $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
}
