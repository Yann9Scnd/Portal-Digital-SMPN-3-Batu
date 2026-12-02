<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function show(string $token): View
    {
        $invitation = Invitation::findValidByToken($token);

        if (! $invitation) {
            return view('admin.auth.invite', [
                'invalid' => true,
                'token' => $token,
            ]);
        }

        return view('admin.auth.invite', [
            'invalid' => false,
            'token' => $token,
            'user' => $invitation->user,
        ]);
    }

    public function accept(Request $request, string $token): RedirectResponse
    {
        $invitation = Invitation::findValidByToken($token);
        if (! $invitation) {
            return redirect()->route('admin.login')
                ->withErrors(['login' => 'Tautan undangan tidak valid atau sudah kedaluwarsa.']);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $invitation->user;
        $user->update([
            'password' => $validated['password'],
            'is_active' => true,
            'activated_at' => now(),
            'email_verified_at' => now(),
        ]);

        $invitation->update(['accepted_at' => now()]);

        ActivityLog::record('activate_account', 'pengguna', "Akun {$user->email} diaktifkan melalui invite link", $user, null, $user->id);

        return redirect()->route('admin.login')
            ->with('status', 'Akun berhasil diaktifkan. Silakan login.');
    }
}
