@extends('layouts.app')

@section('content')
<div class="row mb-5">
    <div class="col-lg-12">
        <div class="p-5 mb-4 bg-white shadow-sm rounded-4 text-center">
            <h1 class="display-4 fw-bold text-dark mb-3">About Library Pro</h1>
            <p class="lead text-muted mx-auto" style="max-width: 800px;">
                Library Pro is a next-generation management system designed to streamline the organization of literary collections. 
                Built with precision and scalability in mind, we empower librarians and readers alike.
            </p>
        </div>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-6 mb-4 mb-md-0">
        <div class="h-100 p-5 bg-primary text-white rounded-4 shadow-sm">
            <h2 class="fw-bold mb-4">Our Mission</h2>
            <p class="fs-5">To digitize and preserve knowledge by providing the world's most intuitive and powerful library management tools.</p>
            <ul class="list-unstyled mt-4">
                <li><i class="bi bi-check2-circle me-2"></i> User-centric design</li>
                <li><i class="bi bi-check2-circle me-2"></i> Scalable infrastructure</li>
                <li><i class="bi bi-check2-circle me-2"></i> Real-time data management</li>
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="h-100 p-5 bg-white border rounded-4 shadow-sm">
            <h2 class="fw-bold text-dark mb-4">The Technology</h2>
            <p class="fs-5 text-muted">Leveraging the latest stable frameworks to ensure reliability and performance.</p>
            <div class="d-flex flex-wrap mt-4">
                <span class="badge bg-light text-dark border p-2 px-3 me-2 mb-2">Laravel 9.x</span>
                <span class="badge bg-light text-dark border p-2 px-3 me-2 mb-2">PHP 8.x</span>
                <span class="badge bg-light text-dark border p-2 px-3 me-2 mb-2">Bootstrap 5.3</span>
                <span class="badge bg-light text-dark border p-2 px-3 me-2 mb-2">SQLite 3</span>
            </div>
        </div>
    </div>
</div>

<div class="row pt-4">
    <div class="col-12 text-center mb-5">
        <h2 class="fw-bold text-dark">Meet Our Expert Team</h2>
        <div class="mx-auto bg-primary rounded" style="height: 4px; width: 60px;"></div>
    </div>
    
    <!-- Lead Developer -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-0 text-center p-4">
            <div class="mx-auto mb-4 rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                <i class="bi bi-code-slash text-primary fs-1"></i>
            </div>
            <div class="card-body p-0">
                <h4 class="fw-bold text-dark mb-1">CINDY D. MOHILLO</h4>
                <p class="text-primary fw-semibold mb-3">Lead Developer</p>
                <p class="text-muted small">Specializes in Laravel architecture and backend optimization, ensuring a robust core for Library Pro.</p>
            </div>
        </div>
    </div>

    <!-- UI/UX Designer -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-0 text-center p-4">
            <div class="mx-auto mb-4 rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                <i class="bi bi-palette text-danger fs-1"></i>
            </div>
            <div class="card-body p-0">
                <h4 class="fw-bold text-dark mb-1">IRENE M. MUARES</h4>
                <p class="text-danger fw-semibold mb-3">UI/UX Designer</p>
                <p class="text-muted small">Focused on creating intuitive user journeys and modern aesthetic standards using Bootstrap and CSS.</p>
            </div>
        </div>
    </div>

    <!-- Database Administrator -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-0 text-center p-4">
            <div class="mx-auto mb-4 rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                <i class="bi bi-database text-success fs-1"></i>
            </div>
            <div class="card-body p-0">
                <h4 class="fw-bold text-dark mb-1">MELOGENE V. PACULANANG</h4>
                <p class="text-success fw-semibold mb-3">Database Administrator</p>
                <p class="text-muted small">Expert in data integrity and relational mapping, managing the SQLite architecture with extreme precision.</p>
            </div>
        </div>
    </div>
</div>
@endsection
