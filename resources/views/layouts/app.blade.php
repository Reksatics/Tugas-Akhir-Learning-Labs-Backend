'<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Pendakian</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Heroicons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <style>
        /* Animasi sidebar */
        .sidebar-open { width: 240px; }
        .sidebar-closed { width: 70px; }

        /* Animasi tabel row */
        .fade-in {
            animation: fadeInUp 0.4s ease-out;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- ====================== SIDEBAR ====================== -->
    <div id="sidebar" class="sidebar-open bg-gray-900 text-white h-screen transition-all duration-300 flex flex-col">


    <div class="flex items-center gap-3 p-4">

    <div class="w-10 h-10 flex items-center justify-center">
        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" class="w-10 h-10">
            <path d="M2 62 L32 6 L62 62 Z" fill="#1F2937"/>
            <path d="M20 24 L32 6 L44 24 Z" fill="white"/>
            <path d="M20 24 L24 18 L28 24 L32 18 L36 24 L40 18 L44 24 Z" fill="#1F2937"/>
            <path d="M2 62 L32 6 L62 62 Z" fill="none" stroke="white" stroke-width="3"/>
        </svg>
    </div>


    
    <span id="sidebarTitle" class="text-lg font-semibold transition-all duration-300">Pendakian</span>
</div>


        <nav class="mt-4 flex-1">
            <a href="{{ route('items.index') }}"
               class="flex items-center gap-3 p-4 hover:bg-gray-700 transition">
                <i data-feather="box"></i>
                <span class="menu-text">Barang</span>
            </a>

            <a href="{{ route('items.create') }}"
               class="flex items-center gap-3 p-4 hover:bg-gray-700 transition">
                <i data-feather="plus-circle"></i>
                <span class="menu-text">Tambah Barang</span>
            </a>
        </nav>

        <!-- Tombol collapse -->
        <button id="toggleSidebar"
                class="p-4 bg-gray-800 hover:bg-gray-700 flex items-center justify-center">
            <i data-feather="chevron-left"></i>
        </button>
    </div>

    <!-- ====================== CONTENT ====================== -->
    <div class="flex-1 p-8 transition-all duration-300">
        @yield('content')
    </div>
</div>

<script>
    feather.replace(); // aktifkan icon

    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const menuText = document.querySelectorAll('.menu-text');
    const title = document.getElementById('sidebarTitle');

    let collapsed = false;

    toggleBtn.addEventListener('click', () => {
        collapsed = !collapsed;

        if (collapsed) {
            sidebar.classList.remove('sidebar-open');
            sidebar.classList.add('sidebar-closed');
            menuText.forEach(m => m.classList.add("hidden"));
            title.classList.add("hidden");

            toggleBtn.innerHTML = `<i data-feather="chevron-right"></i>`;
        } else {
            sidebar.classList.remove('sidebar-closed');
            sidebar.classList.add('sidebar-open');
            menuText.forEach(m => m.classList.remove("hidden"));
            title.classList.remove("hidden");

            toggleBtn.innerHTML = `<i data-feather="chevron-left"></i>`;
        }

        feather.replace();
    });
</script>

</body>
</html>
