@include('layouts.auth-shell-start', ['title' => 'Admin sign in'])
<h1>Admin sign in</h1>
<p>Sign in to manage OPLINK.</p>
<form method="POST" action="{{ route('admin.login.submit') }}">
    @csrf
    <label>Email address<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Password<input type="password" name="password" required></label>
    @include('layouts.auth-errors')
    <button type="submit">Sign in to admin</button>
</form>
<a class="auth-link" href="{{ route('admin.register') }}">Register admin with an invite key</a>
@include('layouts.auth-shell-end')
