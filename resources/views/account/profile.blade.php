<x-layouts.account title="Profile & KYC">
    <section class="dashboard-welcome"><p class="eyebrow">YOUR ACCOUNT</p><h1>Profile & verification</h1></section>
    <div class="account-panels">
        <section class="panel-card">
            <h2>Personal details</h2>
            <form class="panel-form" method="POST" action="{{ route('account.profile.update') }}">
                @csrf @method('PUT')
                <label>Name<input name="name" value="{{ old('name', $user->name) }}" required></label>
                <label>Email<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
                <label>New password (optional)<input type="password" name="password" minlength="8"></label>
                <label>Confirm new password<input type="password" name="password_confirmation" minlength="8"></label>
                <label>Current password (required to change password)<input type="password" name="current_password"></label>
                <button class="panel-button">Save profile</button>
            </form>
        </section>
        <section class="panel-card">
            <h2>KYC verification</h2>
            <p class="kyc-status">Status: <strong>{{ str_replace('_', ' ', ucfirst($user->kyc_status)) }}</strong></p>
            @if($user->kyc_admin_note)<p class="kyc-note">{{ $user->kyc_admin_note }}</p>@endif
            <p>Upload a JPG, PNG, or PDF document (up to 6 MB) for admin review.</p>
            <form class="panel-form" method="POST" action="{{ route('account.kyc') }}" enctype="multipart/form-data">
                @csrf
                <label>Identity document<input type="file" name="document" accept=".jpg,.jpeg,.png,.pdf" required></label>
                <button class="panel-button">Submit for review</button>
            </form>
        </section>
    </div>
</x-layouts.account>
