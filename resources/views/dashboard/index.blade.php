@extends('layouts.app')

@section('title', 'Dashboard - Blossom')

@section('content')
<div class="bp-page-hd" style="margin-bottom:1.5rem;">
    <h1 id="pageTitle">Overview</h1>
    <div class="bp-crumb">Dashboard <span id="pageCrumb">/ Overview</span></div>
</div>

<!-- ==================== OVERVIEW ==================== -->
<div id="sectionOverview">
    <div class="bp-stats">
        <div class="bp-stat">
            <div class="bp-stat-lbl">Total Staff</div>
            <div class="bp-stat-val">{{ $totalStaff }}</div>
            <div class="bp-stat-sub">Active members</div>
        </div>
        <div class="bp-stat">
            <div class="bp-stat-lbl">Total Users</div>
            <div class="bp-stat-val">{{ $totalUsers }}</div>
            <div class="bp-stat-sub">Registered users</div>
        </div>
        <div class="bp-stat">
            <div class="bp-stat-lbl">Departments</div>
            <div class="bp-stat-val">{{ $departments }}</div>
            <div class="bp-stat-sub">Active teams</div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Staff Distribution</h5></div>
                <div class="card-body"><canvas id="staffChart" style="max-height:250px;"></canvas></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Users vs Staff</h5></div>
                <div class="card-body"><canvas id="comparisonChart" style="max-height:250px;"></canvas></div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== STAFF & USERS ==================== -->
<div id="sectionStaff" style="display:none;">

    {{-- STAFF TABLE --}}
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="bp-card-hd">
            <div>
                <div class="bp-card-title">👥 Staff Members</div>
                <div style="font-size:0.8rem;color:#c090a8;margin-top:2px;">Manage your team below</div>
            </div>
            <button class="bp-add-btn" onclick="openBpModal('addStaffModal')">+ Add Staff</button>
        </div>
        <table>
            <thead>
                <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>Created</th><th>Actions</th></tr>
            </thead>
            <tbody id="staffBody"></tbody>
        </table>
    </div>

    {{-- USERS TABLE --}}
    <div class="card">
        <div class="bp-card-hd">
            <div>
                <div class="bp-card-title">🧑‍💻 Users</div>
                <div style="font-size:0.8rem;color:#c090a8;margin-top:2px;">Manage registered users below</div>
            </div>
            <button class="bp-add-btn" onclick="openBpModal('addUserModal')">+ Add User</button>
        </div>
        <table>
            <thead>
                <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th></tr>
            </thead>
            <tbody id="usersBody"></tbody>
        </table>
    </div>

</div>

<!-- ==================== STAFF MODALS ==================== -->
<div class="bp-modal-bg" id="addStaffModal">
    <div class="bp-modal">
        <div class="bp-modal-hd">
            <h3>Add New Staff</h3>
            <button class="bp-modal-close" onclick="closeBpModal('addStaffModal')">✕</button>
        </div>
        <div class="bp-modal-body">
            <label class="m-label">Full Name</label>
            <input class="m-input" id="sName" type="text" placeholder="John Doe" />
            <label class="m-label">Email Address</label>
            <input class="m-input" id="sEmail" type="email" placeholder="john@example.com" />
            <label class="m-label">Phone</label>
            <input class="m-input" id="sPhone" type="text" placeholder="+1234567890" />
            <label class="m-label">Gender</label>
            <select class="m-input" id="sGender">
                <option value="">Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
            <label class="m-label">Address</label>
            <input class="m-input" id="sAddress" type="text" placeholder="123 Main St" />
        </div>
        <div class="bp-modal-ft">
            <button class="btn-cancel" onclick="closeBpModal('addStaffModal')">Cancel</button>
            <button class="btn-save" onclick="addStaff()">Add Staff</button>
        </div>
    </div>
</div>

<div class="bp-modal-bg" id="editStaffModal">
    <div class="bp-modal">
        <div class="bp-modal-hd">
            <h3>Edit Staff</h3>
            <button class="bp-modal-close" onclick="closeBpModal('editStaffModal')">✕</button>
        </div>
        <div class="bp-modal-body">
            <label class="m-label">Full Name</label>
            <input class="m-input" id="esName" type="text" />
            <label class="m-label">Email Address</label>
            <input class="m-input" id="esEmail" type="email" />
            <label class="m-label">Phone</label>
            <input class="m-input" id="esPhone" type="text" />
            <label class="m-label">Gender</label>
            <select class="m-input" id="esGender">
                <option value="">Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
            <label class="m-label">Address</label>
            <input class="m-input" id="esAddress" type="text" />
        </div>
        <div class="bp-modal-ft">
            <button class="btn-cancel" onclick="closeBpModal('editStaffModal')">Cancel</button>
            <button class="btn-save" onclick="saveStaff()">Save Changes</button>
        </div>
    </div>
</div>

<!-- ==================== USER MODALS ==================== -->
<div class="bp-modal-bg" id="addUserModal">
    <div class="bp-modal">
        <div class="bp-modal-hd">
            <h3>Add New User</h3>
            <button class="bp-modal-close" onclick="closeBpModal('addUserModal')">✕</button>
        </div>
        <div class="bp-modal-body">
            <label class="m-label">Full Name</label>
            <input class="m-input" id="uName" type="text" placeholder="Jane Doe" />
            <label class="m-label">Email Address</label>
            <input class="m-input" id="uEmail" type="email" placeholder="jane@example.com" />
            <label class="m-label">Password</label>
            <input class="m-input" id="uPassword" type="password" placeholder="••••••••" />
            <label class="m-label">Role</label>
            <select class="m-input" id="uRole">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="bp-modal-ft">
            <button class="btn-cancel" onclick="closeBpModal('addUserModal')">Cancel</button>
            <button class="btn-save" onclick="addUser()">Add User</button>
        </div>
    </div>
</div>

<div class="bp-modal-bg" id="editUserModal">
    <div class="bp-modal">
        <div class="bp-modal-hd">
            <h3>Edit User</h3>
            <button class="bp-modal-close" onclick="closeBpModal('editUserModal')">✕</button>
        </div>
        <div class="bp-modal-body">
            <label class="m-label">Full Name</label>
            <input class="m-input" id="euName" type="text" />
            <label class="m-label">Email Address</label>
            <input class="m-input" id="euEmail" type="email" />
            <label class="m-label">Role</label>
            <select class="m-input" id="euRole">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
            <label class="m-label">New Password <span style="color:#d0a0b8;font-size:0.65rem;">(leave blank to keep current)</span></label>
            <input class="m-input" id="euPassword" type="password" placeholder="••••••••" />
        </div>
        <div class="bp-modal-ft">
            <button class="btn-cancel" onclick="closeBpModal('editUserModal')">Cancel</button>
            <button class="btn-save" onclick="saveUser()">Save Changes</button>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .role-badge { display:inline-block; padding:2px 9px; border-radius:20px; font-size:0.7rem; font-weight:500; text-transform:uppercase; }
    .role-admin { background:#fde8f0; color:#d4608a; border:1px solid #f0b0cc; }
    .role-user  { background:#f0f4ff; color:#6080c0; border:1px solid #c0d0f0; }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let staff       = @json($staff);
let users       = @json($users);
let editStaffId = null;
let editUserId  = null;
let chartsInit  = false;

// ── Tab switching ──────────────────────────────────────────
function switchTab(tab) {
    const titles = { overview: 'Overview', staff: 'Staff & Users' };
    document.getElementById('sectionOverview').style.display = tab === 'overview' ? 'block' : 'none';
    document.getElementById('sectionStaff').style.display    = tab === 'staff'    ? 'block' : 'none';
    document.getElementById('pageTitle').textContent = titles[tab] || 'Overview';
    document.getElementById('pageCrumb').textContent = '/ ' + (titles[tab] || 'Overview');
    if (tab === 'staff')   { renderStaff(); renderUsers(); }
    if (tab === 'overview' && !chartsInit) { initCharts(); chartsInit = true; }
}

// ── Modal helpers (bp-modal-bg, NOT Bootstrap modal) ──────
function openBpModal(id)  { document.getElementById(id).classList.add('open'); }
function closeBpModal(id) { document.getElementById(id).classList.remove('open'); }

// ── Toast ──────────────────────────────────────────────────
function toast(msg, type = '') { bpToast(msg, type); }

function fmt(d) {
    return new Date(d).toLocaleDateString('en-US', { year:'numeric', month:'short', day:'numeric' });
}
function csrf() {
    return document.querySelector('meta[name="csrf-token"]').content;
}

// ════════════════════════════════════════════
// STAFF CRUD
// ════════════════════════════════════════════
function renderStaff() {
    const b = document.getElementById('staffBody');
    if (!staff.length) {
        b.innerHTML = `<tr><td colspan="7" style="text-align:center;padding:2rem;color:#c090b0;">No staff members yet. Click "+ Add Staff" to get started.</td></tr>`;
        return;
    }
    b.innerHTML = staff.map((u, i) => `
        <tr>
            <td class="td-id">${i + 1}</td>
            <td>👤 ${u.name}</td>
            <td>${u.email}</td>
            <td>${u.phone || 'N/A'}</td>
            <td style="text-transform:capitalize;">${u.gender || 'N/A'}</td>
            <td>${fmt(u.created_at)}</td>
            <td>
                <button class="btn-edit" onclick="openEditStaff(${u.id})">✏ Edit</button>
                <button class="btn-del"  onclick="delStaff(${u.id})">🗑 Delete</button>
            </td>
        </tr>`).join('');
}

async function addStaff() {
    const n = document.getElementById('sName').value.trim();
    const e = document.getElementById('sEmail').value.trim();
    const p = document.getElementById('sPhone').value.trim();
    const g = document.getElementById('sGender').value;
    const a = document.getElementById('sAddress').value.trim();
    if (!n || !e) { toast('Please fill in name and email.', 'err'); return; }
    try {
        const res  = await fetch('/staff-api', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf() },
            body: JSON.stringify({ name:n, email:e, phone:p, gender:g, address:a })
        });
        const data = await res.json();
        if (data.success) {
            staff.push(data.staff);
            renderStaff();
            closeBpModal('addStaffModal');
            ['sName','sEmail','sPhone','sAddress'].forEach(id => document.getElementById(id).value = '');
            document.getElementById('sGender').value = '';
            toast('Staff "' + n + '" added!');
        } else { toast(data.message || 'Error adding staff.', 'err'); }
    } catch(err) { toast('Network error: ' + err.message, 'err'); }
}

function openEditStaff(id) {
    const s = staff.find(x => x.id === id);
    if (!s) return;
    editStaffId = id;
    document.getElementById('esName').value    = s.name;
    document.getElementById('esEmail').value   = s.email;
    document.getElementById('esPhone').value   = s.phone   || '';
    document.getElementById('esGender').value  = s.gender  || '';
    document.getElementById('esAddress').value = s.address || '';
    openBpModal('editStaffModal');
}

async function saveStaff() {
    const n = document.getElementById('esName').value.trim();
    const e = document.getElementById('esEmail').value.trim();
    const p = document.getElementById('esPhone').value.trim();
    const g = document.getElementById('esGender').value;
    const a = document.getElementById('esAddress').value.trim();
    if (!n || !e) { toast('Please fill in name and email.', 'err'); return; }
    try {
        const res  = await fetch(`/staff-api/${editStaffId}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf() },
            body: JSON.stringify({ name:n, email:e, phone:p, gender:g, address:a })
        });
        const data = await res.json();
        if (data.success) {
            const idx = staff.findIndex(x => x.id === editStaffId);
            if (idx !== -1) staff[idx] = data.staff;
            renderStaff();
            closeBpModal('editStaffModal');
            toast('Staff "' + n + '" updated!');
        } else { toast(data.message || 'Error updating staff.', 'err'); }
    } catch(err) { toast('Network error: ' + err.message, 'err'); }
}

async function delStaff(id) {
    const s = staff.find(x => x.id === id);
    if (!confirm(`Delete "${s.name}"? This cannot be undone.`)) return;
    try {
        const res  = await fetch(`/staff-api/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrf() }
        });
        const data = await res.json();
        if (data.success) {
            staff = staff.filter(x => x.id !== id);
            renderStaff();
            toast('"' + s.name + '" removed.', 'warn');
        } else { toast(data.message || 'Error deleting staff.', 'err'); }
    } catch(err) { toast('Network error: ' + err.message, 'err'); }
}

// ════════════════════════════════════════════
// USERS CRUD
// ════════════════════════════════════════════
function renderUsers() {
    const b = document.getElementById('usersBody');
    if (!users.length) {
        b.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:2rem;color:#c090b0;">No users yet. Click "+ Add User" to get started.</td></tr>`;
        return;
    }
    b.innerHTML = users.map((u, i) => `
        <tr>
            <td class="td-id">${i + 1}</td>
            <td>🧑‍💻 ${u.name}</td>
            <td>${u.email}</td>
            <td><span class="role-badge role-${u.role}">${u.role}</span></td>
            <td>${fmt(u.created_at)}</td>
            <td>
                <button class="btn-edit" onclick="openEditUser(${u.id})">✏ Edit</button>
                <button class="btn-del"  onclick="delUser(${u.id})">🗑 Delete</button>
            </td>
        </tr>`).join('');
}

async function addUser() {
    const n  = document.getElementById('uName').value.trim();
    const e  = document.getElementById('uEmail').value.trim();
    const pw = document.getElementById('uPassword').value;
    const r  = document.getElementById('uRole').value;
    if (!n || !e || !pw) { toast('Name, email and password are required.', 'err'); return; }
    try {
        const res  = await fetch('/users-api', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf() },
            body: JSON.stringify({ name:n, email:e, password:pw, role:r })
        });
        const data = await res.json();
        if (data.success) {
            users.push(data.user);
            renderUsers();
            closeBpModal('addUserModal');
            ['uName','uEmail','uPassword'].forEach(id => document.getElementById(id).value = '');
            document.getElementById('uRole').value = 'user';
            toast('User "' + n + '" added!');
        } else { toast(data.message || 'Error adding user.', 'err'); }
    } catch(err) { toast('Network error: ' + err.message, 'err'); }
}

function openEditUser(id) {
    const u = users.find(x => x.id === id);
    if (!u) return;
    editUserId = id;
    document.getElementById('euName').value     = u.name;
    document.getElementById('euEmail').value    = u.email;
    document.getElementById('euPassword').value = '';
    document.getElementById('euRole').value     = u.role;
    openBpModal('editUserModal');
}

async function saveUser() {
    const n  = document.getElementById('euName').value.trim();
    const e  = document.getElementById('euEmail').value.trim();
    const pw = document.getElementById('euPassword').value;
    const r  = document.getElementById('euRole').value;
    if (!n || !e) { toast('Name and email are required.', 'err'); return; }
    try {
        const payload = { name:n, email:e, role:r };
        if (pw) payload.password = pw;
        const res  = await fetch(`/users-api/${editUserId}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf() },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            const idx = users.findIndex(x => x.id === editUserId);
            if (idx !== -1) users[idx] = data.user;
            renderUsers();
            closeBpModal('editUserModal');
            toast('User "' + n + '" updated!');
        } else { toast(data.message || 'Error updating user.', 'err'); }
    } catch(err) { toast('Network error: ' + err.message, 'err'); }
}

async function delUser(id) {
    const u = users.find(x => x.id === id);
    if (!confirm(`Delete user "${u.name}"? This cannot be undone.`)) return;
    try {
        const res  = await fetch(`/users-api/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrf() }
        });
        const data = await res.json();
        if (data.success) {
            users = users.filter(x => x.id !== id);
            renderUsers();
            toast('"' + u.name + '" removed.', 'warn');
        } else { toast(data.message || 'Error deleting user.', 'err'); }
    } catch(err) { toast('Network error: ' + err.message, 'err'); }
}

// ── Charts ─────────────────────────────────────────────────
function initCharts() {
    new Chart(document.getElementById('staffChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Total Staff','Remaining Quota'],
            datasets: [{ data: [{{ $totalStaff }}, {{ max(10 - $totalStaff, 0) }}], backgroundColor: ['#d4608a','#f0c0d8'] }]
        },
        options: { responsive: true, maintainAspectRatio: true }
    });
    new Chart(document.getElementById('comparisonChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Users','Staff'],
            datasets: [{ label: 'Count', data: [{{ $totalUsers }}, {{ $totalStaff }}], backgroundColor: ['#f7d6e4','#d4608a'] }]
        },
        options: { responsive: true, maintainAspectRatio: true, scales: { y: { beginAtZero: true } } }
    });
}

// ── Auto-switch tab from sidebar URL ──────────────────────
const urlTab = new URLSearchParams(window.location.search).get('tab');
if (urlTab && ['overview','staff'].includes(urlTab)) {
    switchTab(urlTab);
} else {
    initCharts();
    chartsInit = true;
}
</script>
@endsection