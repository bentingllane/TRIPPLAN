@extends('layouts.app')
@section('title', 'Backup & restore')
@section('content')
<style>
    .backup-page{max-width:1100px;margin:0 auto;display:grid;gap:22px;color:#17384b}.backup-hero{padding:28px 32px;border-radius:20px;color:#f5ffff;background:linear-gradient(115deg,#103c48,#126d70 68%,#37a995)}.backup-hero span{font-size:10px;font-weight:800;letter-spacing:.13em;text-transform:uppercase;color:#9de1d7}.backup-hero h1{margin:8px 0;font-size:clamp(26px,4vw,36px)}.backup-hero p{margin:0;color:#d1e9e8}.backup-card{padding:22px;border:1px solid #dfe9ec;border-radius:16px;background:#fff;box-shadow:0 8px 22px #123e4b08}.backup-card h2{margin:0 0 8px;font-size:17px}.backup-card>p{margin:0 0 16px;color:#71858e;font-size:13px}.backup-create{min-height:42px;padding:0 16px;border:0;border-radius:9px;color:#fff;background:#087d79;font:inherit;font-size:12px;font-weight:800;cursor:pointer}.backup-create:hover{background:#096c69}.backup-notice{padding:13px 15px;border-radius:10px;color:#754b13;background:#fff8e7;font-size:12px;line-height:1.5}.backup-success{padding:12px 15px;border:1px solid #b9e5d2;border-radius:10px;color:#176548;background:#f0fbf5}.backup-error{padding:12px 15px;border:1px solid #efb9bf;border-radius:10px;color:#8b2936;background:#fff3f4}.backup-table{width:100%;border-collapse:collapse;font-size:12px}.backup-table th,.backup-table td{padding:13px 10px;border-bottom:1px solid #edf1f2;text-align:left;vertical-align:top}.backup-table th{color:#6c818b;font-size:10px;text-transform:uppercase;letter-spacing:.06em}.backup-table td:first-child{font-weight:750;overflow-wrap:anywhere}.backup-actions{display:flex;flex-wrap:wrap;gap:8px}.backup-download,.backup-restore{min-height:34px;padding:0 10px;border:1px solid #d8e4e6;border-radius:8px;color:#176d69;background:#fff;text-decoration:none;font:inherit;font-size:10px;font-weight:800;cursor:pointer}.backup-restore{border-color:#efb9bf;color:#8b2936}.restore-fields{display:grid;gap:7px;min-width:190px}.restore-fields input{min-width:0;width:100%;min-height:34px;padding:0 9px;border:1px solid #dce5e7;border-radius:7px;font:inherit;font-size:11px}.backup-empty{padding:20px;color:#82929a;font-size:12px}.backup-table-wrap{overflow-x:auto}
    @media(max-width:700px){.backup-hero{padding:22px}.backup-card{padding:16px}.backup-table{min-width:750px}}
</style>
<main class="backup-page">
    <header class="backup-hero"><span>Admin data protection</span><h1>Backup &amp; restore</h1><p>Download encrypted PostgreSQL snapshots and restore the system from a saved snapshot.</p></header>

    @if (session('status'))<div class="backup-success" role="status">{{ session('status') }}</div>@endif
    @error('backup')<div class="backup-error" role="alert">{{ $message }}</div>@enderror
    @error('restore')<div class="backup-error" role="alert">{{ $message }}</div>@enderror

    <section class="backup-card">
        <h2>Create a backup</h2>
        <p>The database snapshot is encrypted with the app's AES key and saved in private server storage.</p>
        <form method="POST" action="{{ route('admin.backups.create') }}">@csrf<button class="backup-create" type="submit">Create encrypted backup</button></form>
    </section>

    <section class="backup-card">
        <h2>Saved backups</h2>
        <p class="backup-notice"><strong>Restore replaces current database contents.</strong> Confirm with your Admin password and type <code>RESTORE</code> to proceed. Keep a copy of your current data first.</p>
        <div class="backup-table-wrap"><table class="backup-table"><thead><tr><th>Backup file</th><th>Created</th><th>File size</th><th>Actions</th></tr></thead><tbody>
            @forelse ($backups as $backup)
                <tr><td>{{ $backup['filename'] }}</td><td>{{ date('M j, Y g:i A', $backup['created_at']) }}</td><td>{{ number_format($backup['size'] / 1024, 1) }} KB - AES encrypted</td><td><div class="backup-actions"><a class="backup-download" href="{{ route('admin.backups.download', $backup['filename']) }}">Download</a><form method="POST" action="{{ route('admin.backups.restore', $backup['filename']) }}" class="restore-fields" onsubmit="return confirm('This replaces the current database. Continue only if you have selected the correct backup.');">@csrf<input type="password" name="current_password" placeholder="Admin password" autocomplete="current-password" required><input type="text" name="confirmation" placeholder="Type RESTORE" autocomplete="off" required><button class="backup-restore" type="submit">Restore this backup</button></form></div></td></tr>
            @empty<tr><td colspan="4" class="backup-empty">No backups created yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
</main>
@endsection
