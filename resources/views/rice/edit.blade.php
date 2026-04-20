@extends('layouts.app')
@section('title', 'Edit Rice Item')

@section('content')
<div class="page-header">
    <h1>✏ Edit Rice Item</h1>
    <a href="{{ route('rice.index') }}" class="btn btn-secondary">← Back to List</a>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('rice.update', $riceItem) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Rice Name <span class="required">*</span></label>
            <input type="text" id="name" name="name"
                   value="{{ old('name', $riceItem->name) }}" required
                   placeholder="e.g. Jasmine, Brown, Dinorado">
            @error('name')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price_per_kg">Price per kg (₱) <span class="required">*</span></label>
                <input type="number" id="price_per_kg" name="price_per_kg"
                       value="{{ old('price_per_kg', $riceItem->price_per_kg) }}" required
                       min="0" step="0.01">
                @error('price_per_kg')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="stock_quantity">Stock Quantity (kg) <span class="required">*</span></label>
                <input type="number" id="stock_quantity" name="stock_quantity"
                       value="{{ old('stock_quantity', $riceItem->stock_quantity) }}" required
                       min="0" step="0.01">
                @error('stock_quantity')<span class="field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"
                      placeholder="Optional description...">{{ old('description', $riceItem->description) }}</textarea>
            @error('description')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Update Rice Item</button>
            <a href="{{ route('rice.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
