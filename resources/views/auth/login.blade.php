@include('layouts.auth-shell-start', ['title' => 'Sign in'])
<h1>Welcome back</h1>
<p>Sign in to view your purchases and dashboard.</p>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <label>Email address<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Password<input type="password" name="password" required></label>
    <label class="checkbox-label"><input type="checkbox" name="remember" value="1"> Remember me</label>
    @include('layouts.auth-errors')
    <button type="submit">Sign in</button>
</form>
<a class="auth-link" href="{{ route('register') }}">New here? Create an account</a>
@include('layouts.auth-shell-end')
