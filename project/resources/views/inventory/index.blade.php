@extends('layouts.app')

@section('title', 'Inventory Items')
@section('page-title', 'Inventory Items')
@section('breadcrumb', 'InventoryMS / Inventory')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>All Products</h3>
        <span id="totalBadge" style="font-size:13px;color:var(--muted)">Loading…</span>
    </div>

    <div style="padding:20px 24px;border-bottom:1px solid var(--border)">
        <div class="toolbar">
            <div class="toolbar-left">
                <div class="search-wrap">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" id="searchInput" class="search-input"
                           placeholder="Search name or category…" autocomplete="off">
                </div>
                <button class="btn btn-ghost btn-sm" id="clearBtn"
                        style="display:none" onclick="clearSearch()">Clear</button>
            </div>
            <a href="{{ route('inventory.create') }}" class="btn btn-primary">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Add Product
            </a>
        </div>
    </div>

    <div id="tableContainer">
        <div class="loading-box"><div class="spinner"></div><p>Loading inventory…</p></div>
    </div>
    <div id="paginationContainer"></div>
</div>
@endsection

@push('modals')
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="modal-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                <path d="M10 11v6M14 11v6"/>
            </svg>
        </div>
        <h3>Delete Product?</h3>
        <p class="modal-sub">Are you sure you want to delete <strong id="deleteProductName"></strong>?<br>This action cannot be undone.</p>
        <div class="modal-actions">
            <button class="btn btn-ghost" onclick="closeDeleteModal()">Cancel</button>
            <button class="btn btn-danger" id="confirmDeleteBtn" onclick="executeDelete()">
                Yes, Delete
            </button>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
let invPage    = 1;
let invSearch  = '';
let deleteId   = null;
let searchTimer;

// ── Bootstrap ─────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    fetchInventory(1, '');

    const input = document.getElementById('searchInput');
    input.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            invSearch = input.value.trim();
            document.getElementById('clearBtn').style.display = invSearch ? 'inline-flex' : 'none';
            fetchInventory(1, invSearch);
        }, 320);
    });
});

// ── Fetch & render ────────────────────────────────────────────────
async function fetchInventory(page, search) {
    invPage   = page;
    invSearch = search;
    document.getElementById('tableContainer').innerHTML =
        '<div class="loading-box"><div class="spinner"></div><p>Loading…</p></div>';
    document.getElementById('paginationContainer').innerHTML = '';

    try {
        const res = await api(`/inventory/list?page=${page}&search=${encodeURIComponent(search)}`);
        const data = await res.json();
        renderTable(data);
        buildPagination(data, 'paginationContainer', 'fetchInventory', search);
        document.getElementById('totalBadge').textContent = `${data.total} item(s)`;
    } catch (e) {
        if (e.status !== 419 && e.status !== 401) {
            showToast('Failed to load inventory. Please try again.', 'error');
            document.getElementById('tableContainer').innerHTML =
                '<div class="empty-state"><p>Failed to load data</p><small>Check your connection and refresh.</small></div>';
        }
    }
}

function renderTable(data) {
    if (!data.data.length) {
        document.getElementById('tableContainer').innerHTML = `
            <div class="empty-state">
                <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M20 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Z"/>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                </svg>
                <p>No products found</p>
                <small>${invSearch ? `No results for "${escHtml(invSearch)}"` : 'Add your first product to get started'}</small>
            </div>`;
        return;
    }

    const rows = data.data.map(p => {
        const qBadge = p.quantity > 10 ? 'badge-green' : p.quantity > 0 ? 'badge-warn' : 'badge-red';
        const desc   = p.description ? escHtml(p.description) : '—';
        const comp   = p.company ? escHtml(p.company.name) : '—';
        return `<tr>
            <td style="color:var(--muted);font-size:12px">${p.id}</td>
            <td style="font-weight:600">${escHtml(p.name)}</td>
            <td><span class="badge badge-purple">${escHtml(p.category)}</span></td>
            <td style="color:var(--muted)">${comp}</td>
            <td><span class="badge ${qBadge}">${p.quantity}</span></td>
            <td style="color:var(--muted)">
                <span style="display:block;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${desc}</span>
            </td>
            <td style="text-align:right">
                <button class="btn btn-danger btn-sm" onclick="openDeleteModal(${p.id},'${escAttr(p.name)}')">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                        <path d="M10 11v6M14 11v6"/>
                    </svg>
                    Delete
                </button>
            </td>
        </tr>`;
    }).join('');

    document.getElementById('tableContainer').innerHTML = `
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Product Name</th><th>Category</th>
                        <th>Company</th><th>Qty</th><th>Description</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>`;
}

// ── Delete ────────────────────────────────────────────────────────
function openDeleteModal(id, name) {
    deleteId = id;
    document.getElementById('deleteProductName').textContent = name;
    document.getElementById('deleteModal').classList.add('open');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
    deleteId = null;
}
async function executeDelete() {
    if (!deleteId) return;
    const btn = document.getElementById('confirmDeleteBtn');
    btn.disabled = true;
    btn.textContent = 'Deleting…';

    try {
        const res = await api(`/inventory/${deleteId}`, { method: 'DELETE' });
        const json = await res.json();
        if (res.ok) {
            showToast(json.message, 'success');
            closeDeleteModal();
            fetchInventory(invPage, invSearch);
        } else {
            showToast(json.message || 'Could not delete product.', 'error');
        }
    } catch (e) {
        if (e.status !== 419 && e.status !== 401)
            showToast('Network error. Please try again.', 'error');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Yes, Delete';
    }
}

function clearSearch() {
    document.getElementById('searchInput').value = '';
    document.getElementById('clearBtn').style.display = 'none';
    fetchInventory(1, '');
}

// Close modal on backdrop click
document.getElementById('deleteModal').addEventListener('click', e => {
    if (e.target === e.currentTarget) closeDeleteModal();
});
</script>
@endpush
