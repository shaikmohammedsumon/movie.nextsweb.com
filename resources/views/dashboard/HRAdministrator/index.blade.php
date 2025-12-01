@extends('layouts.dashboard.dashboardMaster')

@section('content')
    <div>
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">HR Administrato</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover table-striped align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Role</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone }}</td>
                                <td>
                                    <form action="{{ route('hr.administrato.role', $user->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf

                                        <select name="role"
                                            class="form-select form-select-sm bg-info text-white border-0 fw-semibold text-center"
                                            style="width: 130px; cursor: pointer;" onchange="this.form.submit()">
                                            <option value="{{ $user->role }}" selected disabled>
                                                {{ ucfirst($user->role) }}
                                            </option>
                                            <option value="admin">Admin</option>
                                            <option value="maneger">Maneger</option>
                                            <option value="user">User</option>
                                        </select>
                                    </form>

                                </td>
                                <td>
                                    <a href="{{ route('hr.administrato.status',$user->id) }}"
                                        class="btn btn-sm  text-white {{ $user->status == 'active' ? 'btn-success' : 'btn-danger' }}">
                                        {{ $user->status }}
                                    </a>
                                </td>
                                <td>
                                    <!-- View Button -->
                                    <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal"
                                        data-bs-target="#viewUserModal{{ $user->id }}">
                                        <i class="bi bi-eye"></i> View
                                    </button>

                                    <!-- Edit Button -->
                                    {{-- <button class="btn btn-sm btn-warning text-white">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button> --}}

                                    <!-- Delete Button -->
                                    <a href="{{ route('hr.administrato.delete', $user->id) }}"
                                        class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>

                            <!-- User View Modal -->
                            <div class="modal fade" id="viewUserModal{{ $user->id }}" tabindex="-1"
                                aria-labelledby="viewUserModalLabel{{ $user->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title" id="viewUserModalLabel{{ $user->id }}">
                                                User Details
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-start">
                                            <div class="d-flex">
                                                <div class="m-2">
                                                    <img src="{{ asset('asset/dashboard/image/profile') }}/{{ $user->image }}"
                                                        alt="" style="width: 200px; height: 150px;">
                                                </div>
                                                <div class="m-2">
                                                    <p><strong>Name:</strong> {{ $user->name }}</p>
                                                    <p><strong>Email:</strong> {{ $user->email }}</p>
                                                    <p><strong>Phone:</strong> {{ $user->phone }}</p>
                                                    <p><strong>Role:</strong> {{ $user->role }}</p>
                                                    <p><strong>Status:</strong>
                                                        {{ $user->status }}
                                                </div>
                                            </div>

                                            </p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No Data found!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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
