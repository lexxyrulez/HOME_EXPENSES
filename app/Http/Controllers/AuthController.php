<?php

namespace App\Http\Controllers;

use App\Models\Household;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(): View
    {
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'These details do not match our records.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function register(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['join_code' => Str::upper(trim((string) $request->input('join_code')))]);

        if (filled($request->input('join_code')) && filled($request->input('household_name'))) {
            return back()
                ->withErrors(['household_name' => 'Choose a household name or a join code, not both.'])
                ->withInput();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'household_name' => ['nullable', 'required_without:join_code', 'string', 'max:100'],
            'join_code' => ['nullable', 'required_without:household_name', 'string', 'size:10', Rule::exists('households', 'join_code')],
        ]);

        $user = DB::transaction(function () use ($validated) {
            if ($validated['join_code'] ?? null) {
                $household = Household::where('join_code', $validated['join_code'])->firstOrFail();
            } else {
                $household = Household::create([
                    'name' => $validated['household_name'],
                    'join_code' => $this->newJoinCode(),
                ]);

                foreach ([
                    ['Salary', 'income'],
                    ['Business', 'income'],
                    ['Other income', 'income'],
                    ['Food & groceries', 'expense'],
                    ['Housing', 'expense'],
                    ['Utilities', 'expense'],
                    ['Transport', 'expense'],
                    ['Health', 'expense'],
                    ['Education', 'expense'],
                    ['Personal & entertainment', 'expense'],
                    ['Other expense', 'expense'],
                    ['Emergency fund', 'saving'],
                    ['Family goals', 'saving'],
                    ['Other savings', 'saving'],
                ] as [$name, $type]) {
                    $household->categories()->create(compact('name', 'type'));
                }
            }

            return User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'household_id' => $household->id,
            ]);
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function newJoinCode(): string
    {
        do {
            $code = Str::upper(Str::random(10));
        } while (Household::where('join_code', $code)->exists());

        return $code;
    }
}
