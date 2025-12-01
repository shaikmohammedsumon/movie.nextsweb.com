@extends('layouts.dashboard.dashboardMaster')
@section('content')
    <div>
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Create a new category</h4>
            </div>
            <div class="card-body">
                <div>
                    @if (!empty($categoriesEdit))
                        <form action="{{ route('category.update',$categoriesEdit->slug) }}" method="POST">
                            @csrf
                           @method('PUT')
                            <div class="row mb-3">

                                <div class="col-12 col-md-6 col-lg-3">
                                    <label class="btn-dark w-100 p-2 text-center">Category Name :</label>
                                </div>

                                <div class="col-12 col-md-6 col-lg-3">
                                    <input type="text" name="name" placeholder="Enter your category"
                                        class="form-control @error('name') is-invalid @enderror" value="{{ $categoriesEdit->name }}">
                                </div>
                                <div class="col-12 col-md-12 col-lg-2 mt-2 mt-lg-0">
                                    <button class="btn btn-success w-100">Save</button>
                                </div>
                            </div>
                        </form>
                    @else
                        <form action="{{ route('category.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">

                            <div class="col-12 col-md-6 col-lg-3">
                                <label class="btn-dark w-100 p-2 text-center">Category Name :</label>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <input type="text" name="name" placeholder="Enter your category"
                                    class="form-control @error('name') is-invalid @enderror">
                            </div>

                            <div class="col-12 col-md-12 col-lg-2 mt-2 mt-lg-0">
                                <button class="btn btn-success w-100">Save</button>
                            </div>

                        </div>


                        </form>
                    @endif

                </div>
                <div style="overflow-x: auto;">
                    <table class="table table-bordered table-hover table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $view)
                                <tr>
                                    <th scope="row">{{ $loop->index + 1 }}</th>
                                    <td>{{ $view->name }}</td>

                                    <td><a href="{{ route('category.show', $view->slug) }}"
                                            class="btn btn-sm {{ ($view->status == 'active')  ? 'btn-success' :  'btn-danger' }}">{{ $view->status }}</a></td>
                                    <td class="d-flex gap-2 justify-content-center">

                                        <a href="{{ route('category.edit', $view->slug) }}"
                                            class="btn btn-sm btn-warning text-white d-flex gap-2">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>

                                        <form action="{{ route('category.destroy', $view->slug) }}" method="POST"
                                            onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger d-flex gap-2">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No Data found!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
    @if (session('success'))
        <div id="flash-alert-success" class="alert alert-success alert-dismissible fade show" role="alert" class="alert">
            {{ session('success') }}
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.getElementById('flash-alert-success');
            const errorAlert = document.getElementById('flash-alert-error');

            if (successAlert) {
                setTimeout(() => {
                    bootstrap.Alert.getOrCreateInstance(successAlert).close();
                }, 3000); // alert disappears after 3 seconds
            }

            if (errorAlert) {
                setTimeout(() => {
                    bootstrap.Alert.getOrCreateInstance(errorAlert).close();
                }, 2000); // alert disappears after 3 seconds
            }
        });
    </script>
@endsection
