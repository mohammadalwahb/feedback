<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\GoogleOAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Throwable;

class GoogleAuthController extends Controller
{
    public function __construct(
        protected GoogleOAuthService $googleOAuthService
    ) {}

    public function login(): View|RedirectResponse
    {
        if ($canonical = $this->canonicalAuthRedirect('/login')) {
            return $canonical;
        }

        return view('auth.login');
    }

    public function redirect(): RedirectResponse
    {
        if ($canonical = $this->canonicalAuthRedirect('/auth/google')) {
            return $canonical;
        }

        return $this->googleOAuthService->redirectToGoogle();
    }

    public function callback(): RedirectResponse
    {
        if ($canonical = $this->canonicalAuthRedirect(request()->getRequestUri())) {
            return $canonical;
        }

        try {
            $user = $this->googleOAuthService->handleCallback();
            Auth::login($user, true);

            return $user->isAdmin()
                ? redirect()->intended(route('admin.dashboard'))
                : redirect()->intended(route('student.dashboard'));
        } catch (AccessDeniedHttpException $e) {
            return redirect()
                ->route('login')
                ->with('error', $e->getMessage());
        } catch (InvalidStateException $e) {
            return redirect()
                ->route('login')
                ->with('error', __('auth.oauth_session_expired'));
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('login')
                ->with('error', __('auth.oauth_failed'));
        }
    }

    protected function canonicalAuthRedirect(string $path): ?RedirectResponse
    {
        $canonicalHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        $requestHost = request()->getHost();
        if (! is_string($canonicalHost) || $canonicalHost === '' || $requestHost === $canonicalHost) {
            return null;
        }

        if (! str_ends_with($canonicalHost, 'uoz.edu.krd') || ! str_ends_with($requestHost, 'uoz.edu.krd')) {
            return null;
        }

        return redirect()->away(rtrim((string) config('app.url'), '/').$path);
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
