@extends('layouts.app')
@section('title', 'Rice Menu')

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: .75rem;
    }
    .page-header h1 { font-size: 1.6rem; color: #000000; }

    .page-header button.btn-add {
        background: #2e7d32;
        color: #fff;
        padding: .35rem .85rem;
        border-radius: 6px;
        font-size: .82rem;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: opacity .15s, transform .1s;
    }
 
    .table-wrapper {
        background: white;
        border-radius: 12px;
        box-shadow: var(--shadow);
        overflow-x: auto;
        margin-bottom: 1rem;
    }

    .data-table { width: 100%; border-collapse: collapse; font-size: .92rem; }
    .data-table thead { background: black; color: #fff; }
    .data-table th { padding: .85rem 1rem; text-align: left; font-weight: 600; white-space: nowrap; }
    .data-table td { padding: .8rem 1rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
    .data-table tbody tr:last-child td { border-bottom: none; }

    .action-btns { display: flex; gap: .4rem; align-items: center; }
    .action-btns .btn {
        display: inline-flex; align-items: center; gap: 4px;
        padding: .3rem .75rem; font-size: .8rem; border-radius: 6px;
        font-weight: 500; white-space: nowrap; border: none; cursor: pointer;
        transition: opacity .15s, transform .1s; text-decoration: none;
    }
    .action-btns .btn-warning { background: #1256e7; color: #fff; }
    .action-btns .btn-danger  { background: #920404; color: #fff; }

    /* ── Modal ── */
    .modal-backdrop {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,0.5); z-index: 999;
        align-items: center; justify-content: center;
    }
    .modal-backdrop.active { display: flex; }

    .modal-box {
        background: #fff; border-radius: 16px;
        padding: 2rem; width: 100%; max-width: 500px;
        box-shadow: 0 24px 64px rgba(0,0,0,0.18);
        animation: modalIn .2s ease;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: translateY(-20px) scale(.97); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .modal-header {
        display: flex; justify-content: space-between;
        align-items: center; margin-bottom: 1.5rem;
        padding-bottom: 1rem; border-bottom: 1px solid #eee;
    }
    .modal-header h2 { font-size: 1.2rem; font-weight: 700; color: #111; }
    .modal-close {
        background: #f3f4f6; border: none; border-radius: 50%;
        width: 30px; height: 30px; font-size: 1rem;
        cursor: pointer; color: #555; display: flex;
        align-items: center; justify-content: center;
        transition: background .15s;
    }
    .modal-close:hover { background: #e5e7eb; color: #111; }

    .modal-form-group { margin-bottom: 1rem; }
    .modal-form-group label {
        display: block; font-size: .82rem; font-weight: 600;
        color: #444; margin-bottom: .35rem;
    }
    .modal-form-group .required { color: #c62828; }
    .modal-form-group input,
    .modal-form-group textarea {
        width: 100%; padding: .6rem .9rem;
        border: 1.5px solid #dde3ea; border-radius: 8px;
        font-size: .92rem; background: #fafafa;
        transition: border-color .15s, box-shadow .15s;
        font-family: inherit; box-sizing: border-box;
    }
    .modal-form-group input:focus,
    .modal-form-group textarea:focus {
        border-color: #2e7d32; outline: none; background: #fff;
        box-shadow: 0 0 0 3px rgba(46,125,50,.12);
    }
    .modal-form-group textarea { resize: vertical; min-height: 80px; }
    .modal-form-group .field-error { color: #c62828; font-size: .78rem; margin-top: .25rem; display: block; }

    .modal-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

    .modal-actions {
        display: flex; gap: .75rem; margin-top: 1.5rem;
        padding-top: 1rem; border-top: 1px solid #eee;
    }
    .modal-actions .btn-save {
        flex: 1; background: #2e7d32; color: #fff;
        border: none; padding: .65rem 1rem; border-radius: 8px;
        font-size: .92rem; font-weight: 600; cursor: pointer;
        transition: background .15s;
    }
    .modal-actions .btn-save:hover { background: #1b5e20; }
    .modal-actions .btn-cancel {
        flex: 1; background: #f3f4f6; color: #444;
        border: none; padding: .65rem 1rem; border-radius: 8px;
        font-size: .92rem; font-weight: 600; cursor: pointer;
        transition: background .15s;
    }
    .modal-actions .btn-cancel:hover { background: #e5e7eb; }
</style>

<div class="page-header">
    <h1>Rice Menu Management</h1>
    <button onclick="openModal()" class="btn-add">+ Add New Rice Item</button>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Rice Name</th>
                <th>Price / kg</th>
                <th>Stock (kg)</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riceItems as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $item->name }}</strong></td>
                <td>₱{{ number_format($item->price_per_kg, 2) }}</td>
                <td>
                    <span class="badge {{ $item->stock_quantity < 10 ? 'badge-red' : 'badge-green' }}">
                        {{ $item->stock_quantity }} kg
                    </span>
                </td>
                <td>{{ $item->description ?? '—' }}</td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('rice.edit', $item) }}" class="btn btn-warning">Edit</a>
                        <form method="POST" action="{{ route('rice.destroy', $item) }}"
                              style="display:inline"
                              onsubmit="return confirm('Delete this rice item?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">
                    No rice items found. <a href="#" onclick="openModal()">Add one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $riceItems->links() }}

{{-- Modal --}}
<div id="addRiceModal" class="modal-backdrop" onclick="handleBackdropClick(event)">
    <div class="modal-box">
        <div class="modal-header">
            <h2>Add New Rice Item</h2>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>

        <form method="POST" action="{{ route('rice.store') }}">
            @csrf

            <div class="modal-form-group">
                <label>Rice Name <span class="required">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="e.g. Jasmine, Brown, Dinorado">
                @error('name')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="modal-form-row">
                <div class="modal-form-group">
                    <label>Price per kg (₱) <span class="required">*</span></label>
                    <input type="number" name="price_per_kg" value="{{ old('price_per_kg') }}"
                           required min="0" step="0.01" placeholder="0.00">
                    @error('price_per_kg')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="modal-form-group">
                    <label>Stock Quantity (kg) <span class="required">*</span></label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity') }}"
                           required min="0" step="0.01" placeholder="0.00">
                    @error('stock_quantity')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="modal-form-group">
                <label>Description</label>
                <textarea name="description"
                          placeholder="Optional description of this rice variety...">{{ old('description') }}</textarea>
                @error('description')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Save Rice Item</button>
                <button type="button" onclick="closeModal()" class="btn-cancel">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('addRiceModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('addRiceModal').classList.remove('active');
        document.body.style.overflow = '';
    }
    function handleBackdropClick(e) {
        if (e.target === document.getElementById('addRiceModal')) closeModal();
    }

    @if($errors->any())
        openModal();
    @endif
</script>

@endsection