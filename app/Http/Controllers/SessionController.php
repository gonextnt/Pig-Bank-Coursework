<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SessionController extends Controller
{
    private const LOGIN_ERROR = 'Неверный номер телефона или учебный код.';

    // Хеш случайных данных для сравнимого времени проверки неизвестного номера.
    private const FALLBACK_HASH = '$2y$12$..LWJ1MIpPMWSA3Q9GiHp.8jc9VAu.SrWtamkosfHow8pVoBQDrR2';

    public function create(): View
    {
        return view('auth-phone');
    }

    public function start(Request $request): RedirectResponse
    {
        $request->session()->forget('login_phone');
        $data = $request->validate(
            ['phone' => ['required', 'string', 'regex:/\A\+?[0-9() -]{10,25}\z/']],
            ['phone.*' => self::LOGIN_ERROR],
        );
        $phone = $this->normalizePhone($data['phone']);

        if ($phone === null) {
            return to_route('login.phone')->withErrors(['phone' => self::LOGIN_ERROR]);
        }

        $request->session()->put('login_phone', $phone);

        return to_route('login.verify');
    }

    public function showCode(Request $request): View|RedirectResponse
    {
        $phone = $request->session()->get('login_phone');

        return $phone ? view('auth-verify', ['phone' => $phone]) : to_route('login.phone');
    }

    public function verify(Request $request): RedirectResponse
    {
        $phone = $request->session()->get('login_phone');
        if (! $phone) {
            return to_route('login.phone');
        }

        $validated = $request->validate(
            ['code' => ['required', 'string', 'digits:4']],
            ['code.*' => self::LOGIN_ERROR],
        );

        $user = User::where('phone', $phone)->first();
        $matches = Hash::check($validated['code'], $user?->code_hash ?? self::FALLBACK_HASH);

        if (! $user || ! $matches) {
            return to_route('login.verify')->withErrors(['code' => self::LOGIN_ERROR]);
        }

        Auth::login($user);
        $request->session()->forget('login_phone');

        $intended = $request->session()->pull('url.intended');
        if ($user->role === User::ROLE_CLIENT
            && is_string($intended)
            && str_starts_with($intended, route('applications.confirm').'?')) {
            return redirect()->to($intended);
        }

        return to_route('cabinet');
    }

    public function cabinet(Request $request): RedirectResponse
    {
        return to_route(match ($request->user()->role) {
            User::ROLE_CLIENT => 'account',
            User::ROLE_EMPLOYEE => 'staff.account',
            default => abort(403),
        });
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login.phone');
    }

    private function normalizePhone(string $phone): ?string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '+') && ! preg_match('/\A7[0-9]{10}\z/', $digits)) {
            return null;
        }
        if (preg_match('/\A[78][0-9]{10}\z/', $digits)) {
            $digits = substr($digits, 1);
        }

        return strlen($digits) === 10 ? '+7'.$digits : null;
    }
}
