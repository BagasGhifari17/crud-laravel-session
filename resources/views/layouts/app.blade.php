<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem CRUD')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables (Bootstrap5) -->
    <link href="https://cdn.datatables.net/v/bs5/dt-1.13.6/datatables.min.css" rel="stylesheet"/>
    <!-- Animate.css -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"/>
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.18/dist/sweetalert2.min.css" rel="stylesheet"/>

    <style>
        :root{
            --accent1: #7b5cff;
            --accent2: #ff6b6b;
            --accent3: #ffd166;
            --glass: rgba(255,255,255,0.08);
        }
        body {
            background: linear-gradient(135deg, rgba(123,92,255,0.12), rgba(255,107,107,0.08));
            min-height: 100vh;
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            color: #222;
        }

        /* Navbar */
        .navbar-brand {
            font-weight: 700;
            letter-spacing: .2px;
        }

        /* Card style */
        .card-pleasant {
            border: none;
            border-radius: 14px;
            background: linear-gradient(180deg, rgba(255,255,255,0.85), rgba(255,255,255,0.75));
            box-shadow: 0 10px 30px rgba(20,20,60,0.08);
        }

        /* Buttons */
        .btn-accent {
            background: linear-gradient(90deg, var(--accent1), var(--accent2));
            border: none;
            color: white;
            box-shadow: 0 6px 18px rgba(123,92,255,0.18);
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .btn-accent:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(123,92,255,0.22); }

        /* Table row hover */
        table.dataTable tbody tr:hover {
            background: linear-gradient(90deg, rgba(123,92,255,0.04), rgba(255,107,107,0.02));
        }

        /* Small avatar */
        .avatar-sm {
            width:48px;
            height:48px;
            object-fit:cover;
            border-radius:10px;
            border: 2px solid rgba(255,255,255,0.7);
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        }

        footer.site-footer {
            padding: 20px 0;
            color: #6b6b80;
            font-size: 13px;
        }

        /* subtle floating animation for hero */
        .float-slow {
            animation: floaty 6s ease-in-out infinite;
        }
        @keyframes floaty {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0px); }
        }

        /* responsive tweaks */
        @media (max-width:768px){
            .avatar-sm { width:40px; height:40px; }
        }
    </style>

    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(90deg,var(--accent1),var(--accent2));">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">✨ Sistem CRUD</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-2">
                        <a class="nav-link text-white" href="{{ route('dashboard') }}">Beranda</a>
                    </li>
                    <li class="nav-item me-2">
                        <a class="nav-link text-white" href="{{ route('crud.index') }}">Data Keahlian</a>
                    </li>
                    @if(session('user'))
                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                                {{ session('user') }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('crud.index') }}">Kelola Data</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="{{ route('logout') }}">Logout</a></li>
                            </ul>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="site-footer text-center">
        <div class="container">
            <small>© {{ date('Y') }} Sistem CRUD — Dikerjakan dengan ❤️</small>
        </div>
    </footer>

    <!-- JS libs: jQuery, Bootstrap, DataTables, SweetAlert2 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/v/bs5/dt-1.13.6/datatables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.18/dist/sweetalert2.all.min.js"></script>

    <script>
        // show flash messages as Toast using SweetAlert2
        $(function(){
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: {!! json_encode(session('success')) !!},
                    timer: 2000,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false
                });
            @endif
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: {!! json_encode(session('error')) !!},
                    timer: 3000,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false
                });
            @endif
        });

        // Global: hijack links with class .btn-delete to show confirmation
        $(document).on('click', '.btn-delete', function(e){
            e.preventDefault();
            const href = $(this).attr('href');
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data akan dihapus permanen dari sesi.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((res)=>{
                if(res.isConfirmed){
                    // routes use GET for delete in your file; redirect to it
                    window.location = href;
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
