<?php

namespace App\Http\Middleware;

use App\Services\AuthService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureStafRole
{
    private const GRUP_ROLE = [
        'owner'    => ['owner', 'admin'],
        'cso'      => ['cso', 'cos', 'customer service', 'cs'],
        'pengajar' => ['guru', 'pengajar', 'tentor', 'project', 'drum'],
    ];

    public function __construct(
        protected AuthService $authService,
    ) {}

    public function handle(Request $request, Closure $next, string ...$groups): Response
    {
        $staf = Auth::user();
        if (!$staf) {
            return redirect()->route('login');
        }

        $userRoles = $this->authService->ambilDaftarRoleStaf($staf);
        $allowedKeywords = [];

        foreach ($groups as $group) {
            $key = strtolower(trim($group));
            $allowedKeywords = array_merge($allowedKeywords, self::GRUP_ROLE[$key] ?? [$key]);
        }

        if (!$this->authService->cocokRole($userRoles, $allowedKeywords)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}