<?php

namespace App\Http\Middleware;

use App\Models\EventTeamMember;
use App\Models\Organization;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantContextMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        TenantContext::clear();
        $user = $request->user();

        if ($user) {
            if ($user->isOrganizer()) {
                $org = Organization::where('owner_id', $user->id)->first();
                if ($org) {
                    TenantContext::set($org->id);
                    $request->attributes->set('current_organization', $org);
                }
            } elseif ($user->isStaff()) {
                $assignment = EventTeamMember::withoutGlobalScope('organization')
                    ->where('user_id', $user->id)
                    ->where('is_active', true)
                    ->first();

                if ($assignment) {
                    TenantContext::set($assignment->organization_id);
                    $org = Organization::find($assignment->organization_id);
                    $request->attributes->set('current_organization', $org);
                }
            }
        }

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        TenantContext::clear();
    }
}
