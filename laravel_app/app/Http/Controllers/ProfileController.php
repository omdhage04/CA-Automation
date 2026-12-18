<?php

namespace App\Http\Controllers;

use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {}

    public function edit(Request $request): View
    {
        return view('settings.profile', [
            'user' => $request->user()->load('globalRole', 'currentCompany'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $oldValues = $user->only(['name', 'phone']);
        $user->update($validated);

        $this->auditLog->log('profile.updated', $user, $oldValues, $validated, $user->current_company_id, $user->id);

        return back()->with('success', 'Profile details updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        $user = $request->user();
        $user->update(['password' => Hash::make($validated['password'])]);

        $this->auditLog->log('profile.password_changed', $user, null, null, $user->current_company_id, $user->id);

        return back()->with('success', 'Password changed successfully.');
    }
}
