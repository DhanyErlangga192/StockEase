@extends('layouts.app')

@section('title', 'Edit Category')

@section('page-title', 'Edit Category')

@section('content')

    <!-- Page Header -->
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Category</h4>
        <p style="color: #94a3b8;">
            Update the information of this inventory category.
        </p>
    </div>

    <!-- Category Form -->
    <div class="content-card">

        <form action="{{ route('categories.update', $category->id) }}" method="POST">

            @csrf
            @method('PUT')

            <!-- Category Name -->
            <div class="mb-4">
                <label for="name" class="form-label fw-semibold">
                    Category Name <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $category->name) }}"
                    placeholder="Enter category name"
                    required
                >

                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="form-label fw-semibold">
                    Description
                </label>

                <textarea
                    name="description"
                    id="description"
                    rows="4"
                    class="form-control @error('description') is-invalid @enderror"
                    placeholder="Enter category description (optional)"
                >{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    Update Category
                </button>

                <a href="{{ route('categories.index') }}"
                    class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </div>

@endsection