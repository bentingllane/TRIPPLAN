@extends('layouts.app')
@section('title', 'Admin access required')
@section('content')
<style>
    .staff-access-notice{max-width:760px;margin:48px auto;padding:30px;border:1px solid #f1d89d;border-radius:18px;background:#fff9e9;color:#5c4515;box-shadow:0 12px 30px #5c451510}.staff-access-notice__icon{display:grid;place-items:center;width:44px;height:44px;margin-bottom:16px;border-radius:14px;background:#ffefc8;color:#91630b;font-size:22px;font-weight:800}.staff-access-notice h1{margin:0 0 9px;font-size:clamp(24px,4vw,32px)}.staff-access-notice p{margin:0;color:#78663d;line-height:1.65}.staff-access-notice a{display:inline-flex;align-items:center;min-height:40px;margin-top:20px;padding:0 14px;border-radius:9px;background:#1769c2;color:#fff;text-decoration:none;font-size:13px;font-weight:750}.staff-access-notice a:hover{background:#1059a9}
    html[data-theme="dark"] .staff-access-notice{border-color:#65552f;background:#2b291e;color:#f4dfae}.dark-mode .staff-access-notice p{color:#d0c19c}
</style>
<section class="staff-access-notice" role="alert" aria-labelledby="staff-access-title">
    <div class="staff-access-notice__icon" aria-hidden="true">!</div>
    <h1 id="staff-access-title">Admin access required</h1>
    <p>This section is for Admin accounts only. Your Staff account can see the Administration menu, but it cannot open or manage Admin pages.</p>
    <a href="{{ route('staff.dashboard') }}">Back to Staff workspace</a>
</section>
@endsection
