<x-guest-layout>
    <div class="auth-card">
        <div class="auth-logo">
            <h2>✦ Clothes Shop</h2>
            <div class="auth-divider"></div>
            <p>Set new password</p>
        </div>
        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <div class="mb-3">
                <label class="form-label" style="color:#aaa; font-size:0.8rem; letter-spacing:1px; text-transform:uppercase;">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}"
                    class="form-control luxury-input" required autofocus placeholder="your@email.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>
            <div class="mb-3">
                <label class="form-label" style="color:#aaa; font-size:0.8rem; letter-spacing:1px; text-transform:uppercase;">New Password</label>
                <input id="password" type="password" name="password"
                    class="form-control luxury-input" required autocomplete="new-password" placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>
            <div class="mb-4">
                <label class="form-label" style="color:#aaa; font-size:0.8rem; letter-spacing:1px; text-transform:uppercase;">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                    class="form-control luxury-input" required autocomplete="new-password" placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>
            <button type="submit" class="btn btn-gold w-100 py-2">Reset Password</button>
        </form>
    </div>
</x-guest-layout>

