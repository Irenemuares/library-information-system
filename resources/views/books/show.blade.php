@extends('layouts.app')

@section('content')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Book Details</h1>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0">{{ $book->title }}</h5>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-sm-3 fw-bold">Author:</div>
            <div class="col-sm-9">{{ $book->author }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-3 fw-bold">Published Year:</div>
            <div class="col-sm-9">{{ $book->published_year }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-3 fw-bold">Genre:</div>
            <div class="col-sm-9">{{ $book->genre }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-3 fw-bold">Description:</div>
            <div class="col-sm-9">{{ $book->description ?: 'No description provided.' }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-3 fw-bold">Date Added:</div>
            <div class="col-sm-9">{{ $book->created_at->format('F j, Y, g:i a') }}</div>
        </div>
    </div>
    <div class="card-footer text-end">
        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
</div>
@endsection
