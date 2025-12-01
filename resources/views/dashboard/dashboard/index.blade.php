@extends('layouts.dashboard.dashboardMaster')
@section('content')
    <div class="row">
        <div class="col">
            <div class="card p-5">
                <div class="row text-center g-3 justify-content-center">

                    <!-- Card Item -->
                    <div class="col-12 col-md-4 col-lg-2">
                        <a href="{{ route('post') }}" class="text-decoration-none text-dark">
                            <div class="card p-3 h-100 shadow-sm hover-shadow">
                                <i class="bi bi-file-earmark-text fs-2 mb-2"></i>
                                <h5 class="mb-0">POST</h5>
                            </div>
                        </a>
                    </div>


                    <!-- Card Item -->
                    <div class="col-12 col-md-4 col-lg-2">
                        <a href="{{ route('category.index') }}" class="text-decoration-none text-dark">
                            <div class="card p-3 h-100 shadow-sm hover-shadow">
                               <i class="bi bi-grid-1x2 fs-2 mb-2"></i>
                                <h5 class="mb-0"> Category</h5>
                            </div>
                        </a>
                    </div>

                    <!-- Card Item -->
                    <div class="col-12 col-md-4 col-lg-2">
                        <a href="{{ route('profile.index') }}" class="text-decoration-none text-dark">
                            <div class="card p-3 h-100 shadow-sm hover-shadow">
                                <i class="bi bi-gear fs-2 mb-2"></i>
                                <h5 class="mb-0">Setting</h5>
                            </div>
                        </a>
                    </div>

                    <!-- Card Item -->
                    <div class="col-12 col-md-4 col-lg-2">
                        <a href="{{ route('hr.administrato') }}" class="text-decoration-none text-dark">
                            <div class="card p-3 h-100 shadow-sm hover-shadow">
                                <i class="bi bi-person-gear fs-2 mb-2"></i>
                                <h5 class="mb-0">HR Administrator</h5>
                            </div>
                        </a>
                    </div>
                    




                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-shadow:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            transition: 0.3s;
            background: rgb(10, 110, 10);
            color: white;
        }
    </style>
@endsection
