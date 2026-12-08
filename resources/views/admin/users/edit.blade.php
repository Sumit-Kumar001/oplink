<x-layouts.admin title="Manage user">
    <section class="panel-content narrow-panel">
        <div class="panel-heading"><div><p class="eyebrow">USER ACCOUNT</p><h1>Manage {{ $user->name }}</h1></div><a class="secondary-button" href="{{ route('admin.users') }}">Back to users</a></div>
        <div class="panel-card user-summary"><span>{{ $user->orders_count }} orders</span><span>KYC: {{ str_replace('_', ' ', ucfirst($user->kyc_status)) }}</span>
            @if($user->kyc_document_path)<a href="{{ route('admin.users.kyc', $user) }}">Download KYC document</a>@endif
        </div>
        <form class="panel-form" method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf @method('PUT')
            <label>Name<input name="name" value="{{ old('name', $user->name) }}" required></label>
            <label>Email<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
            <label>Role<select name="is_admin"><option value="0" @selected(!$user->is_admin)>Customer</option><option value="1" @selected($user->is_admin)>Administrator</option></select></label>
            <label>Account status<select name="is_active"><option value="1" @selected($user->is_active)>Active</option><option value="0" @selected(!$user->is_active)>Deactivated</option></select></label>
            <label>KYC status<select name="kyc_status">@foreach(['not_submitted','pending','approved','rejected'] as $status)<option value="{{ $status }}" @selected($user->kyc_status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>@endforeach</select></label>
            <label>Note to customer<textarea name="kyc_admin_note" rows="3">{{ old('kyc_admin_note', $user->kyc_admin_note) }}</textarea></label>
            <button class="panel-button">Save user</button>
        </form>
    </section>
</x-layouts.admin>
