@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('books.index') }}" class="btn btn-light rounded-circle me-3 shadow-sm">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="h3 fw-bold text-dark mb-0">Edit Book Entry</h1>
                <p class="text-muted mb-0">Update the information for <span class="text-primary font-italic">"{{ $book->title }}"</span></p>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                <div class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill me-2"></i>Please correct the following:</div>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm border-0 rounded-4 p-2">
            <div class="card-body p-4">
                <form action="{{ route('books.update', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="title" class="form-label fw-semibold">Book Title</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-type"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0 shadow-none" id="title" name="title" value="{{ old('title', $book->title) }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="author" class="form-label fw-semibold">Author Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0 shadow-none" id="author" name="author" value="{{ old('author', $book->author) }}" required>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="published_year" class="form-label fw-semibold">Published Year</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-calendar3"></i></span>
                                <input type="number" class="form-control border-start-0 ps-0 shadow-none" id="published_year" name="published_year" value="{{ old('published_year', $book->published_year) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 mt-4 mt-md-0">
                            <label for="genre" class="form-label fw-semibold">Genre</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-tag"></i></span>
                                <select class="form-select border-start-0 ps-0 shadow-none" id="genre" name="genre" required>
                                    <option value="" disabled>Select Genre</option>
                                    <option value="Fiction" {{ old('genre', $book->genre) == 'Fiction' ? 'selected' : '' }}>Fiction</option>
                                    <option value="Non-Fiction" {{ old('genre', $book->genre) == 'Non-Fiction' ? 'selected' : '' }}>Non-Fiction</option>
                                    <option value="Mystery" {{ old('genre', $book->genre) == 'Mystery' ? 'selected' : '' }}>Mystery</option>
                                    <option value="Science Fiction" {{ old('genre', $book->genre) == 'Science Fiction' ? 'selected' : '' }}>Science Fiction</option>
                                    <option value="Fantasy" {{ old('genre', $book->genre) == 'Fantasy' ? 'selected' : '' }}>Fantasy</option>
                                    <option value="Biography" {{ old('genre', $book->genre) == 'Biography' ? 'selected' : '' }}>Biography</option>
                                    <option value="History" {{ old('genre', $book->genre) == 'History' ? 'selected' : '' }}>History</option>
                                    <option value="Horror" {{ old('genre', $book->genre) == 'Horror' ? 'selected' : '' }}>Horror</option>
                                    <option value="Romance" {{ old('genre', $book->genre) == 'Romance' ? 'selected' : '' }}>Romance</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Summary / Description</label>
                        <textarea class="form-control shadow-none" id="description" name="description" rows="4">{{ old('description', $book->description) }}</textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                        <a href="{{ route('books.index') }}" class="btn btn-light px-4 py-2 border">Cancel</a>
                        <button type="submit" class="btn btn-success px-5 py-2">
                            <i class="bi bi-check-lg me-2"></i>Update Book Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control:focus {
        border-color: #198754; /* Success color for edit */
        box-shadow: none;
    }
    .input-group-text {
        transition: border-color 0.15s ease-in-out;
    }
    .input-group:focus-within .input-group-text,
    .input-group:focus-within .form-control {
        border-color: #198754;
    }
</style>
@endsection
