<x-guest-layout>
<div class="auth-card">
    <div class="auth-brand">
        <h2>SPORT <span>CLOTHES</span></h2>
        <p>Verify Your Email</p>
    </div>
    <p style="color:var(--muted);font-size:0.85rem;margin-bottom:1.5rem;text-align:center;">
        Thanks for signing up! Please verify your email address by clicking the link we sent you.
    </p>
    @if (session('status') == 'verification-link-sent')
    <div class="alert-sp-success mb-3">&#10003; A new verification link has been sent to your email.</div>
    @endif
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn-sp-primary w-100 mb-3" style="justify-content:center;padding:0.8rem;">Resend Verification Email</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-sp-outline w-100" style="justify-content:center;">Log Out</button>
    </form>
</div>
</x-guest-layout>
