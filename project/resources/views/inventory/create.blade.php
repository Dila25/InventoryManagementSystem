@extends('layouts.app')

@section('title', 'Add Product')
@section('page-title', 'Add Product')
@section('breadcrumb', 'InventoryMS / Inventory / Add Product')

@section('content')
<div style="max-width:680px">
    <div class="card">
        <div class="card-header">
            <h3>New Product</h3>
            <a href="{{ route('inventory.index') }}" class="btn btn-ghost btn-sm">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                </svg>
                Back
            </a>
        </div>

        <div class="card-body">
            <form id="productForm" novalidate>
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label>Product Name <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="name" id="f_name" placeholder="e.g. Wireless Mouse">
                        <div class="field-err-msg" id="err_name"></div>
                    </div>
                    <div class="form-group">
                        <label>Category <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="category" id="f_category" placeholder="e.g. Electronics">
                        <div class="field-err-msg" id="err_category"></div>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label>Quantity <span style="color:var(--danger)">*</span></label>
                        <input type="number" name="quantity" id="f_quantity" value="0" min="0">
                        <div class="field-err-msg" id="err_quantity"></div>
                    </div>
                    <div class="form-group">
                        <label>Company <span style="color:var(--danger)">*</span></label>
                        <select name="company_id" id="f_company_id">
                            <option value="">— Select company —</option>
                            @foreach($companies as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                        <div class="field-err-msg" id="err_company_id"></div>
                        @if($companies->isEmpty())
                            <div style="font-size:12px;color:var(--warning);margin-top:4px">
                                No companies yet.
                                <a href="{{ route('companies.index') }}" style="color:var(--accent)">Add one first →</a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="f_description" placeholder="Optional product description…"></textarea>
                    <div class="field-err-msg" id="err_description"></div>
                </div>

                <div style="display:flex;gap:12px;margin-top:8px">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <span id="submitText">Save Product</span>
                        <div id="submitSpinner" style="display:none;width:14px;height:14px;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite"></div>
                    </button>
                    <a href="{{ route('inventory.index') }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<style>
@keyframes spin { to { transform:rotate(360deg); } }
</style>
<script>
const productForm = document.getElementById('productForm');

productForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    clearErrors();

    const btn     = document.getElementById('submitBtn');
    const txtEl   = document.getElementById('submitText');
    const spinner = document.getElementById('submitSpinner');

    btn.disabled    = true;
    txtEl.textContent = 'Saving…';
    spinner.style.display = 'block';

    const body = new URLSearchParams({
        _token:      document.querySelector('input[name=_token]').value,
        name:        document.getElementById('f_name').value,
        category:    document.getElementById('f_category').value,
        quantity:    document.getElementById('f_quantity').value,
        company_id:  document.getElementById('f_company_id').value,
        description: document.getElementById('f_description').value,
    });

    try {
        const res  = await api('/inventory', { method: 'POST', body, headers: { 'Content-Type': 'application/x-www-form-urlencoded' } });
        const json = await res.json();

        if (res.status === 201) {
            showToast(json.message, 'success');
            setTimeout(() => window.location.href = '/inventory', 1400);
            return;
        }

        if (res.status === 422 && json.errors) {
            showToast('Please fix the errors below.', 'error', 'Validation Failed');
            Object.entries(json.errors).forEach(([field, msgs]) => setError(field, msgs[0]));
        } else {
            showToast(json.message || 'Something went wrong.', 'error');
        }
    } catch (err) {
        if (err.status !== 419 && err.status !== 401)
            showToast('Network error. Please try again.', 'error');
    } finally {
        btn.disabled      = false;
        txtEl.textContent = 'Save Product';
        spinner.style.display = 'none';
    }
});

function setError(field, msg) {
    const input = document.getElementById('f_' + field) || document.querySelector(`[name="${field}"]`);
    const errEl = document.getElementById('err_' + field);
    if (input)  input.classList.add('field-err-border');
    if (errEl)  { errEl.textContent = msg; errEl.style.display = 'block'; }
}

function clearErrors() {
    document.querySelectorAll('.field-err-border').forEach(el => el.classList.remove('field-err-border'));
    document.querySelectorAll('.field-err-msg').forEach(el => { el.textContent = ''; el.style.display = 'none'; });
}

// Clear error on input change
document.querySelectorAll('#productForm input, #productForm select, #productForm textarea').forEach(el => {
    el.addEventListener('input', () => {
        el.classList.remove('field-err-border');
        const errEl = document.getElementById('err_' + el.name);
        if (errEl) { errEl.textContent = ''; errEl.style.display = 'none'; }
    });
});
</script>
@endpush
