@include('layouts.auth-shell-start', ['title' => 'Admin registration'])
<h1>Admin registration</h1>
@if(config('services.admin_registration_key'))
    <p>Admin registration requires the private key configured by the site owner.</p>
<form method="POST" action="{{ route('admin.register.submit') }}">
    @csrf
    <label>Full name<input name="name" value="{{ old('name') }}" required></label>
    <label>Email address<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Admin invite key<input type="password" name="registration_key" required></label>
    <label>Password (10+ characters)<input type="password" name="password" required minlength="10"></label>
    <label>Confirm password<input type="password" name="password_confirmation" required minlength="10"></label>
    @include('layouts.auth-errors')
    <button type="submit">Create admin account</button>
</form>
@else
    <p>Web admin registration is currently disabled because no invite key is configured.</p>
    <div class="auth-errors">
        <p>To create the first administrator, run <code>php artisan admin:create</code> from the project folder.</p>
        <p>To enable invite-key registration, set <code>ADMIN_REGISTRATION_KEY</code> in your local <code>.env</code> file, then run <code>php artisan config:clear</code>.</p>
    </div>
@endif
<a class="auth-link" href="{{ route('admin.login') }}">Already registered? Admin sign in</a>
@include('layouts.auth-shell-end')
