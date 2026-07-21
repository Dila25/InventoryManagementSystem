@extends('layouts.app')

@section('title', 'Companies')
@section('page-title', 'Companies')
@section('breadcrumb', 'InventoryMS / Companies')

@section('content')
<div style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start">

    <!-- Left: Companies Table -->
    <div class="card">
        <div class="card-header">
            <h3>All Companies</h3>
            <span id="compTotal" style="font-size:13px;color:var(--muted)">Loading…</span>
        </div>
        <div id="compTableContainer">
            <div class="loading-box"><div class="spinner"></div><p>Loading companies…</p></div>
        </div>
        <div id="compPagination"></div>
    </div>

    <!-- Right: Add Company Form -->
    <div class="card" style="position:sticky;top:88px">
        <div class="card-header"><h3>Add Company</h3></div>
        <div class="card-body">
            <form id="addCompanyForm" novalidate>
                @csrf
                <div class="form-group">
                    <label>Company Name <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="name" id="ac_name" placeholder="e.g. Acme Corp">
                    <div class="field-err-msg" id="err_ac_name"></div>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="ac_email" placeholder="contact@company.com">
                    <div class="field-err-msg" id="err_ac_email"></div>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" id="ac_phone" placeholder="+1 (555) 000-0000">
                    <div class="field-err-msg" id="err_ac_phone"></div>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" id="ac_address" placeholder="Street, City, Country"></textarea>
                    <div class="field-err-msg" id="err_ac_address"></div>
                </div>
                <button type="submit" class="btn btn-primary" id="acBtn" style="width:100%">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span id="acBtnText">Add Company</span>
                    <div id="acSpinner" style="display:none;width:14px;height:14px;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite"></div>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('modals')
<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
    <div class="modal" style="max-width:500px">
        <h3 style="margin-bottom:20px">Edit Company</h3>
        <form id="editForm" novalidate>
            @csrf
            <input type="hidden" id="ec_id">
            <div class="form-group">
                <label>Company Name *</label>
                <input type="text" name="name" id="ec_name" placeholder="Company name">
                <div class="field-err-msg" id="err_ec_name"></div>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="ec_email" placeholder="contact@company.com">
                <div class="field-err-msg" id="err_ec_email"></div>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" id="ec_phone" placeholder="+1 (555) 000-0000">
                <div class="field-err-msg" id="err_ec_phone"></div>
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" id="ec_address" placeholder="Street, City, Country"></textarea>
                <div class="field-err-msg" id="err_ec_address"></div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="ecBtn">
                    <span id="ecBtnText">Save Changes</span>
                    <div id="ecSpinner" style="display:none;width:14px;height:14px;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite"></div>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="modal-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                <path d="M10 11v6M14 11v6"/>
            </svg>
        </div>
        <h3>Delete Company?</h3>
        <p class="modal-sub" id="delMsg">This action cannot be undone.</p>
        <div class="modal-actions">
            <button class="btn btn-ghost" onclick="closeDeleteModal()">Cancel</button>
            <button class="btn btn-danger" id="confirmDelBtn" onclick="executeDelete()">
                <span id="delBtnText">Yes, Delete</span>
                <div id="delSpinner" style="display:none;width:14px;height:14px;border:2px solid rgba(239,68,68,.4);border-top-color:var(--danger);border-radius:50%;animation:spin .7s linear infinite"></div>
            </button>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<style>@keyframes spin { to { transform:rotate(360deg); } }</style>
<script>
let compPage   = 1;
let deleteId   = null;

// ── Bootstrap ─────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => fetchCompanies(1));

// ── Fetch & render ────────────────────────────────────────────────
async function fetchCompanies(page) {
    compPage = page;
    document.getElementById('compTableContainer').innerHTML =
        '<div class="loading-box"><div class="spinner"></div><p>Loading…</p></div>';
    document.getElementById('compPagination').innerHTML = '';

    try {
        const res  = await api(`/companies/list?page=${page}`);
        const data = await res.json();
        renderCompTable(data);
        buildPagination(data, 'compPagination', 'fetchCompanies', '');
        document.getElementById('compTotal').textContent = `${data.total} total`;
    } catch (e) {
        if (e.status !== 419 && e.status !== 401) {
            showToast('Failed to load companies.', 'error');
            document.getElementById('compTableContainer').innerHTML =
                '<div class="empty-state"><p>Failed to load data</p></div>';
        }
    }
}

function renderCompTable(data) {
    if (!data.data.length) {
        document.getElementById('compTableContainer').innerHTML = `
            <div class="empty-state">
                <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <p>No companies yet</p>
                <small>Add your first company using the form →</small>
            </div>`;
        return;
    }

    const rows = data.data.map(c => `
        <tr>
            <td style="color:var(--muted);font-size:12px">${c.id}</td>
            <td style="font-weight:600">${escHtml(c.name)}</td>
            <td style="color:var(--muted)">${c.email ? escHtml(c.email) : '—'}</td>
            <td style="color:var(--muted)">${c.phone ? escHtml(c.phone) : '—'}</td>
            <td><span class="badge badge-purple">${c.products_count}</span></td>
            <td style="text-align:right">
                <div style="display:flex;gap:8px;justify-content:flex-end">
                    <button class="btn btn-ghost btn-sm"
                        onclick="openEditModal(${c.id},'${escAttr(c.name)}','${escAttr(c.email||'')}','${escAttr(c.phone||'')}','${escAttr(c.address||'')}')">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                        Edit
                    </button>
                    <button class="btn btn-danger btn-sm"
                        onclick="openDeleteModal(${c.id},'${escAttr(c.name)}',${c.products_count})">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 11v6M14 11v6"/>
                        </svg>
                        Delete
                    </button>
                </div>
            </td>
        </tr>`).join('');

    document.getElementById('compTableContainer').innerHTML = `
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Company Name</th><th>Email</th>
                        <th>Phone</th><th>Products</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>`;
}

// ── Add Company ───────────────────────────────────────────────────
document.getElementById('addCompanyForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    clearFormErrors('ac');

    const btn = document.getElementById('acBtn');
    document.getElementById('acBtnText').textContent = 'Adding…';
    document.getElementById('acSpinner').style.display = 'block';
    btn.disabled = true;

    const body = new URLSearchParams({
        _token:  document.querySelector('#addCompanyForm input[name=_token]').value,
        name:    document.getElementById('ac_name').value,
        email:   document.getElementById('ac_email').value,
        phone:   document.getElementById('ac_phone').value,
        address: document.getElementById('ac_address').value,
    });

    try {
        const res  = await api('/companies', { method: 'POST', body, headers: { 'Content-Type': 'application/x-www-form-urlencoded' } });
        const json = await res.json();

        if (res.status === 201) {
            showToast(json.message, 'success');
            document.getElementById('addCompanyForm').reset();
            fetchCompanies(1);
        } else if (res.status === 422 && json.errors) {
            showToast('Please fix the errors below.', 'error', 'Validation Failed');
            Object.entries(json.errors).forEach(([f, m]) => setFieldError('ac_' + f, 'err_ac_' + f, m[0]));
        } else {
            showToast(json.message || 'Failed to add company.', 'error');
        }
    } catch (err) {
        if (err.status !== 419 && err.status !== 401)
            showToast('Network error. Please try again.', 'error');
    } finally {
        btn.disabled = false;
        document.getElementById('acBtnText').textContent = 'Add Company';
        document.getElementById('acSpinner').style.display = 'none';
    }
});

// ── Edit Company ──────────────────────────────────────────────────
function openEditModal(id, name, email, phone, address) {
    document.getElementById('ec_id').value      = id;
    document.getElementById('ec_name').value    = name;
    document.getElementById('ec_email').value   = email;
    document.getElementById('ec_phone').value   = phone;
    document.getElementById('ec_address').value = address;
    clearFormErrors('ec');
    document.getElementById('editModal').classList.add('open');
}
function closeEditModal() {
    document.getElementById('editModal').classList.remove('open');
}

document.getElementById('editForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    clearFormErrors('ec');

    const id  = document.getElementById('ec_id').value;
    const btn = document.getElementById('ecBtn');
    document.getElementById('ecBtnText').textContent = 'Saving…';
    document.getElementById('ecSpinner').style.display = 'block';
    btn.disabled = true;

    const body = new URLSearchParams({
        _method: 'PUT',
        _token:  document.querySelector('#editForm input[name=_token]').value,
        name:    document.getElementById('ec_name').value,
        email:   document.getElementById('ec_email').value,
        phone:   document.getElementById('ec_phone').value,
        address: document.getElementById('ec_address').value,
    });

    try {
        const res  = await api(`/companies/${id}`, { method: 'POST', body, headers: { 'Content-Type': 'application/x-www-form-urlencoded' } });
        const json = await res.json();

        if (res.ok) {
            showToast(json.message, 'success');
            closeEditModal();
            fetchCompanies(compPage);
        } else if (res.status === 422 && json.errors) {
            showToast('Please fix the errors below.', 'error', 'Validation Failed');
            Object.entries(json.errors).forEach(([f, m]) => setFieldError('ec_' + f, 'err_ec_' + f, m[0]));
        } else {
            showToast(json.message || 'Failed to update company.', 'error');
        }
    } catch (err) {
        if (err.status !== 419 && err.status !== 401)
            showToast('Network error. Please try again.', 'error');
    } finally {
        btn.disabled = false;
        document.getElementById('ecBtnText').textContent = 'Save Changes';
        document.getElementById('ecSpinner').style.display = 'none';
    }
});

// ── Delete Company ────────────────────────────────────────────────
function openDeleteModal(id, name, productCount) {
    deleteId = id;
    const msg = productCount > 0
        ? `<strong>${escHtml(name)}</strong> has <strong>${productCount} product(s)</strong> linked to it — delete those first.`
        : `Are you sure you want to delete <strong>${escHtml(name)}</strong>? This cannot be undone.`;
    document.getElementById('delMsg').innerHTML = msg;
    document.getElementById('confirmDelBtn').disabled = productCount > 0;
    document.getElementById('deleteModal').classList.add('open');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
    deleteId = null;
}
async function executeDelete() {
    if (!deleteId) return;
    const btn = document.getElementById('confirmDelBtn');
    document.getElementById('delBtnText').textContent = 'Deleting…';
    document.getElementById('delSpinner').style.display = 'block';
    btn.disabled = true;

    try {
        const res  = await api(`/companies/${deleteId}`, { method: 'DELETE' });
        const json = await res.json();

        if (res.ok) {
            showToast(json.message, 'success');
            closeDeleteModal();
            fetchCompanies(compPage);
        } else {
            showToast(json.message || 'Could not delete company.', 'error');
            closeDeleteModal();
        }
    } catch (err) {
        if (err.status !== 419 && err.status !== 401)
            showToast('Network error. Please try again.', 'error');
    } finally {
        btn.disabled = false;
        document.getElementById('delBtnText').textContent = 'Yes, Delete';
        document.getElementById('delSpinner').style.display = 'none';
    }
}

// ── Helpers ───────────────────────────────────────────────────────
function setFieldError(inputId, errId, msg) {
    const el  = document.getElementById(inputId);
    const err = document.getElementById(errId);
    if (el)  el.classList.add('field-err-border');
    if (err) { err.textContent = msg; err.style.display = 'block'; }
}
function clearFormErrors(prefix) {
    document.querySelectorAll(`[id^="${prefix}_"]`).forEach(el => el.classList.remove('field-err-border'));
    document.querySelectorAll(`[id^="err_${prefix}"]`).forEach(el => { el.textContent = ''; el.style.display = 'none'; });
}

// Close modals on backdrop click
['editModal','deleteModal'].forEach(id =>
    document.getElementById(id).addEventListener('click', e => {
        if (e.target === e.currentTarget) e.currentTarget.classList.remove('open');
    })
);
</script>
@endpush
