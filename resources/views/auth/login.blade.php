<x-layouts.app title="Login">
    <h1>Login</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <x-form-input name="email" label="Email" type="email" />
        <x-form-input name="password" label="Password" type="password" />
        <div class="form-group checkbox">
            <input type="checkbox" id="remember" name="remember" value="1">
            <label for="remember">Remember me</label>
        </div>
        <button class="btn" type="submit">Login</button>
    </form>
    <p>Need an account? <a href="{{ route('register') }}">Register</a></p>
</x-layouts.app>