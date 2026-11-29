<?php

namespace App\Http\Middleware;

use App\Services\UserViewConfigService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserViewAccess
{
    public function __construct(
        private readonly UserViewConfigService $viewConfig
    ) {}

    public function handle(Request $request, Closure $next, string $viewKey): Response
    {
        $user = $request->user();

        if ($this->viewConfig->canAccess($viewKey, $user)) {
            return $next($request);
        }

        if ($this->viewConfig->shouldPromptLogin($viewKey, $user)) {
            return redirect()
                ->guest(route('login'))
                ->withErrors(['auth' => __('Debes iniciar sesión para acceder a esta vista.')]);
        }

        abort(403, __('Esta vista está actualmente restringida por el administrador.'));
    }
}
