<?php

namespace App\Http\Controllers;

use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $organization = $user->isOrganizer()
            ? $user->organization
            : ($request->attributes->get('current_organization'));

        $updateRoute = match ($user->role) {
            'super_admin' => route('admin.profile.update'),
            'organizer' => route('organizer.profile.update'),
            default => route('staff.profile.update'),
        };

        return view('profile.edit', compact('user', 'organization', 'updateRoute'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'current_password' => ['nullable', 'string', 'required_with:new_password'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (! empty($validated['new_password'])) {
            if (! Hash::check((string) ($validated['current_password'] ?? ''), $user->password)) {
                return back()->withErrors(['current_password' => 'Current password does not match.']);
            }
            $user->password = $validated['new_password'];
        }

        $user->name = $validated['name'];
        $user->email = strtolower(trim($validated['email']));
        $user->phone = $validated['phone'] ?? null;
        $user->save();

        AuditLogger::log('user.profile.updated', $user, [
            'role' => $user->role,
            'email' => $user->email,
        ], $user->organization?->id, $user->id);

        return back()->with('success', 'Your account profile has been updated successfully.');
    }
}
