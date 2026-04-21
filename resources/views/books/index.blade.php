@extends('layouts.app')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h1 class="h3 fw-bold text-dark mb-0">Book Inventory</h1>
        <p class="text-muted mb-0">Manage and track your entire library collection.</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('books.create') }}" class="btn btn-primary px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Add New Book
        </a>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light text-muted small text-uppercase">
                <tr>
                    <th class="ps-4 border-0">ID</th>
                    <th class="border-0">Title</th>
                    <th class="border-0">Author</th>
                    <th class="border-0">Genre</th>
                    <th class="border-0">Year</th>
                    <th class="text-end pe-4 border-0">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr>
                    <td class="ps-4 text-muted">#{{ $book->id }}</td>
                    <td><div class="fw-bold text-dark">{{ $book->title }}</div></td>
                    <td>{{ $book->author }}</td>
                    <td><span class="badge bg-light text-dark border px-3 py-2 fw-normal">{{ $book->genre }}</span></td>
                    <td><span class="text-muted">{{ $book->published_year }}</span></td>
                    <td class="text-end pe-4">
                        <div class="btn-group shadow-sm rounded-3 overflow-hidden">
                            <!-- Data attributes used for dynamic modal population -->
                            <button type="button" class="btn btn-white btn-sm border view-book-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#viewBookModal"
                                    data-title="{{ $book->title }}"
                                    data-author="{{ $book->author }}"
                                    data-genre="{{ $book->genre }}"
                                    data-year="{{ $book->published_year }}"
                                    data-desc="{{ $book->description ?: 'No description available.' }}"
                                    data-edit-url="{{ route('books.edit', $book->id) }}">
                                <i class="bi bi-eye text-primary"></i>
                            </button>
                            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-white btn-sm border">
                                <i class="bi bi-pencil-square text-success"></i>
                            </a>
                            <button type="button" class="btn btn-white btn-sm border delete-book-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteBookModal"
                                    data-title="{{ $book->title }}"
                                    data-delete-url="{{ route('books.destroy', $book->id) }}">
                                <i class="bi bi-trash3 text-danger"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="text-muted">
                            <i class="bi bi-journal-x fs-1 mb-3 d-block"></i>
                            <p class="mb-0">No books found in the collection.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- SINGLE GLOBAL VIEW MODAL -->
<div class="modal fade" id="viewBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Book Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start p-4">
                <div class="text-center mb-4">
                    <div class="mx-auto mb-3 rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-book text-primary fs-1"></i>
                    </div>
                    <h4 id="modal-title" class="fw-bold text-dark mb-1"></h4>
                    <p id="modal-author" class="text-muted"></p>
                </div>
                
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block text-uppercase">Genre</small>
                            <span id="modal-genre" class="fw-bold"></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block text-uppercase">Year</small>
                            <span id="modal-year" class="fw-bold"></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block text-uppercase mb-1">Description</small>
                            <p id="modal-desc" class="mb-0 small text-dark"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Close</button>
                <a id="modal-edit-link" href="#" class="btn btn-primary px-4">Edit Details</a>
            </div>
        </div>
    </div>
</div>

<!-- SINGLE GLOBAL DELETE MODAL -->
<div class="modal fade" id="deleteBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body p-4 text-center">
                <i class="bi bi-exclamation-circle text-danger display-4 mb-3 d-block"></i>
                <h5 class="fw-bold">Delete Book?</h5>
                <p class="text-muted small">Are you sure you want to delete <strong id="delete-modal-title"></strong>? This action cannot be undone.</p>
                <div class="d-grid gap-2 mt-4">
                    <form id="delete-form" action="" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100 py-2 rounded-3">Yes, Delete Book</button>
                    </form>
                    <button type="button" class="btn btn-light w-100 py-2 rounded-3" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle View Modal
    const viewModal = document.getElementById('viewBookModal');
    viewModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        document.getElementById('modal-title').textContent = button.getAttribute('data-title');
        document.getElementById('modal-author').textContent = 'by ' + button.getAttribute('data-author');
        document.getElementById('modal-genre').textContent = button.getAttribute('data-genre');
        document.getElementById('modal-year').textContent = button.getAttribute('data-year');
        document.getElementById('modal-desc').textContent = button.getAttribute('data-desc');
        document.getElementById('modal-edit-link').href = button.getAttribute('data-edit-url');
    });

    // Handle Delete Modal
    const deleteModal = document.getElementById('deleteBookModal');
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        document.getElementById('delete-modal-title').textContent = button.getAttribute('data-title');
        document.getElementById('delete-form').action = button.getAttribute('data-delete-url');
    });
});
</script>

<style>
    .btn-white { background-color: #fff; border-color: #dee2e6; }
    .btn-white:hover { background-color: #f8f9fa; border-color: #ced4da; }
    /* Fix for modal shuttering */
    body.modal-open { padding-right: 0 !important; overflow-y: scroll !important; }
</style>
@endsection
