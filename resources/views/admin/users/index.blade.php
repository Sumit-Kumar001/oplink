<x-layouts.admin title="Users">
    <section class="panel-content">
        <div class="panel-heading"><div><p class="eyebrow">CUSTOMERS</p><h1>Users</h1></div></div>
        <form class="admin-search" method="GET"><input name="search" value="{{ request('search') }}" placeholder="Find by name or email"><button class="panel-button">Search</button></form>
        <div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Account</th><th>KYC</th><th>Orders</th><th></th></tr></thead><tbody>
        @forelse($users as $user)
            <tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->is_admin ? 'Admin' : 'Customer' }}</td><td><span class="status-pill {{ $user->is_active ? '' : 'status-off' }}">{{ $user->is_active ? 'Active' : 'Deactivated' }}</span></td><td>{{ str_replace('_', ' ', ucfirst($user->kyc_status)) }}</td><td>{{ $user->orders_count }}</td><td><a href="{{ route('admin.users.edit', $user) }}">Manage</a></td></tr>
        @empty<tr><td colspan="7">No users found.</td></tr>@endforelse
        </tbody></table></div>
        {{ $users->links() }}
    </section>
</x-layouts.admin>
