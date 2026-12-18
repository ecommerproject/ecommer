<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public function loginForm(Request $request): View
    {
        $this->setLocale($request);

        return view('store.pages.auth.login', [
            'locale' => app()->getLocale(),
            'translations' => __('store'),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $this->setLocale($request);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('store.account.invalid_credentials'),
            ]);
        }

        $request->session()->regenerate();

        if (auth()->user()->is_admin) {
            $request->session()->forget('url.intended');

            return redirect()->route('admin.dashboard')->with('success', __('store.account.login_success'));
        }

        return redirect()->intended(route('account.show'))->with('success', __('store.account.login_success'));
    }

    public function registerForm(Request $request): View
    {
        $this->setLocale($request);

        return view('store.pages.auth.register', [
            'locale' => app()->getLocale(),
            'translations' => __('store'),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $this->setLocale($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create($validated);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('account.show'))->with('success', __('store.account.register_success'));
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        $this->setLocale($request);

        $user = User::firstOrCreate(
            ['email' => 'demo.customer@daramarket.com'],
            [
                'name' => 'សុខ សំណាង (Demo Customer)',
                'password' => 'DemoCustomer123!',
                'is_admin' => false,
            ]
        );

        Auth::login($user);
        $request->session()->regenerate();

        if (auth()->user()->is_admin) {
            $request->session()->forget('url.intended');

            return redirect()->route('admin.dashboard')->with('success', __('store.account.login_success'));
        }

        return redirect()->intended(route('account.show'))->with('success', __('store.account.login_success'));
    }

    public function show(Request $request): View
    {
        $user = $request->user();
        $this->setLocale($request);
        $ordersQuery = Order::query()
            ->where(function ($q) use ($user): void {
                $q->where('customer_email', $user->email);
                if (! empty($user->phone)) {
                    $cleanPhone = preg_replace('/[^0-9]/', '', $user->phone);
                    $q->orWhere('customer_phone', $user->phone);
                    if ($cleanPhone !== '') {
                        $q->orWhere('customer_phone', 'like', "%{$cleanPhone}%");
                    }
                }
            });

        $orders = (clone $ordersQuery)->latest()->take(20)->get();
        $totalOrders = (clone $ordersQuery)->count();
        $totalSpent = (clone $ordersQuery)->sum('total_amount');

        return view('store.pages.auth.account', [
            'locale' => app()->getLocale(),
            'translations' => __('store'),
            'user' => $user,
            'orders' => $orders,
            'totalOrders' => $totalOrders,
            'totalSpent' => $totalSpent,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $this->setLocale($request);
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update($validated);

        $msg = app()->getLocale() === 'km'
            ? 'ព័ត៌មានគណនីរបស់អ្នកត្រូវបានធ្វើបច្ចុប្បន្នភាពដោយជោគជ័យ!'
            : 'Your profile has been updated successfully!';

        return back()->with('success', $msg);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $this->setLocale($request);
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $msg = app()->getLocale() === 'km'
            ? 'ពាក្យសម្ងាត់របស់អ្នកត្រូវបានផ្លាស់ប្តូរដោយជោគជ័យ!'
            : 'Your password has been changed successfully!';

        return back()->with('success', $msg);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('store.home');
    }

    private function setLocale(Request $request): void
    {
        $locale = $request->session()->get('store_locale', config('store.default_locale'));
        app()->setLocale($locale);
    }

}
