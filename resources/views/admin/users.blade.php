@extends('layouts.app')

@section('title', 'Manage users')

@section('content')
    <style>
        .user-management { display:grid; gap:22px; }
        .user-management-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:16px; }
        .user-management-heading h1 { margin:0; }
        .user-management-heading p { margin:8px 0 0; color:#667b91; }
        .user-role-summary { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:14px; }
        .user-role-card { display:grid; gap:7px; padding:17px 19px; border:1px solid #dce7ec; border-radius:14px; background:#fff; }
        .user-role-card span { color:#667b91; font-size:12px; font-weight:700; }
        .user-role-card strong { color:#143d4b; font-size:25px; line-height:1; }
        .user-management-toolbar { display:flex; align-items:flex-end; justify-content:space-between; gap:14px; }
        .user-role-filter { display:flex; align-items:flex-end; flex-wrap:wrap; gap:9px; }
        .user-role-filter label { display:grid; gap:6px; color:#52677b; font-size:12px; font-weight:700; }
        .user-role-filter select, .user-role-filter button, .user-role-action select, .user-role-action button { min-height:38px; padding:0 11px; border:1px solid #d3e0e7; border-radius:9px; background:#fff; color:#17384d; font:inherit; }
        .user-role-filter button, .user-role-action button { border-color:#0879df; color:#fff; background:#0879df; font-size:12px; font-weight:750; cursor:pointer; }
        .user-table-count { color:#667b91; font-size:12px; }
        .user-table-wrap { overflow-x:auto; border:1px solid #dce7ec; border-radius:14px; background:#fff; }
        .user-table { width:100%; border-collapse:collapse; min-width:850px; }
        .user-table th, .user-table td { padding:14px 16px; border-bottom:1px solid #edf1f4; text-align:left; }
        .user-table th { color:#60748a; background:#f7fafb; font-size:11px; font-weight:800; letter-spacing:.06em; text-transform:uppercase; }
        .user-table tr:last-child td { border-bottom:0; }
        .user-table td { color:#18344f; font-size:13px; }
        .user-role-badge { display:inline-flex; align-items:center; min-height:25px; padding:0 10px; border-radius:999px; font-size:11px; font-weight:800; }
        .user-role-admin { color:#1458a6; background:#e6f2ff; }
        .user-role-staff { color:#8a5a05; background:#fff3d9; }
        .user-role-user { color:#14735a; background:#def7ed; }
        .user-role-pending { color:#8a5a05; background:#fff3d9; }
        .user-role-rejected { color:#9f2637; background:#fff0f1; }
        .user-role-action { display:flex; align-items:center; gap:8px; }
        .user-approval-actions { display:grid; gap:7px; min-width:190px; }
        .user-approval-actions form { display:flex; align-items:center; gap:7px; }
        .user-approval-actions select { min-height:34px; padding:0 8px; border:1px solid #d3e0e7; border-radius:8px; color:#17384d; background:#fff; }
        .user-approval-actions button { min-height:34px; padding:0 10px; border:1px solid #0879df; border-radius:8px; color:#fff; background:#0879df; font-size:11px; font-weight:750; cursor:pointer; }
        .user-approval-actions .reject { border-color:#e7b9bf; color:#9f2637; background:#fff4f5; }
        .user-account-controls { display:grid; gap:7px; min-width:180px; }
        .user-account-controls form { margin:0; }
        .user-account-controls button { min-height:32px; padding:0 9px; border:1px solid #b7dfce; border-radius:8px; color:#176548; background:#effbf5; font:inherit; font-size:10px; font-weight:750; cursor:pointer; }
        .user-account-controls select { min-height:32px; padding:0 8px; border:1px solid #d3e0e7; border-radius:8px; color:#17384d; background:#fff; }
        .user-account-controls button.danger { border-color:#e7b9bf; color:#9f2637; background:#fff4f5; }
        .user-role-action button { min-height:34px; }
        .user-account-current { color:#74869a; font-size:12px; }
        .user-management-alert { padding:12px 14px; border:1px solid #f0c5c5; border-radius:10px; color:#992e2e; background:#fff5f5; }
        .user-management-status { padding:12px 14px; border:1px solid #b6e1d0; border-radius:10px; color:#176548; background:#effbf5; }
        .user-table-empty { padding:32px 16px !important; color:#667b91 !important; text-align:center !important; }
        @media (max-width:760px) {
            .user-role-summary { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .user-management-toolbar { align-items:stretch; flex-direction:column; }
            .user-role-filter { align-items:flex-end; }
            .user-role-filter label { flex:1; }
            .user-role-filter select { width:100%; }
        }
    </style>

    <section class="user-management">
        <header class="user-management-heading">
            <div>
                <h1>Manage users</h1>
                <p>Approve new accounts and assign Admin, Staff, or User access.</p>
            </div>
        </header>

        @if (session('status'))
            <p class="user-management-status" role="status">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <div class="user-management-alert" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="user-role-summary" aria-label="User role counts">
            <div class="user-role-card"><span>All accounts</span><strong>{{ number_format($userCount) }}</strong></div>
            <div class="user-role-card"><span>Admins</span><strong>{{ number_format($roleCounts->get('admin', 0)) }}</strong></div>
            <div class="user-role-card"><span>Staff</span><strong>{{ number_format($roleCounts->get('staff', 0)) }}</strong></div>
            <div class="user-role-card"><span>Users</span><strong>{{ number_format($roleCounts->get('user', 0)) }}</strong></div>
            <div class="user-role-card"><span>Awaiting approval</span><strong>{{ number_format($pendingApprovalCount) }}</strong></div>
        </div>

        <div class="user-management-toolbar">
            <form class="user-role-filter" method="GET" action="{{ route('admin.users.index') }}">
                <label for="role-filter">Filter by role
                    <select id="role-filter" name="role">
                        <option value="all" @selected($roleFilter === 'all')>All roles</option>
                        <option value="admin" @selected($roleFilter === 'admin')>Admin</option>
                        <option value="staff" @selected($roleFilter === 'staff')>Staff</option>
                        <option value="user" @selected($roleFilter === 'user')>User</option>
                    </select>
                </label>
                <label for="status-filter">Account status
                    <select id="status-filter" name="status">
                        <option value="all" @selected($statusFilter === 'all')>All statuses</option>
                        <option value="approved" @selected($statusFilter === 'approved')>Active</option>
                        <option value="pending" @selected($statusFilter === 'pending')>Pending</option>
                        <option value="deactivated" @selected($statusFilter === 'deactivated')>Deactivated</option>
                        <option value="rejected" @selected($statusFilter === 'rejected')>Rejected</option>
                        <option value="deleted" @selected($statusFilter === 'deleted')>Deleted</option>
                    </select>
                </label>
                <button type="submit">Filter</button>
            </form>
            <span class="user-table-count">Showing {{ $users->count() }} of {{ $users->total() }} matching accounts</span>
        </div>

        <div class="user-table-wrap">
            <table class="user-table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col">Account status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span @class(['user-role-badge', 'user-role-admin' => $user->role === 'admin', 'user-role-staff' => $user->role === 'staff', 'user-role-user' => $user->role === 'user'])>{{ ucfirst($user->role) }}</span></td>
                            <td><span @class(['user-role-badge', 'user-role-pending' => $user->account_status === 'pending' || $user->account_status === 'deactivated', 'user-role-user' => $user->account_status === 'approved', 'user-role-rejected' => $user->account_status === 'rejected' || $user->trashed()])>{{ $user->trashed() ? 'Deleted' : ($user->account_status === 'approved' ? 'Active' : ucfirst($user->account_status)) }}</span></td>
                            <td>
                                @if ($user->trashed())
                                    <form class="user-account-controls" method="POST" action="{{ route('admin.users.restore', ['userId' => $user->id]) }}" onsubmit="return confirm('Restore this account and its saved data?')">
                                        @csrf @method('PATCH')<button type="submit">Restore account &amp; data</button>
                                    </form>
                                @elseif ($user->account_status === 'pending')
                                    <div class="user-approval-actions">
                                        <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                            @csrf @method('PATCH')
                                            <label class="sr-only" for="approve-role-{{ $user->id }}">Role after approval for {{ $user->name }}</label>
                                            <select id="approve-role-{{ $user->id }}" name="role"><option value="user">User</option><option value="staff">Staff</option><option value="admin">Admin</option></select>
                                            <button type="submit">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.reject', $user) }}" onsubmit="return confirm('Reject this account request?')">
                                            @csrf @method('PATCH')<button class="reject" type="submit">Reject request</button>
                                        </form>
                                    </div>
                                @elseif ($user->account_status === 'deactivated')
                                    <div class="user-account-controls">
                                        <form method="POST" action="{{ route('admin.users.reactivate', $user) }}">@csrf @method('PATCH')<button type="submit">Reactivate account</button></form>
                                        @if ($user->role !== 'admin' || auth()->user()->is($user))<form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Soft-delete this account? The account data will remain restorable.')">@csrf @method('DELETE')<button class="danger" type="submit">Delete account</button></form>@endif
                                    </div>
                                @elseif ($user->account_status === 'approved')
                                    <div class="user-account-controls">
                                        @if (auth()->user()->isNot($user))
                                            <form class="user-role-action" method="POST" action="{{ route('admin.users.role.update', $user) }}">
                                                @csrf @method('PATCH')
                                                <label class="sr-only" for="role-{{ $user->id }}">Role for {{ $user->name }}</label>
                                                <select id="role-{{ $user->id }}" name="role"><option value="admin" @selected($user->role === 'admin')>Admin</option><option value="staff" @selected($user->role === 'staff')>Staff</option><option value="user" @selected($user->role === 'user')>User</option></select>
                                                <button type="submit">Save role</button>
                                            </form>
                                        @else<span class="user-account-current">Current account</span>@endif
                                        @if ($user->role !== 'admin' || auth()->user()->is($user))
                                            <form method="POST" action="{{ route('admin.users.deactivate', $user) }}" onsubmit="return confirm('Deactivate this account?')">@csrf @method('PATCH')<button type="submit">Deactivate account</button></form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Soft-delete this account? The account data will remain restorable.')">@csrf @method('DELETE')<button class="danger" type="submit">Delete account</button></form>
                                        @else<span class="user-account-current">Other Admin account is protected</span>@endif
                                    </div>
                                @elseif ($user->account_status === 'rejected')
                                    <div class="user-account-controls">
                                        <form method="POST" action="{{ route('admin.users.approve', $user) }}">@csrf @method('PATCH')<label class="sr-only" for="restore-role-{{ $user->id }}">Role if approving {{ $user->name }}</label><select id="restore-role-{{ $user->id }}" name="role"><option value="user">User</option><option value="staff">Staff</option><option value="admin">Admin</option></select><button type="submit">Approve account</button></form>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Soft-delete this rejected account?')">@csrf @method('DELETE')<button class="danger" type="submit">Delete account</button></form>
                                    </div>
                                @else
                                    <span class="user-account-current">Request declined</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="user-table-empty" colspan="5">No accounts found for this role.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </section>
@endsection
