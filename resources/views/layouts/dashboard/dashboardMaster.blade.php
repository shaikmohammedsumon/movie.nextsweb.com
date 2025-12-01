<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Movie.NextsWeb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/dashboard') }}/style.css">
    <link rel="icon" type="image/png" href="{{ asset('asset/dashboard/image/nextsweb.png') }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <section class="head-section">
        <div class="head-body d-flex">
            <!-- SIDEBAR -->
            <nav id="sidebar" class="head-body-left">
                <div class="head-body-left-profile text-center p-3 border-bottom">
                    <img src="{{ Auth::user()->image == 'default.jpg' ? asset('asset/dashboard/image/default.jpg') : asset('asset/dashboard/image/profile/' . Auth::user()->image) }} "
                        alt="User Image" class="rounded-circle mb-2">
                    <h5 class="fw-semibold text-white mb-0">{{ Auth::user()->name }}</h5>
                </div>

                <div class="menu-list flex-grow-1 mt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}"
                                class="nav-link text-white px-3 py-2  {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="bi bi-house"></i> Dashboard
                            </a>
                        </li>


                         <li class="nav-item dropdown">
                            <a class="nav-link text-white px-3 py-2 d-flex justify-content-between align-items-center"
                                data-bs-toggle="collapse" href="#post" role="button" 
                                aria-expanded="{{ request()->routeIs('category.index') ||  request()->routeIs('post.create')  ? 'true' : 'false' }}">
                                <span><i class="bi bi-plus-square"></i> Post</span>
                                <i class="bi bi-chevron-down small"></i>
                            </a>
                            <div class="collapse ms-3  {{ request()->routeIs('post') ||  request()->routeIs('post.create')   ? 'show' : '' }}" id="post">
                                <ul class="nav flex-column">
                                    <li class="nav-item"><a href="{{ route('post.create') }}" class="nav-link text-white py-1 {{  request()->routeIs('post.create') ? 'active' : '' }}"><i class="bi bi-plus-square"></i> Create Post</a>
                                    </li>
                                    <li class="nav-item"><a href="{{ route('post') }}"
                                            class="nav-link text-white py-1 {{ request()->routeIs('post')  ? 'active' : '' }}"><i class="bi bi-list-ol"></i> Post List</a></li>
                                    
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link text-white px-3 py-2 d-flex justify-content-between align-items-center"
                                data-bs-toggle="collapse" href="#category" role="button" 
                                aria-expanded="{{ request()->routeIs('category.index') || request()->routeIs('category.create') || request()->routeIs('category.edit') ? 'true' : 'false' }}">
                                <span><i class="bi bi-grid-1x2"></i> Category</span>
                                <i class="bi bi-chevron-down small"></i>
                            </a>
                            <div class="collapse ms-3  {{ request()->routeIs('category.index')  || request()->routeIs('category.create') || request()->routeIs('category.edit') ? 'show' : '' }}" id="category">
                                <ul class="nav flex-column">
                                    <li class="nav-item"><a href="{{ route('category.create') }}" class="nav-link text-white py-1 {{ request()->routeIs('category.create') || request()->routeIs('category.edit') ? 'active' : '' }}"><i class="bi bi-plus-square"></i> Create Category</a>
                                    </li>
                                    <li class="nav-item"><a href="{{ route('category.index') }}"
                                            class="nav-link text-white py-1 {{ request()->routeIs('category.index')  ? 'active' : '' }}"><i class="bi bi-list-ol"></i> Category List</a></li>
                                    
                                </ul>
                            </div>
                        </li>


                        <li class="nav-item dropdown">
                            <a class="nav-link text-white px-3 py-2 d-flex justify-content-between align-items-center"
                                data-bs-toggle="collapse" href="#collapseSettings" role="button"
                                aria-expanded="{{ request()->routeIs('profile.index') ? 'true' : 'false' }}">
                                <span><i class="bi bi-gear me-2"></i>Setting</span>
                                <i class="bi bi-chevron-down small"></i>
                            </a>
                            <div class="collapse ms-3 {{ request()->routeIs('profile.index') ? 'show' : '' }}"
                                id="collapseSettings">
                                <ul class="nav flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('profile.index') }}"
                                            class="nav-link text-white py-1  {{ request()->routeIs('profile.index') ? 'active' : '' }}">
                                            <i class="bi bi-person"></i> Profile Setting
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>


                        <li class="nav-item dropdown">
                            <a class="nav-link text-white px-3 py-2 d-flex justify-content-between align-items-center"
                                data-bs-toggle="collapse" href="#HRAdministrator" role="button"
                                aria-expanded="{{ request()->routeIs('hr.administrato') ? 'true' : 'false' }}">
                                <span> <i class="bi bi-person-gear  me-2"></i></i>HR Administrator</span>
                                <i class="bi bi-chevron-down small"></i>
                            </a>
                            <div class="collapse ms-3 {{ request()->routeIs('hr.administrato') ? 'show' : '' }}"
                                id="HRAdministrator">
                                <ul class="nav flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('hr.administrato') }}"
                                            class="nav-link text-white py-1  {{ request()->routeIs('hr.administrato') ? 'active' : '' }}">
                                            <i class="bi bi-person"></i> All Users
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>


                        <li class="nav-item dropdown">
                            <a class="nav-link text-white px-3 py-2 d-flex justify-content-between align-items-center"
                                data-bs-toggle="collapse" href="#collapseReports" role="button" aria-expanded="false">
                                <span><i class="bi bi-bar-chart"></i> Reports</span>
                                <i class="bi bi-chevron-down small"></i>
                            </a>
                            <div class="collapse ms-3" id="collapseReports">
                                <ul class="nav flex-column">
                                    <li class="nav-item"><a href="#" class="nav-link text-white-50 py-1">Daily</a>
                                    </li>
                                    <li class="nav-item"><a href="#"
                                            class="nav-link text-white-50 py-1">Monthly</a></li>
                                    <li class="nav-item"><a href="#"
                                            class="nav-link text-white-50 py-1">Yearly</a></li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item mt-2">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="nav-link text-white px-3 py-2"
                                    style="border: none; background: none;">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- MAIN CONTENT -->
            <main class="head-body-right">
                <div class="head-body-right-body">
                    <button class="toggle-btn" id="toggleSidebar" aria-label="Toggle sidebar">
                        <i class="bi bi-list" id="sidebarIcon"></i>
                    </button>
                    <h4 class="mb-0" id="dashboardTitle">Dashboard Overview</h4>
                </div>

                <div class="m-3">
                    @yield('content')
                </div>

            </main>
        </div>
    </section>

    <div class="container py-4 ">
        @yield('success')
        @yield('error')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        const sidebar = document.getElementById("sidebar");
        const toggleBtn = document.getElementById("toggleSidebar");

        // On page load, close sidebar by default on mobile
        if (window.innerWidth <= 992) {
            sidebar.classList.add("closed");
        }

        // Toggle sidebar on button click
        toggleBtn.addEventListener("click", function() {
            if (window.innerWidth <= 992) {
                // For mobile: use "active" class to slide in/out
                sidebar.classList.toggle("active");
            } else {
                // Desktop: just toggle closed
                sidebar.classList.toggle("closed");
            }
        });

        // Optional: close mobile sidebar when clicking outside
        document.addEventListener("click", function(e) {
            if (window.innerWidth <= 992) {
                if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                    sidebar.classList.remove("active");
                }
            }
        });

        // Adjust on window resize
        window.addEventListener("resize", function() {
            if (window.innerWidth <= 992) {
                sidebar.classList.add("closed");
            } else {
                sidebar.classList.remove("closed");
                sidebar.classList.remove("active");
            }
        });
    </script>
</body>

</html>
