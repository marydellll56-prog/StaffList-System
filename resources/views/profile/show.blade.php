@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="bp-page-hd" style="margin-bottom:1.5rem;">
    <h1>My Profile</h1>
    <div class="bp-crumb">Dashboard <span>/ Profile</span></div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                @if(Auth::user()->profile_picture)
                    <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" 
                         alt="Profile" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 1rem; border: 3px solid #d4608a;">
                @else
                    <div style="width: 120px; height: 120px; margin: 0 auto 1rem; background: #f0c0d8; 
                               border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid #d4608a;">
                        <i class="fas fa-user fa-3x" style="color: #a04070;"></i>
                    </div>
                @endif
                <h4 style="color: #a04070; margin-bottom: 0.5rem;">{{ Auth::user()->name }}</h4>
                <p class="text-muted mb-3">{{ Auth::user()->email }}</p>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Profile Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" style="color: #c07090; font-weight: 600;">Full Name</label>
                        <p class="text-muted">{{ Auth::user()->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="color: #c07090; font-weight: 600;">Email Address</label>
                        <p class="text-muted">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" style="color: #c07090; font-weight: 600;">Gender</label>
                        <p class="text-muted">{{ Auth::user()->gender ? ucfirst(Auth::user()->gender) : 'Not specified' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="color: #c07090; font-weight: 600;">Phone</label>
                        <p class="text-muted">{{ Auth::user()->phone ?? 'Not specified' }}</p>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color: #c07090; font-weight: 600;">Address</label>
                    <p class="text-muted">{{ Auth::user()->address ?? 'Not specified' }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color: #c07090; font-weight: 600;">Account Role</label>
                    <p class="text-muted">
                        @if(Auth::user()->role === 'admin')
                            <span class="badge" style="background-color: #d4608a; color: #fff5f9;">Admin</span>
                        @else
                            <span class="badge" style="background-color: #f7d6e4; color: #a04070;">User</span>
                        @endif
                    </p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color: #c07090; font-weight: 600;">Member Since</label>
                    <p class="text-muted">{{ Auth::user()->created_at->format('F d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection