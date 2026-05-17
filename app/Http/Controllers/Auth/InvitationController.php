<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Tenant\UserInvitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InvitationController extends Controller
{
    public function show(string $token)
    {
        $invitation = UserInvitation::query()
            ->where('token', $token)
            ->firstOrFail();

        if ($invitation->used_at) {
            abort(403, 'Invitation sudah digunakan.');
        }

        if ($invitation->expires_at->isPast()) {
            abort(403, 'Invitation sudah expired.');
        }

        return view('auth.invitation', compact(
            'invitation'
        ));
    }

    public function store(
        Request $request,
        string $token
    ) {
        $request->validate([
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $invitation = UserInvitation::query()->where('token', $token)->firstOrFail();

        if ($invitation->used_at) {
            abort(403, 'Invitation sudah digunakan.');
        }

        if ($invitation->expires_at->isPast()) {
            abort(403, 'Invitation sudah expired.');
        }

        DB::transaction(function () use ($invitation, $request) {
            $user = User::findOrFail($invitation->user_id);

            $user->update([
                'password' => Hash::make(
                    $request->password
                ),
                'email_verified_at' => now(),
                'status' => 'active',
            ]);

            $invitation->update([
                'used_at' => now(),
            ]);
        });

        return redirect()->route('login')
            ->with(
                'success',
                'Password berhasil dibuat. Silakan login.'
            );
    }
}
