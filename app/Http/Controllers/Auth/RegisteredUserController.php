<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view("auth.register");
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            "login" => ["required", "string", "max:255", "unique:users"],
            "email" => [
                "required",
                "string",
                "lowercase",
                "email",
                "max:255",
                "unique:" . User::class,
            ],
            "password" => ["required", "confirmed", Rules\Password::defaults()],
            "full_name" => ["required", "string", "max:255"],
            "phone" => ["required", "string", "max:255"],
        ]);

        $user = User::create([
            "login" => $request->login,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "full_name" => $request->full_name,
            "phone" => $request->phone,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route("application.index", absolute: false));
    }
}
