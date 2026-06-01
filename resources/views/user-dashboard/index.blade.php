@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="bp-page-hd" style="margin-bottom:1.5rem;">
    <h1>Welcome, {{ Auth::user()->name }}! 👋</h1>
    <div class="bp-crumb">Home <span>/ Dashboard</span></div>
</div>

<!-- Quick Stats -->
<div class="bp-stats">
    <div class="bp-stat">
        <div class="bp-stat-lbl">Your Profile</div>
        <div class="bp-stat-val">📋</div>
        <div class="bp-stat-sub">View & edit profile</div>
    </div>
    <div class="bp-stat">
        <div class="bp-stat-lbl">My Tasks</div>
        <div class="bp-stat-val">📝</div>
        <div class="bp-stat-sub">Manage your work</div>
    </div>
    <div class="bp-stat">
        <div class="bp-stat-lbl">Staff Directory</div>
        <div class="bp-stat-val" style="font-size:1.5rem;">{{ $totalStaff }}</div>
        <div class="bp-stat-sub">Team members</div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card" style="cursor: pointer; transition: all 0.3s;" onmouseover="this.style.boxShadow='0 8px 20px rgba(212,96,138,0.25)'" onmouseout="this.style.boxShadow='none'">
            <div class="card-body text-center">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">👤</div>
                <h5 style="color: #a04070;">View Profile</h5>
                <p class="text-muted mb-3">See your account details</p>
                <a href="{{ route('profile.show') }}" class="btn btn-primary btn-sm">View</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card" style="cursor: pointer; transition: all 0.3s;" onmouseover="this.style.boxShadow='0 8px 20px rgba(212,96,138,0.25)'" onmouseout="this.style.boxShadow='none'">
            <div class="card-body text-center">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">✏️</div>
                <h5 style="color: #a04070;">Edit Profile</h5>
                <p class="text-muted mb-3">Update your information</p>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">Edit</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card" style="cursor: pointer; transition: all 0.3s;" onmouseover="this.style.boxShadow='0 8px 20px rgba(212,96,138,0.25)'" onmouseout="this.style.boxShadow='none'">
            <div class="card-body text-center">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">📝</div>
                <h5 style="color: #a04070;">My Tasks</h5>
                <p class="text-muted mb-3">View your tasks</p>
                <a href="#" class="btn btn-primary btn-sm">View</a>
            </div>
        </div>
    </div>
</div>

<!-- Information Cards -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">📊 Account Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr>
                        <td style="color: #c07090; font-weight: 600;">Name:</td>
                        <td>{{ Auth::user()->name }}</td>
                    </tr>
                    <tr>
                        <td style="color: #c07090; font-weight: 600;">Email:</td>
                        <td>{{ Auth::user()->email }}</td>
                    </tr>
                    <tr>
                        <td style="color: #c07090; font-weight: 600;">Role:</td>
                        <td><span class="badge" style="background-color: #f7d6e4; color: #a04070;">User</span></td>
                    </tr>
                    <tr>
                        <td style="color: #c07090; font-weight: 600;">Member Since:</td>
                        <td>{{ Auth::user()->created_at->format('M d, Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">💡 Quick Tips</h5>
            </div>
            <div class="card-body" style="font-size: 0.9rem;">
                <ul style="padding-left: 1.5rem;">
                    <li class="mb-2">Keep your profile information up to date</li>
                    <li class="mb-2">Check your tasks regularly</li>
                    <li class="mb-2">Update your profile picture for better team recognition</li>
                    <li>Contact admin for any questions</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection