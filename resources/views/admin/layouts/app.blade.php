<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Lab SMKN 6')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        #desktopSidebarReopenBar {
            display: none;
        }
        @media (min-width: 992px) {
            #desktopSidebar {
                width: 260px;
                transition: width 0.25s ease, opacity 0.2s ease;
                overflow: hidden;
            }
            body.sidebar-closed #desktopSidebar {
                width: 0 !important;
                opacity: 0;
                pointer-events: none;
            }
            body.sidebar-closed #desktopSidebarReopenBar {
                display: flex;
            }
        }
    </style>
</head>
<body class="bg-light text-dark overflow-x-hidden">
    <script>
        if (localStorage.getItem('admin_sidebar_closed') === 'true') {
            document.body.classList.add('sidebar-closed');
        }
    </script>

    <div class="d-flex min-vh-100">
        <aside id="desktopSidebar" class="d-none d-lg-block flex-shrink-0 sticky-top vh-100">
            @include('admin.partials.sidebar')
        </aside>

        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebarOffcanvas" aria-labelledby="mobileSidebarOffcanvasLabel" style="width: 260px;">
            <div class="offcanvas-body p-0 h-100">
                @include('admin.partials.sidebar')
            </div>
        </div>

        <div class="d-flex flex-column flex-grow-1 min-w-0" style="flex: 1 1 0%; min-width: 0;">
            <header class="d-lg-none bg-white border-bottom sticky-top">
                <div class="px-3 py-2 d-flex align-items-center justify-content-between">
                    <button class="btn btn-light border btn-sm d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebarOffcanvas" aria-controls="mobileSidebarOffcanvas">
                        <i class="bi bi-list fs-5"></i>
                        <span class="fw-semibold small">Menu</span>
                    </button>
                    <span class="fw-bold text-primary small">Lab SMKN 6</span>
                </div>
            </header>

            <main class="flex-grow-1 min-w-0 p-3 p-md-4">
                <div id="desktopSidebarReopenBar" class="align-items-center mb-3">
                    <button type="button" id="desktopSidebarOpenBtn" class="btn bg-white border shadow-sm btn-sm rounded-pill px-3 py-1 d-inline-flex align-items-center gap-2 fw-medium text-dark">
                        <i class="bi bi-layout-sidebar text-primary"></i>
                        <span>Buka Menu</span>
                    </button>
                </div>

                @yield('content')
            </main>

            <footer class="bg-white border-top px-3 px-md-4 py-3 small text-muted d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-center text-sm-start">
                <div>2026 &copy; Inventaris Lab SMKN 6</div>
                <div>Smart Lab Inventory System</div>
            </footer>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const closeButtons = document.querySelectorAll('.js-desktop-sidebar-close');
            const openButton = document.getElementById('desktopSidebarOpenBtn');

            closeButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.body.classList.add('sidebar-closed');
                    localStorage.setItem('admin_sidebar_closed', 'true');
                });
            });

            if (openButton) {
                openButton.addEventListener('click', function () {
                    document.body.classList.remove('sidebar-closed');
                    localStorage.setItem('admin_sidebar_closed', 'false');
                });
            }
        });
    </script>
</body>
</html>