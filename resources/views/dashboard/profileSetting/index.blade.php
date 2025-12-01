@extends('layouts.dashboard.dashboardMaster')
@section('content')
    <div>
        <div class="row g-4 align-items-start">
            <div class="col-12 col-lg-6 col-md-12">
                <div class="card mb-2">
                    <div class="p-2 bg-primary text-white rounded-top">
                        <h4 class="header-title mb-1">Update Your Name</h4>
                        <p class="mb-0 small">Enter your new name to keep your profile up to date</p>
                    </div>
                    <div class="card-body">
                        <form role="form" action="{{ route('profile.name') }}" method="POST">
                            @csrf
                            <div class="row mb-3 align-items-center">
                                <label for="name" class="col-sm-3 col-form-label">Name</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control @error('name')  is-invalid  @enderror"
                                        placeholder="Enter your Name" name="name" value="{{ Auth::user()->name }}">
                                    @error('name')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary px-4">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="p-2 bg-primary text-white rounded-top">
                        <h4 class="header-title mb-1">Update Your Password</h4>
                        <p class="mb-0 small">Enter a new password to keep your account secure</p>
                    </div>
                    <div class="card-body">
                        <form role="form" action="{{ route('profile.password') }}" method="POST">
                            @csrf
                            <div class="row mb-3 align-items-center">
                                <label for="password" class="col-sm-3 col-form-label">Old Password </label>
                                <div class="col-sm-9">
                                    <input type="password"
                                        class="form-control  @error('oldpassword')  is-invalid  @enderror" id="inputEmail3"
                                        placeholder="Enter your old password" name="oldpassword"
                                        value="{{ Old('oldpassword') }}">
                                    @error('oldpassword')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3 align-items-center">
                                <label for="inputPassword" class="col-sm-3 col-form-label">New Password</label>
                                <div class="col-sm-9">
                                    <input type="password" class="form-control  @error('password')  is-invalid  @enderror"
                                        id="inputPassword" placeholder="Enter new password" name="password"
                                        value="{{ Old('password') }}">
                                    @error('password')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3 align-items-center">
                                <label for="inputPassword" class="col-sm-3 col-form-label">Confirm Password</label>
                                <div class="col-sm-9">
                                    <input type="password"
                                        class="form-control  @error('password_confirmation')  is-invalid  @enderror"
                                        id="inputPassword" placeholder="Confirm new password" name="password_confirmation"
                                        value="{{ Old('password_confirmation') }}">
                                    @error('password_confirmation')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary px-4">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6 col-md-12">
                <div class="card shadow-sm border-0 rounded-3">
                    <!-- Header -->
                    <div class="p-2 bg-primary text-white rounded-top">
                        <h4 class="header-title mb-1">Update Your Profile Picture</h4>
                        <p class="mb-0 small">Choose a new image to personalize your profile</p>
                    </div>

                    <!-- Body -->
                    <div class="card-body ">

                        <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css"
                            rel="stylesheet" />
                        <div class="container-box">
                            <form role="form" action="{{ route('profile.image') }}" method="POST"
                                enctype="multipart/form-data" id="cropForm">
                                @csrf
                                <picture>
                                    <img id="preview"
                                        src="{{ Auth::user()->image == 'default.jpg'
                                            ? asset('asset/dashboard/image/default.jpg')
                                            : asset('asset/dashboard/image/profile/' . Auth::user()->image) }}"
                                        alt="" style="width:100%; height: 200px; object-fit:contain;">
                                </picture><br>


                                <input type="file" class="form-control mt-3 @error('image')  is-invalid  @enderror"
                                    id="imageInput" accept="image/*" name="image">
                                @error('image')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary px-4 mt-3">Submit</button>
                                </div>
                            </form>

                            <!-- Modal for Cropper -->
                            <div class="modal fade" id="cropModal" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Crop Image</h5>
                                        </div>
                                        <div class="modal-body d-flex justify-content-center">
                                            <div class="crop-box">
                                                <img id="image" style="max-width:100%; max-height:100%;">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button id="cropBtn" class="btn btn-primary" type="button">Crop &
                                                Generate</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <p id="errorMsg"></p>
                        </div>

                        <!-- Bootstrap JS -->
                        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
                        <!-- Cropper JS -->
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

                        <script>
                            let cropper;
                            const input = document.getElementById("imageInput");
                            const image = document.getElementById("image");
                            const preview = document.getElementById("preview");
                            const cropBtn = document.getElementById("cropBtn");
                            const errorMsg = document.getElementById("errorMsg");
                            const modalEl = document.getElementById('cropModal');
                            const modal = new bootstrap.Modal(modalEl);
                            const form = document.getElementById('cropForm');

                            // When a new file is selected
                            input.addEventListener("change", function(e) {
                                const file = e.target.files[0];
                                if (!file) return;

                                const url = URL.createObjectURL(file);
                                image.src = url;
                                modal.show();

                                // Initialize Cropper after modal is shown
                                modalEl.addEventListener('shown.bs.modal', function handler() {
                                    if (cropper) cropper.destroy();

                                    cropper = new Cropper(image, {
                                        aspectRatio: 200 / 200,
                                        viewMode: 1,
                                        autoCropArea: 1,
                                        dragMode: 'move',
                                        background: false,
                                        responsive: false,
                                        minContainerWidth: 500,
                                        minContainerHeight: 500,
                                    });

                                    modalEl.removeEventListener('shown.bs.modal', handler);
                                });
                            });

                            // When Crop button is clicked
                            cropBtn.addEventListener("click", function() {
                                const canvas = cropper.getCroppedCanvas({
                                    width: 500,
                                    height: 500
                                });

                                // Preview cropped image
                                preview.src = canvas.toDataURL("image/jpeg", 0.9);

                                // Convert cropped canvas to Blob and replace file input
                                canvas.toBlob(function(blob) {
                                    const sizeKB = (blob.size / 1024).toFixed(2);

                                    if (sizeKB > 250) {
                                        errorMsg.innerText = "⚠️ File size exceeds 250KB!";
                                    } else {
                                        errorMsg.innerText = "";

                                        // Replace the file input with cropped blob
                                        const file = new File([blob], "cropped.jpg", {
                                            type: "image/jpeg"
                                        });
                                        const dataTransfer = new DataTransfer();
                                        dataTransfer.items.add(file);
                                        input.files = dataTransfer.files;

                                        modal.hide();
                                    }
                                }, "image/jpeg", 0.9);
                            });
                        </script>

                    </div>
                </div>
            </div>
        </div>
    </div>


    @if (session('success'))
        <div id="flash-alert-success" class="alert alert-success alert-dismissible fade show" role="alert"
            class="alert">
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
