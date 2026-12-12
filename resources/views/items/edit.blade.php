@extends('layouts.app')

@section('title', 'Edit Item')

@section('page-title', 'Edit Item')

@section('content')

    <!-- Page Header -->
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Item</h4>
        <p style="color: #94a3b8;">
            Update the information of this inventory item.
        </p>
    </div>

    <!-- Item Form -->
    <div class="content-card">

        <form action="{{ route('items.update', $item->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="row g-4">

                <!-- Item Code -->
                <div class="col-md-6">
                    <label for="item_code" class="form-label fw-semibold">
                        Item Code <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="item_code"
                        id="item_code"
                        class="form-control @error('item_code') is-invalid @enderror"
                        value="{{ old('item_code', $item->item_code) }}"
                        required
                    >

                    @error('item_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Item Name -->
                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold">
                        Item Name <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $item->name) }}"
                        required
                    >

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Category -->
                <div class="col-md-6">
                    <label for="category_id" class="form-label fw-semibold">
                        Category <span class="text-danger">*</span>
                    </label>

                    <select
                        name="category_id"
                        id="category_id"
                        class="form-select @error('category_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Select a category</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Unit -->
                <div class="col-md-6">
                    <label for="unit" class="form-label fw-semibold">
                        Unit <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="unit"
                        id="unit"
                        class="form-control @error('unit') is-invalid @enderror"
                        value="{{ old('unit', $item->unit) }}"
                        required
                    >

                    @error('unit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="col-12">
                    <label for="description" class="form-label fw-semibold">
                        Description
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Enter item description (optional)"
                    >{{ old('description', $item->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <!-- Form Actions -->
            <div class="d-flex gap-2 mt-4">

                <button type="submit" class="btn btn-primary">
                    Update Item
                </button>

                <a href="{{ route('items.index') }}"
                    class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </div>

@endsection