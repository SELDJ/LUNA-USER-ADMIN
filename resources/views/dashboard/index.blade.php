@extends('layouts.app')

@section('title', 'Dashboard - Luna Coffee')
@section('body_class', 'dashboard-page')

@section('content')
<div class="app-layout" data-is-admin="{{ auth()->user()->isAdmin() ? '1' : '0' }}">
  <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="logo-circle logo-circle-sm">
        <span class="logo-moon"></span>
        <span class="logo-title">LUNA</span>
        <span class="logo-sub">COFFEE</span>
        <span class="logo-mountains"></span>
        <span class="logo-est">EST 2000</span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <a href="{{ route('dashboard') }}" class="nav-item active">
        <i class="fa-solid fa-house"></i> Dashboard
      </a>
      <a href="#users-section" class="nav-item" data-scroll="users-section">
        <i class="fa-solid fa-users"></i> Users
      </a>
      <a href="#logs-section" class="nav-item" data-scroll="logs-section">
        <i class="fa-solid fa-circle-play"></i> Activity Logs
      </a>
      <form action="{{ route('logout') }}" method="POST" class="nav-logout-form">
        @csrf
        <button type="submit" class="nav-item nav-logout">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
        </button>
      </form>
    </nav>

    <div class="sidebar-footer">
      <div class="logged-as">
        <i class="fa-solid fa-user-circle"></i>
        <span>Logged in as: <strong>{{ auth()->user()->username }}</strong></span>
      </div>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="nav-item nav-logout-sm">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
        </button>
      </form>
    </div>
  </aside>

  <main class="main-content">
    <header class="top-bar">
      <button type="button" class="btn-icon menu-toggle" id="menuToggle" aria-label="Open menu">
        <i class="fa-solid fa-bars"></i>
      </button>
      <div class="top-bar-title">
        <h1>Welcome, {{ auth()->user()->username }}!</h1>
        <p class="subtitle">SECURE USER MANAGEMENT &amp; LOGIN SYSTEM</p>
      </div>
    </header>

    @if (session('error'))
      <div class="alert alert-error" role="alert">{{ session('error') }}</div>
    @endif
    @if (session('success'))
      <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="info-banner">
      <i class="fa-solid fa-circle-info"></i>
      <p>Secure login and user management for Luna Coffee. Only admins can manage users. Logs of all user activities are recorded.</p>
      <i class="fa-solid fa-chevron-right banner-arrow"></i>
    </div>

    <section class="panel" id="users-section">
      <div class="panel-header">
        <h2>User Management Module</h2>
        @if (auth()->user()->isAdmin())
          <button type="button" class="btn btn-gradient btn-sm" id="btnAddUser">
            <i class="fa-solid fa-plus"></i> Add User
          </button>
        @endif
      </div>

      <div class="search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="userSearch" placeholder="Search user..." aria-label="Search users">
      </div>

      <div class="table-responsive">
        <table class="data-table" id="usersTable">
          <thead>
            <tr>
              <th>ID</th>
              <th>Full Name</th>
              <th>Username</th>
              <th>Role</th>
              @if (auth()->user()->isAdmin())
                <th colspan="2">Actions</th>
              @else
                <th>Access</th>
              @endif
            </tr>
          </thead>
          <tbody id="usersTableBody">
            <tr><td colspan="6" class="loading-cell">Loading users...</td></tr>
          </tbody>
        </table>
      </div>
      <div class="pagination" id="usersPagination"></div>
    </section>

    <section class="panel" id="logs-section">
      <div class="panel-header">
        <h2>Logs Table</h2>
      </div>

      <div class="search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="logSearch" placeholder="Search entries..." aria-label="Search logs">
      </div>

      <div class="table-responsive">
        <table class="data-table" id="logsTable">
          <thead>
            <tr>
              <th>ID</th>
              <th>Username</th>
              <th>Activity</th>
              <th>Timestamp</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="logsTableBody">
            <tr><td colspan="5" class="loading-cell">Loading logs...</td></tr>
          </tbody>
        </table>
      </div>
      <div class="table-footer">
        <span id="logsShowing">Showing 0 entries</span>
        <div class="pagination" id="logsPagination"></div>
      </div>
    </section>
  </main>
</div>

@if (auth()->user()->isAdmin())
<div class="modal" id="userModal" aria-hidden="true" role="dialog" aria-labelledby="modalTitle">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-content">
    <div class="modal-header">
      <h3 id="modalTitle">Add User</h3>
      <button type="button" class="btn-icon modal-close" data-close-modal aria-label="Close">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <form id="userForm">
      <input type="hidden" name="id" id="userId">
      <div class="form-group">
        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="fullname" required maxlength="100">
      </div>
      <div class="form-group">
        <label for="formUsername">Username</label>
        <input type="text" id="formUsername" name="username" required maxlength="50" pattern="[a-zA-Z0-9_]+">
      </div>
      <div class="form-group">
        <label for="formPassword">Password <span id="pwHint" class="hint">(leave blank to keep current)</span></label>
        <input type="password" id="formPassword" name="password" minlength="8">
      </div>
      <div class="form-group">
        <label for="formRole">Role</label>
        <select id="formRole" name="role" required>
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" data-close-modal>Cancel</button>
        <button type="submit" class="btn btn-gradient">Save User</button>
      </div>
    </form>
  </div>
</div>

<div class="modal" id="deleteModal" aria-hidden="true" role="dialog">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-content modal-sm">
    <div class="modal-header">
      <h3>Delete User</h3>
      <button type="button" class="btn-icon modal-close" data-close-modal aria-label="Close">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <p>Are you sure you want to delete <strong id="deleteUserName"></strong>?</p>
    <input type="hidden" id="deleteUserId">
    <div class="modal-actions">
      <button type="button" class="btn btn-outline" data-close-modal>Cancel</button>
      <button type="button" class="btn btn-gradient btn-danger" id="confirmDelete">Delete</button>
    </div>
  </div>
</div>
@endif

<div class="modal" id="logDetailModal" aria-hidden="true" role="dialog">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-content modal-sm">
    <div class="modal-header">
      <h3>Activity Details</h3>
      <button type="button" class="btn-icon modal-close" data-close-modal aria-label="Close">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div id="logDetailBody" class="log-detail"></div>
    <div class="modal-actions">
      <button type="button" class="btn btn-gradient" data-close-modal>Close</button>
    </div>
  </div>
</div>

<div class="toast-container" id="toastContainer"></div>
@endsection

@push('scripts')
<script>
  window.LUNA_CONFIG = {
    routes: {
      users: @json(route('api.users.index')),
      userShow: @json(url('/api/users')),
      userStore: @json(route('api.users.store')),
      userUpdate: @json(url('/api/users')),
      logs: @json(route('api.logs.index')),
      logShow: @json(url('/api/logs')),
    },
    isAdmin: @json(auth()->user()->isAdmin()),
    currentUser: @json(auth()->user()->username),
  };
</script>
<script src="{{ asset('js/app.js') }}"></script>
@endpush
