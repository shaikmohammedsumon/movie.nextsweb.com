@extends('layouts.dashboard.dashboardMaster')
@section('content')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet" />
    <div>

        @if (!empty($edits))
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Create a new Post</h4>
                </div>
                <div class="card-body">
                    <div>
                        <form role="form" action="{{ route('post.update', $edits->slug) }}" method="POST"
                            enctype="multipart/form-data" id="cropForm">
                            @csrf

                            <div class="row">
                                <div class="col-12  col-lg-6 col-md-12">
                                    <div class="card p-3">
                                        <picture>
                                            <img id="preview"
                                                src="{{ asset('asset/dashboard/image/post') }}/{{ $edits->image }}"alt=""
                                                style="width:100%; height: 200px; object-fit:contain;">
                                        </picture><br>

                                        <input type="file"
                                            class="form-control mt-3 @error('image')  is-invalid  @enderror" id="imageInput"
                                            accept="image/*" name="image" value="{{ $edits->image }}">


                                        <div class="row mb-2 align-items-center mt-3">
                                            <label for="title" class="col-sm-3 col-form-label">title</label>
                                            <div class="col-sm-9">
                                                <input type="text"
                                                    class="form-control @error('title')  is-invalid  @enderror"
                                                    placeholder="Enter your title" name="title"
                                                    value="{{ $edits->title }}">

                                            </div>
                                        </div>

                                        <div class="row mb-2 align-items-center mt-3">
                                            <label for="title" class="col-sm-3 col-form-label">Category</label>
                                            <div class="col-sm-9">

                                                <select name="category"
                                                    class="form-control @error('category')  is-invalid  @enderror">
                                                    <option selected value="{{ $edits->category }}">{{ $edits->category }}
                                                    </option>
                                                    @foreach ($categorys as $category)
                                                        <option value="{{ $category->name }}">{{ $category->name }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-12  col-lg-6 col-md-12">

                                    <section class="main_section">
                                        <div class="card p-4 shadow-sm">
                                            <h5 class="mb-3">Description :</h5>

                                            <!-- Font & Size -->
                                            <div class="row mb-3">
                                                <div class="col-9">
                                                    <select id="fontFamily" class="form-select">
                                                        <option value="Calibri">Calibri</option>
                                                        <option value="Arial">Arial</option>
                                                        <option value="Times New Roman">Times New Roman</option>
                                                    </select>
                                                </div>
                                                <div class="col-3">
                                                    <select id="fontSize" class="form-select">
                                                        <option value="12">12</option>
                                                        <option value="14" selected>14</option>
                                                        <option value="16">16</option>
                                                        <option value="18">18</option>
                                                        <option value="20">20</option>
                                                        <option value="22">22</option>
                                                        <option value="24">24</option>
                                                        <option value="26">26</option>
                                                        <option value="28">28</option>
                                                        <option value="30">30</option>
                                                        <option value="32">32</option>
                                                        <option value="34">34</option>
                                                        <option value="36">36</option>
                                                        <option value="38">38</option>
                                                        <option value="40">40</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Formatting Buttons -->
                                            <div class="mb-3">
                                                <button type="button" class="btn-format"
                                                    onclick="format('bold')">B</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('italic')">I</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('underline')">U</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('justifyLeft')">Left</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('justifyCenter')">Center</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('justifyRight')">Right</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('insertUnorderedList')">Bullets</button>
                                                <button type="button" class="btn-format" onclick="changeLineSpacing()">Line
                                                    Space</button>
                                                <button type="button" class="btn-format"
                                                    onclick="addImage()">Image</button>
                                                <input type="file" id="imageInpudescriptiont" accept="image/*" hidden />
                                            </div>

                                            <div class="editor form-control @error('title') is-invalid @enderror"
                                                contenteditable="true"
                                                style="height: 200px; border: 1px solid green; outline: none; padding: 5px; overflow: scroll;"
                                                id="editor">{!! $edits->description !!}</div>

                                            <!-- Resize Controls -->
                                            <div id="resizeControls" class="d-flex align-items-center gap-2 mt-2">
                                                <div class="row g-3">

                                                    <!-- Width -->
                                                    <div class="col-12 col-md-6">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <label class="fw-semibold">Width:</label>
                                                            <input type="range" id="widthSlider" min="10"
                                                                max="2000" value="300" style="width:150px;">
                                                            <input type="number" id="widthInput" min="10"
                                                                max="2000" value="300" class="form-control w-25">
                                                        </div>
                                                    </div>

                                                    <!-- Height -->
                                                    <div class="col-12 col-md-6">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <label class="fw-semibold">Height:</label>
                                                            <input type="range" id="heightSlider" min="10"
                                                                max="2000" value="300" style="width:150px;">
                                                            <input type="number" id="heightInput" min="10"
                                                                max="2000" value="300" class="form-control w-25">
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>

                                            <div id="livePreview" hidden></div>

                                            <textarea id="editorshowArea" class="editor mt-3" name="description" rows="8" hidden>{{ $edits->description }}</textarea>
                                        </div>
                                    </section>




                                </div>

                                <div class="row mt-3">

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">01</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadOneTitle" value="{{ $edits->downloadOneTitle }}">
                                        <input type="text" class="form-control" name="downloadOne"
                                            value="{{ $edits->downloadOne }}">
                                    </div>

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">02</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadTwoTitle" value="{{ $edits->downloadTwoTitle }}">
                                        <input type="text" class="form-control" name="downloadTwo"
                                            value="{{ $edits->downloadTwo }}">
                                    </div>


                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">03</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadThreeTitle" value="{{ $edits->downloadThreeTitle }}">
                                        <input type="text" class="form-control" name="downloadThree"
                                            value="{{ $edits->downloadThree }}">
                                    </div>

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">04</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadFourTitle" value="{{ $edits->downloadFourTitle }}">
                                        <input type="text" class="form-control" name="downloadFour"
                                            value="{{ $edits->downloadFour }}">
                                    </div>



                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">05</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadFiveTitle" value="{{ $edits->downloadFiveTitle }}">
                                        <input type="text" class="form-control" name="downloadFive"
                                            value="{{ $edits->downloadFive }}">
                                    </div>

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">06</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadSixTitle" value="{{ $edits->downloadSixTitle }}">
                                        <input type="text" class="form-control" name="downloadSix"
                                            value="{{ $edits->downloadSix }}">
                                    </div>


                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">07</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadSevenTitle" value="{{ $edits->downloadSevenTitle }}">
                                        <input type="text" class="form-control" name="downloadSeven"
                                            value="{{ $edits->downloadSeven }}">
                                    </div>

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">08</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadEightTitle" value="{{ $edits->downloadEightTitle }}">
                                        <input type="text" class="form-control" name="downloadEight"
                                            value="{{ $edits->downloadEight }}">
                                    </div>


                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">09</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadNineTitle" value="{{ $edits->downloadNineTitle }}">
                                        <input type="text" class="form-control" name="downloadNine"
                                            value="{{ $edits->downloadNine }}">
                                    </div>

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">10</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadTenTitle" value="{{ $edits->downloadTenTitle }}">
                                        <input type="text" class="form-control" name="downloadTen"
                                            value="{{ $edits->downloadTen }}">
                                    </div>
                                </div>

                                <style>
                                    .form-control::placeholder {
                                        color: white;
                                        opacity: 1;
                                    }
                                </style>

                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary px-4 mt-3">Submit</button>
                            </div>
                        </form>

                        <!-- Modal for Cropper -->
                        <div class="modal fade" id="cropModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Crop Image</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body text-center">
                                        <div class="crop-container">
                                            <img id="image">
                                            <div class="crop-box"></div>
                                            <div id="resizeHandle"></div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button id="cropBtn" class="btn btn-primary">Crop & Compress</button>
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancel</button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>


                </div>

            </div>
        @else
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Create a new Post</h4>
                </div>
                <div class="card-body">
                    <div>
                        <form role="form" action="{{ route('post.create.save') }}" method="POST"
                            enctype="multipart/form-data" id="cropForm">
                            @csrf

                            <div class="row">
                                <div class="col-12  col-lg-6 col-md-12">
                                    <div class="card p-3">
                                        <picture>
                                            <img id="preview" src="../../public/defualt/defualt.jpg" alt="">
                                        </picture><br>

                                        <label class="form-label mt-3">Select Image</label>

                                        <!-- Cropped Image Hidden Input -->
                                        <input type="file"
                                            class="form-control mt-3 @error('image')  is-invalid  @enderror"
                                            id="imageInput" accept="image/*" name="image">

                                        <div class="row mb-2 align-items-center mt-3">
                                            <label for="title" class="col-sm-3 col-form-label">title</label>
                                            <div class="col-sm-9">
                                                <input type="text"
                                                    class="form-control @error('title')  is-invalid  @enderror"
                                                    placeholder="Enter your title" name="title">

                                            </div>
                                        </div>

                                        <div class="row mb-2 align-items-center mt-3">
                                            <label for="title" class="col-sm-3 col-form-label">Category</label>
                                            <div class="col-sm-9">

                                                <select name="category"
                                                    class="form-control @error('category')  is-invalid  @enderror">
                                                    <option selected disabled>Select</option>
                                                    @foreach ($categorys as $category)
                                                        <option value="{{ $category->name }}">{{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-12  col-lg-6 col-md-12">

                                    <section class="main_section">
                                        <div class="card p-4 shadow-sm">
                                            <h5 class="mb-3">Description :</h5>

                                            <!-- Font & Size -->
                                            <div class="row mb-3">
                                                <div class="col-9">
                                                    <select id="fontFamily" class="form-select">
                                                        <option value="Calibri">Calibri</option>
                                                        <option value="Arial">Arial</option>
                                                        <option value="Times New Roman">Times New Roman</option>
                                                    </select>
                                                </div>
                                                <div class="col-3">
                                                    <select id="fontSize" class="form-select">
                                                        <option value="12">12</option>
                                                        <option value="14" selected>14</option>
                                                        <option value="16">16</option>
                                                        <option value="18">18</option>
                                                        <option value="20">20</option>
                                                        <option value="22">22</option>
                                                        <option value="24">24</option>
                                                        <option value="26">26</option>
                                                        <option value="28">28</option>
                                                        <option value="30">30</option>
                                                        <option value="32">32</option>
                                                        <option value="34">34</option>
                                                        <option value="36">36</option>
                                                        <option value="38">38</option>
                                                        <option value="40">40</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Formatting Buttons -->
                                            <div class="mb-3">
                                                <button type="button" class="btn-format"
                                                    onclick="format('bold')">B</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('italic')">I</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('underline')">U</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('justifyLeft')">Left</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('justifyCenter')">Center</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('justifyRight')">Right</button>
                                                <button type="button" class="btn-format"
                                                    onclick="format('insertUnorderedList')">Bullets</button>
                                                <button type="button" class="btn-format"
                                                    onclick="changeLineSpacing()">Line
                                                    Space</button>
                                                <button type="button" class="btn-format"
                                                    onclick="addImage()">Image</button>
                                                <input type="file" id="imageInpudescriptiont" accept="image/*"
                                                    hidden />
                                            </div>

                                            <div class="editor form-control @error('title') is-invalid @enderror"
                                                contenteditable="true"
                                                style="height: 200px; border: 1px solid green; outline: none; padding: 5px; overflow: scroll;"
                                                id="editor"></div>

                                            <!-- Resize Controls -->
                                            <div id="resizeControls" class="d-flex align-items-center gap-2 mt-2">
                                                <div class="row g-3">

                                                    <!-- Width -->
                                                    <div class="col-12 col-md-6">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <label class="fw-semibold">Width:</label>
                                                            <input type="range" id="widthSlider" min="10"
                                                                max="2000" value="300" style="width:150px;">
                                                            <input type="number" id="widthInput" min="10"
                                                                max="2000" value="300" class="form-control w-25">
                                                        </div>
                                                    </div>

                                                    <!-- Height -->
                                                    <div class="col-12 col-md-6">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <label class="fw-semibold">Height:</label>
                                                            <input type="range" id="heightSlider" min="10"
                                                                max="2000" value="300" style="width:150px;">
                                                            <input type="number" id="heightInput" min="10"
                                                                max="2000" value="300" class="form-control w-25">
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>

                                            <div id="livePreview" hidden></div>

                                            <textarea id="editorshowArea" class="editor mt-3" name="description" rows="8" hidden></textarea>
                                        </div>
                                    </section>




                                </div>

                                <div class="row mt-3">

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">01</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadOneTitle" value="null">
                                        <input type="text" class="form-control" name="downloadOne" value="null">
                                    </div>

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">02</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadTwoTitle" value="null">
                                        <input type="text" class="form-control" name="downloadTwo" value="null">
                                    </div>


                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">03</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadThreeTitle" value="null">
                                        <input type="text" class="form-control" name="downloadThree" value="null">
                                    </div>

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">04</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadFourTitle" value="null">
                                        <input type="text" class="form-control" name="downloadFour" value="null">
                                    </div>



                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">05</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadFiveTitle" value="null">
                                        <input type="text" class="form-control" name="downloadFive" value="null">
                                    </div>

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">06</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadSixTitle" value="null">
                                        <input type="text" class="form-control" name="downloadSix" value="null">
                                    </div>


                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">07</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadSevenTitle" value="null">
                                        <input type="text" class="form-control" name="downloadSeven" value="null">
                                    </div>

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">08</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadEightTitle" value="null">
                                        <input type="text" class="form-control" name="downloadEight" value="null">
                                    </div>


                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">09</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadNineTitle" value="null">
                                        <input type="text" class="form-control" name="downloadNine" value="null">
                                    </div>

                                    <div class="col-12 col-lg-6 d-flex gap-2 align-items-center mb-2">
                                        <label class="mb-0">10</label>
                                        <input type="text" class="form-control btn-secondary" placeholder="type title"
                                            name="downloadTenTitle" value="null">
                                        <input type="text" class="form-control" name="downloadTen" value="null">
                                    </div>
                                </div>

                                <style>
                                    .form-control::placeholder {
                                        color: white;
                                        opacity: 1;
                                    }
                                </style>

                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary px-4 mt-3">Submit</button>
                            </div>
                        </form>

                        <!-- Modal for Cropper -->
                        <div class="modal fade" id="cropModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Crop Image</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body text-center">
                                        <div class="crop-container">
                                            <img id="image">
                                            <div class="crop-box"></div>
                                            <div id="resizeHandle"></div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button id="cropBtn" class="btn btn-primary">Crop & Compress</button>
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancel</button>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>


                </div>

            </div>
        @endif
        <div style="overflow-x: auto;">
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
        </div>


        {{$posts->links()}}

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


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ====================== ELEMENTS ======================
        const input = document.getElementById("imageInput");
        const image = document.getElementById("image");
        const preview = document.getElementById("preview");
        const cropBtn = document.getElementById("cropBtn");
        const imgWeight = document.getElementById("imgWeight");
        const imgSize = document.getElementById("imgSize");
        const errorMsg = document.getElementById("errorMsg");
        const modalEl = document.getElementById('cropModal');
        const modal = new bootstrap.Modal(modalEl);
        const handle = document.getElementById('resizeHandle');

        // Drag & Resize variables
        let isDragging = false,
            startX, startY, imgX, imgY;
        let isResizing = false;
        let currentLeft = 0,
            currentTop = 0,
            currentWidth = 0,
            currentHeight = 0;

        // ====================== LOAD IMAGE ======================
        input.addEventListener("change", e => {
            const file = e.target.files[0];
            if (!file) return;

            const url = URL.createObjectURL(file);
            image.src = url;

            image.onload = () => {
                currentWidth = image.naturalWidth > 500 ? 500 : image.naturalWidth;
                currentHeight = image.naturalHeight > 500 ? 500 : image.naturalHeight;
                currentLeft = (500 - currentWidth) / 2;
                currentTop = (500 - currentHeight) / 2;

                image.style.width = currentWidth + "px";
                image.style.height = currentHeight + "px";
                image.style.left = currentLeft + "px";
                image.style.top = currentTop + "px";
            };

            modal.show();
        });

        // ====================== DRAG IMAGE ======================
        image.addEventListener('mousedown', e => {
            if (e.target === handle) return;
            e.preventDefault();
            isDragging = true;
            startX = e.clientX;
            startY = e.clientY;
            imgX = parseFloat(image.style.left);
            imgY = parseFloat(image.style.top);
            image.style.cursor = 'grabbing';
        });

        window.addEventListener('mousemove', e => {
            if (isDragging) {
                const dx = e.clientX - startX;
                const dy = e.clientY - startY;

                currentLeft = imgX + dx;
                currentTop = imgY + dy;

                image.style.left = currentLeft + "px";
                image.style.top = currentTop + "px";
            }

            if (isResizing) {
                const dx = e.clientX - startX;
                const dy = e.clientY - startY;

                currentWidth += dx;
                currentHeight += dy;

                if (currentWidth < 20) currentWidth = 20;
                if (currentHeight < 20) currentHeight = 20;

                image.style.width = currentWidth + "px";
                image.style.height = currentHeight + "px";

                startX = e.clientX;
                startY = e.clientY;
            }
        });

        window.addEventListener('mouseup', () => {
            isDragging = false;
            isResizing = false;
            image.style.cursor = 'grab';
        });

        // ====================== RESIZE HANDLE ======================
        handle.addEventListener('mousedown', e => {
            e.preventDefault();
            e.stopPropagation();
            isResizing = true;
            startX = e.clientX;
            startY = e.clientY;
        });


        // ====================== CROP & COMPRESS ======================
        cropBtn.addEventListener('click', () => {

            const container = image.parentElement;
            const cropBox = container.querySelector('.crop-box');

            const imgRect = image.getBoundingClientRect();
            const cropRect = cropBox.getBoundingClientRect();

            const scaleX = image.naturalWidth / imgRect.width;
            const scaleY = image.naturalHeight / imgRect.height;

            const cropX = (cropRect.left - imgRect.left) * scaleX;
            const cropY = (cropRect.top - imgRect.top) * scaleY;
            const cropWidth = cropRect.width * scaleX;
            const cropHeight = cropRect.height * scaleY;

            const outputWidth = 150;
            const outputHeight = 200;

            const canvas = document.createElement('canvas');
            canvas.width = outputWidth;
            canvas.height = outputHeight;
            const ctx = canvas.getContext('2d');

            ctx.drawImage(image, cropX, cropY, cropWidth, cropHeight, 0, 0, outputWidth, outputHeight);

            // compress function
            function compress(canvas, maxSizeKB, quality = 0.9) {
                return new Promise(resolve => {
                    function step(q) {
                        canvas.toBlob(blob => {
                            if (blob.size / 1024 <= maxSizeKB || q <= 0.1) resolve(blob);
                            else step(q - 0.05);
                        }, 'image/jpeg', q);
                    }
                    step(quality);
                });
            }

            compress(canvas, 250).then(blob => {

                // Preview
                preview.src = URL.createObjectURL(blob);

                const file = new File([blob], "cropped.jpg", {
                    type: "image/jpeg"
                });
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                input.files = dataTransfer.files;

                modal.hide();
            });

        });
    </script>



    <style>
        #preview {
            width: 100%;
            height: 200px;
            object-fit: contain;
        }

        .crop-container {
            position: relative;
            width: 500px;
            height: 500px;
            margin: 0 auto;
            overflow: hidden;
            background: #f0f0f0;
        }

        .crop-box {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 150px;
            height: 200px;
            border: 2px solid red;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        #resizeHandle {
            position: absolute;
            width: 12px;
            height: 12px;
            background: red;
            border-radius: 50%;
            bottom: 0;
            right: 0;
            cursor: nwse-resize;
        }

        #image {
            position: absolute;
            cursor: grab;
            user-select: none;
        }
    </style>


    <script>
        const editor = document.getElementById("editor");
        const livePreview = document.getElementById("livePreview");
        const editorshowArea = document.getElementById("editorshowArea");
        const fontFamily = document.getElementById("fontFamily");
        const fontSize = document.getElementById("fontSize");
        const imageInput = document.getElementById("imageInpudescriptiont");
        const resizeControls = document.getElementById("resizeControls");
        const widthSlider = document.getElementById("widthSlider");
        const heightSlider = document.getElementById("heightSlider");
        const widthInput = document.getElementById("widthInput");
        const heightInput = document.getElementById("heightInput");
        let selectedImage = null;

        // Live HTML preview
        function updatePreview() {
            livePreview.textContent = editor.innerHTML;
            editorshowArea.value = editor.innerHTML;
            makeImagesResizable();
        }

        editor.addEventListener("input", updatePreview);

        // Formatting
        function format(command, value = null) {
            document.execCommand(command, false, value);
            editor.focus();
            updatePreview();
        }

        fontFamily.addEventListener("change", () => format("fontName", fontFamily.value));

        fontSize.addEventListener("change", () => {
            format("fontSize", "7");
            editor.querySelectorAll("font[size='7']").forEach(el => {
                el.removeAttribute("size");
                el.style.fontSize = fontSize.value + "px";
            });
            updatePreview();
        });

        function changeLineSpacing() {
            const sel = window.getSelection();
            if (!sel.rangeCount) return;
            const current = sel.anchorNode && sel.anchorNode.parentElement;
            if (!current) return;
            const currentSpacing = current.style.lineHeight;
            current.style.lineHeight = currentSpacing === "2" ? "1.5" : "2";
            updatePreview();
        }

        // Add Image
        function addImage() {
            imageInput.click();
        }

        imageInput.addEventListener("change", (event) => {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                const imgHTML =
                    `<div style="text-align:center;"><img src="${e.target.result}" class="resizable" style="width:300px; height:auto;" /></div>`;
                document.execCommand("insertHTML", false, imgHTML);
                updatePreview();
            };
            reader.readAsDataURL(file);
            imageInput.value = "";
        });

        // Make images selectable & resizable
        function makeImagesResizable() {
            editor.querySelectorAll("img.resizable").forEach(img => {
                if (img._hasHandler) return;
                img._hasHandler = true;
                img.addEventListener("click", (e) => {
                    e.stopPropagation();
                    selectedImage = img;
                    resizeControls.style.display = "flex";
                    const w = selectedImage.width || parseInt(getComputedStyle(selectedImage).width) || 300;
                    const h = selectedImage.height || parseInt(getComputedStyle(selectedImage).height) ||
                        300;
                    widthSlider.value = w;
                    heightSlider.value = h;
                    widthInput.value = w;
                    heightInput.value = h;
                });
            });
        }

        // Width & Height controls
        function updateImageWidth(w) {
            if (!selectedImage) return;
            selectedImage.style.width = w + "px";
            selectedImage.width = w;
            editorshowArea.value = editor.innerHTML;
            livePreview.textContent = editor.innerHTML;
        }

        function updateImageHeight(h) {
            if (!selectedImage) return;
            selectedImage.style.height = h + "px";
            selectedImage.height = h;
            editorshowArea.value = editor.innerHTML;
            livePreview.textContent = editor.innerHTML;
        }

        widthSlider.addEventListener("input", () => updateImageWidth(parseInt(widthSlider.value)));
        widthInput.addEventListener("input", () => updateImageWidth(parseInt(widthInput.value)));
        heightSlider.addEventListener("input", () => updateImageHeight(parseInt(heightSlider.value)));
        heightInput.addEventListener("input", () => updateImageHeight(parseInt(heightInput.value)));

        // Deselect image on click outside
        document.addEventListener("click", (e) => {
            if (!e.target.closest("img")) {
                selectedImage = null;
                resizeControls.style.display = "none";
            }
        });

        // Initialize existing images
        makeImagesResizable();

        // Optional: prevent form submission for demo
        document.getElementById("saveForm").addEventListener("submit", (e) => {
            e.preventDefault();
            alert("Content to save:\n\n" + editorshowArea.value);
        });
    </script>
@endsection
