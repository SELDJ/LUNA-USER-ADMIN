(function () {
  'use strict';

  const config = window.LUNA_CONFIG || { baseUrl: '', csrfToken: '', isAdmin: false };

  function apiUrl(path) {
    const base = (config.baseUrl || '').replace(/\/$/, '');
    return `${base}/${path.replace(/^\//, '')}`;
  }

  function showToast(message, isError = false) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const el = document.createElement('div');
    el.className = 'toast' + (isError ? ' error' : '');
    el.textContent = message;
    container.appendChild(el);
    setTimeout(() => el.remove(), 4000);
  }

  /* Login page */
  document.querySelectorAll('.toggle-password').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = btn.closest('.input-wrap')?.querySelector('input');
      if (!input) return;
      const isPass = input.type === 'password';
      input.type = isPass ? 'text' : 'password';
      btn.querySelector('i')?.classList.toggle('fa-eye', !isPass);
      btn.querySelector('i')?.classList.toggle('fa-eye-slash', isPass);
    });
  });

  /* Sidebar mobile */
  const menuToggle = document.getElementById('menuToggle');
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');

  function closeSidebar() {
    sidebar?.classList.remove('open');
    overlay?.classList.remove('active');
  }

  menuToggle?.addEventListener('click', () => {
    sidebar?.classList.toggle('open');
    overlay?.classList.toggle('active');
  });

  overlay?.addEventListener('click', closeSidebar);

  document.querySelectorAll('[data-scroll]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const id = link.getAttribute('data-scroll');
      const el = document.getElementById(id);
      if (el) {
        e.preventDefault();
        el.scrollIntoView({ behavior: 'smooth' });
        closeSidebar();
      }
    });
  });

  /* Modals */
  function openModal(id) {
    document.getElementById(id)?.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal(id) {
    const modal = id ? document.getElementById(id) : null;
    if (modal) modal.classList.remove('open');
    document.querySelectorAll('.modal.open').forEach((m) => {
      if (!id || m.id === id) m.classList.remove('open');
    });
    if (!document.querySelector('.modal.open')) {
      document.body.style.overflow = '';
    }
  }

  document.querySelectorAll('[data-close-modal]').forEach((el) => {
    el.addEventListener('click', () => {
      const modal = el.closest('.modal');
      if (modal) closeModal(modal.id);
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
  });

  /* Dashboard only */
  if (!document.body.classList.contains('dashboard-page')) return;

  let usersPage = 1;
  let logsPage = 1;
  let userSearchTimer;
  let logSearchTimer;

  function renderPagination(container, page, totalPages, onPage) {
    if (!container) return;
    container.innerHTML = '';
    if (totalPages <= 1) return;

    const prev = document.createElement('button');
    prev.textContent = 'Previous';
    prev.disabled = page <= 1;
    prev.addEventListener('click', () => onPage(page - 1));
    container.appendChild(prev);

    for (let i = 1; i <= totalPages; i++) {
      if (totalPages > 7 && i > 2 && i < totalPages - 1 && Math.abs(i - page) > 1) {
        if (i === 3 || i === totalPages - 2) {
          const dots = document.createElement('span');
          dots.textContent = '…';
          dots.style.padding = '0 4px';
          container.appendChild(dots);
        }
        continue;
      }
      const btn = document.createElement('button');
      btn.textContent = String(i);
      if (i === page) btn.classList.add('active');
      btn.addEventListener('click', () => onPage(i));
      container.appendChild(btn);
    }

    const next = document.createElement('button');
    next.textContent = 'Next';
    next.disabled = page >= totalPages;
    next.addEventListener('click', () => onPage(page + 1));
    container.appendChild(next);
  }

  async function loadUsers() {
    const tbody = document.getElementById('usersTableBody');
    const search = document.getElementById('userSearch')?.value || '';
    if (!tbody) return;

    tbody.innerHTML = '<tr><td colspan="6" class="loading-cell">Loading users...</td></tr>';

    try {
      const res = await fetch(
        apiUrl(`api/users.php?action=list&page=${usersPage}&search=${encodeURIComponent(search)}`)
      );
      const json = await res.json();
      if (!json.success) throw new Error(json.message);

      const users = json.data || [];
      const meta = json.meta || {};

      if (users.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="empty-cell">No users found.</td></tr>';
      } else {
        tbody.innerHTML = users
          .map((u) => {
            const roleClass = u.role === 'admin' ? 'role-admin' : 'role-user';
            let actions = '<td colspan="2"><span class="role-badge role-user">View only</span></td>';
            if (config.isAdmin) {
              actions = `
                <td>
                  <div class="action-btns">
                    <button type="button" class="btn btn-edit btn-edit-user" data-id="${u.id}" data-tooltip="Edit User">
                      <i class="fa-solid fa-pen"></i>
                    </button>
                  </div>
                </td>
                <td>
                  <div class="action-btns">
                    <button type="button" class="btn btn-delete btn-delete-user" data-id="${u.id}" data-name="${escapeHtml(u.fullname)}" data-tooltip="Delete User">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </div>
                </td>`;
            }
            return `
              <tr>
                <td>${u.id}</td>
                <td>${escapeHtml(u.fullname)}</td>
                <td>${escapeHtml(u.username)}</td>
                <td><span class="role-badge ${roleClass}">${escapeHtml(u.role)}</span></td>
                ${actions}
              </tr>`;
          })
          .join('');
      }

      renderPagination(
        document.getElementById('usersPagination'),
        meta.page || 1,
        meta.total_pages || 1,
        (p) => {
          usersPage = p;
          loadUsers();
        }
      );

      bindUserActions();
    } catch (err) {
      tbody.innerHTML = `<tr><td colspan="6" class="empty-cell">${escapeHtml(err.message)}</td></tr>`;
    }
  }

  async function loadLogs() {
    const tbody = document.getElementById('logsTableBody');
    const search = document.getElementById('logSearch')?.value || '';
    const showing = document.getElementById('logsShowing');
    if (!tbody) return;

    tbody.innerHTML = '<tr><td colspan="5" class="loading-cell">Loading logs...</td></tr>';

    try {
      const res = await fetch(
        apiUrl(`api/logs.php?action=list&page=${logsPage}&search=${encodeURIComponent(search)}`)
      );
      const json = await res.json();
      if (!json.success) throw new Error(json.message);

      const logs = json.data || [];
      const meta = json.meta || {};
      const total = meta.total || 0;
      const perPage = meta.per_page || 10;
      const start = total ? (meta.page - 1) * perPage + 1 : 0;
      const end = Math.min(meta.page * perPage, total);

      if (showing) {
        showing.textContent = total
          ? `Showing ${start} to ${end} of ${total} entries`
          : 'Showing 0 entries';
      }

      if (logs.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="empty-cell">No logs found.</td></tr>';
      } else {
        tbody.innerHTML = logs
          .map(
            (l) => `
            <tr>
              <td>${l.id}</td>
              <td>${escapeHtml(l.username)}</td>
              <td>${escapeHtml(l.activity)}</td>
              <td>${escapeHtml(l.formatted_time || l.created_at)}</td>
              <td>
                <button type="button" class="btn btn-view btn-view-log" data-id="${l.id}" data-tooltip="View details">
                  <i class="fa-solid fa-magnifying-glass"></i>
                </button>
              </td>
            </tr>`
          )
          .join('');
      }

      renderPagination(
        document.getElementById('logsPagination'),
        meta.page || 1,
        meta.total_pages || 1,
        (p) => {
          logsPage = p;
          loadLogs();
        }
      );

      document.querySelectorAll('.btn-view-log').forEach((btn) => {
        btn.addEventListener('click', async () => {
          const id = btn.dataset.id;
          const res = await fetch(apiUrl(`api/logs.php?action=get&id=${id}`));
          const json = await res.json();
          if (json.success && json.data) {
            const d = json.data;
            document.getElementById('logDetailBody').innerHTML = `
              <p><strong>ID:</strong> ${d.id}</p>
              <p><strong>Username:</strong> ${escapeHtml(d.username)}</p>
              <p><strong>Activity:</strong> ${escapeHtml(d.activity)}</p>
              <p><strong>Time:</strong> ${escapeHtml(d.formatted_time || d.created_at)}</p>
            `;
            openModal('logDetailModal');
          }
        });
      });
    } catch (err) {
      tbody.innerHTML = `<tr><td colspan="5" class="empty-cell">${escapeHtml(err.message)}</td></tr>`;
    }
  }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str ?? '';
    return div.innerHTML;
  }

  function bindUserActions() {
    document.querySelectorAll('.btn-edit-user').forEach((btn) => {
      btn.addEventListener('click', async () => {
        const id = btn.dataset.id;
        const res = await fetch(apiUrl(`api/users.php?action=get&id=${id}`));
        const json = await res.json();
        if (!json.success) {
          showToast(json.message, true);
          return;
        }
        const u = json.data;
        document.getElementById('modalTitle').textContent = 'Edit User';
        document.getElementById('userId').value = u.id;
        document.getElementById('fullname').value = u.fullname;
        document.getElementById('formUsername').value = u.username;
        document.getElementById('formPassword').value = '';
        document.getElementById('formPassword').removeAttribute('required');
        document.getElementById('pwHint').style.display = 'inline';
        document.getElementById('formRole').value = u.role;
        openModal('userModal');
      });
    });

    document.querySelectorAll('.btn-delete-user').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.getElementById('deleteUserId').value = btn.dataset.id;
        document.getElementById('deleteUserName').textContent = btn.dataset.name;
        openModal('deleteModal');
      });
    });
  }

  document.getElementById('btnAddUser')?.addEventListener('click', () => {
    document.getElementById('modalTitle').textContent = 'Add User';
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('formPassword').setAttribute('required', 'required');
    document.getElementById('pwHint').style.display = 'none';
    openModal('userModal');
  });

  document.getElementById('userForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const fd = new FormData(form);
    const id = fd.get('id');
    fd.append('action', id ? 'update' : 'create');
    fd.append('csrf_token', config.csrfToken);

    try {
      const res = await fetch(apiUrl('api/users.php'), { method: 'POST', body: fd });
      const json = await res.json();
      if (json.success) {
        showToast(json.message);
        closeModal('userModal');
        loadUsers();
        loadLogs();
      } else {
        showToast(json.message, true);
      }
    } catch {
      showToast('Request failed.', true);
    }
  });

  document.getElementById('confirmDelete')?.addEventListener('click', async () => {
    const id = document.getElementById('deleteUserId').value;
    const fd = new FormData();
    fd.append('action', 'delete');
    fd.append('id', id);
    fd.append('csrf_token', config.csrfToken);

    try {
      const res = await fetch(apiUrl('api/users.php'), { method: 'POST', body: fd });
      const json = await res.json();
      if (json.success) {
        showToast(json.message);
        closeModal('deleteModal');
        loadUsers();
        loadLogs();
      } else {
        showToast(json.message, true);
      }
    } catch {
      showToast('Delete failed.', true);
    }
  });

  document.getElementById('userSearch')?.addEventListener('input', () => {
    clearTimeout(userSearchTimer);
    userSearchTimer = setTimeout(() => {
      usersPage = 1;
      loadUsers();
    }, 300);
  });

  document.getElementById('logSearch')?.addEventListener('input', () => {
    clearTimeout(logSearchTimer);
    logSearchTimer = setTimeout(() => {
      logsPage = 1;
      loadLogs();
    }, 300);
  });

  loadUsers();
  loadLogs();
})();
