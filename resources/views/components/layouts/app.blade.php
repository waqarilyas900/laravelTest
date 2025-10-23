@props(['title' => 'Dashboard'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#1e40af',
                        dark: '#1f2937',
                        light: '#f9fafb'
                    }
                }
            }
        }
    </script>
    <style>
        .active-page {
            background-color: #3b82f6;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-100">

    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-md">
            <div class="p-4 border-b">
                <h1 class="text-xl font-bold text-primary">Admin Panel</h1>
            </div>
            <nav class="mt-6">
                <div>
                    <a href="/dashboard" id="Dashboard" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-primary" onclick="showPage('dashboard')">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </a>
                    <a href="/products" id="Products" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-primary" onclick="showPage('products')">
                        <i class="fas fa-box mr-3"></i>
                        Products
                    </a>
                    <a href="/customers" id="Customers" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-primary" onclick="showPage('customers')">
                        <i class="fas fa-users mr-3"></i>
                        Customers
                    </a>
                    <a href="/orders" id="Orders" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-primary" onclick="showPage('orders')">
                        <i class="fas fa-shopping-cart mr-3"></i>
                        Orders
                    </a>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <!-- Header -->
            <header class="bg-white shadow-sm">
                <div class="flex justify-between items-center p-4">
                    <h2 id="page-title" class="text-xl font-semibold">{{ $title }}</h2>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        <div class="flex items-center">
                            <img src="https://ui-avatars.com/api/?name=Admin+User&background=3b82f6&color=fff" alt="Admin" class="w-8 h-8 rounded-full">
                            <span class="ml-2 font-medium">Admin</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.toggle('hidden');
        }

        let page = '{{ $title }}';
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active-page');
            });
            document.getElementById(page).classList.add('active-page');
        });
    </script>
</body>
</html>