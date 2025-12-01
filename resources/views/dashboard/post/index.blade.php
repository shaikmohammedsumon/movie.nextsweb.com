@extends('layouts.dashboard.dashboardMaster')
@section('content')
    <div>
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Post List</h4>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-end">
                    <a href="{{ route('post.create') }}" class="btn btn-sm btn-success mb-2"><i class="bi bi-plus-square"></i>
                        Create New</a>
                </div>

                <table class="table table-bordered table-hover table-striped align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Image</th>
                            <th scope="col">title</th>
                            <th scope="col">Category</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($posts as $view)
                            <tr>
                                <th scope="row">{{ $loop->index + 1 }}</th>
                                <td><img src="{{ asset('asset/dashboard/image/post') }}/{{ $view->image }}" alt=""
                                        style="height: 50px"></td>
                                <td>{{ $view->title }}</td>
                                <td>{{ $view->category }}</td>
                                <td><a href="{{ route('post.status', $view->slug) }}"
                                        class="btn btn-sm {{ $view->status == 'active' ? 'btn-success' : 'btn-danger' }}">{{ $view->status }}</a>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('post.edit', $view->slug) }}"
                                            class="btn btn-sm btn-warning text-white d-flex gap-2">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="{{ route('post.delete', $view->slug) }}"
                                            class="btn btn-sm btn-danger text-white d-flex gap-2">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No Data found!</td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
                {{$posts->links()}}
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
