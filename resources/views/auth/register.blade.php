<x-layouts.app title="Register">
    <h1>Create Account</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <x-form-input name="name" label="Name" />
        <x-form-input name="email" label="Email" type="email" />
        <x-form-input name="password" label="Password" type="password" />
        <x-form-input name="password_confirmation" label="Confirm Password" type="password" />
        <button class="btn" type="submit">Register</button>
    </form>
    <p>Already registered? <a href="{{ route('login') }}">Login</a></p>
</x-layouts.app>