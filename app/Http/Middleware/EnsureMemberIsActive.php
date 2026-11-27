<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMemberIsActive
{
    /**
     * Services may only be used by members whose identity has been verified.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $member = $request->user()?->member;

        if (! $member) {
            return redirect()->route('member.profile.edit')
                ->with('error', 'Lengkapi data keanggotaan Anda terlebih dahulu untuk memakai layanan.');
        }

        if (! $member->isActive()) {
            return redirect()->route('member.dashboard')
                ->with('error', 'Layanan dapat dipakai setelah keanggotaan Anda diverifikasi pengurus.');
        }

        return $next($request);
    }
}
