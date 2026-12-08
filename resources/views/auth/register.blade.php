@include('layouts.auth-shell-start', ['title' => 'Create account'])
<h1>Create account</h1>
<p>Join OPLINK and keep track of every order.</p>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <label>Full name<input name="name" value="{{ old('name') }}" required></label>
    <label>Email address<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Password<input type="password" name="password" required minlength="6"></label>
    <label>Confirm password<input type="password" name="password_confirmation" required minlength="6"></label>
    @include('layouts.auth-errors')
    <button type="submit">Create account</button>
</form>
<a class="auth-link" href="{{ route('login') }}">Already have an account? Sign in</a>
@include('layouts.auth-shell-end')
