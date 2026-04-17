{{-- FILE: resources/views/admin/users/index.blade.php --}}
@extends('admin.layouts.sidebar')
@section('title', 'Users')
@section('content')

<div class="page-header">
    <h1 class="admin-page-title">Users</h1>
    <div style="display:flex; gap:10px;">
        <span class="role-badge-admin">Admin: {{ $adminCount }}</span>
        <span class="role-badge-customer">Customer: {{ $customerCount }}</span>
    </div>
</div>

{{-- Filter Tab --}}
<div class="filter-tabs">
    <a href="{{ route('admin.users.index') }}"
       class="filter-tab {{ !request('role') ? 'active' : '' }}">
        Semua ({{ $totalUsers }})
    </a>
    <a href="{{ route('admin.users.index') }}?role=admin"
       class="filter-tab {{ request('role') === 'admin' ? 'active' : '' }}">
        Admin ({{ $adminCount }})
    </a>
    <a href="{{ route('admin.users.index') }}?role=customer"
       class="filter-tab {{ request('role') === 'customer' ? 'active' : '' }}">
        Customer ({{ $customerCount }})
    </a>
</div>

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>NO</th>
                <th>NAMA</th>
                <th>EMAIL</th>
                <th>TELEPON</th>
                <th>ROLE</th>
                <th>BERGABUNG</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $i => $user)
            <tr>
                <td>{{ $users->firstItem() + $i }}</td>
                <td><strong>{{ $user->name }}</strong></td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone_number ?? '-' }}</td>
                <td>
                    @if($user->role === 'admin')
                        <span class="role-badge-admin">Admin</span>
                    @else
                        <span class="role-badge-customer">Customer</span>
                    @endif
                </td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    <div class="action-btns">
                        @if($user->role !== 'admin')
                        <form action="{{ route('admin.users.destroy', $user->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                        @else
                        <span style="font-size:12px; color:var(--gray-mid);">—</span>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="table-empty">Belum ada user</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="table-pagination">{{ $users->appends(request()->query())->links() }}</div>
</div>

@endsection