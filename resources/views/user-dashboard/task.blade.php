@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="bp-page-hd" style="margin-bottom:1.5rem;">
    <h1>My Tasks 📝</h1>
    <div class="bp-crumb">Dashboard <span>/ My Tasks</span></div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Your Task List</h5>
    </div>
    <div class="card-body">
        <div style="text-align: center; padding: 3rem 1rem; color: #c090a8;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📋</div>
            <h5 style="color: #a04070; margin-bottom: 0.5rem;">No tasks yet</h5>
            <p>Check back later or contact your admin to assign tasks to you.</p>
        </div>
    </div>
</div>
@endsection