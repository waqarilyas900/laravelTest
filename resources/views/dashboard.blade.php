<x-layouts.app title="Dashboard">
    <div class="page-content">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Stats Cards -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-shopping-cart text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Orders</p>
                        <p class="text-2xl font-semibold text-gray-900">1,248</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Customers</p>
                        <p class="text-2xl font-semibold text-gray-900">542</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="fas fa-box text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Products</p>
                        <p class="text-2xl font-semibold text-gray-900">89</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100 text-red-600">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Revenue</p>
                        <p class="text-2xl font-semibold text-gray-900">$24,580</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Orders -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b">
                    <h3 class="text-lg font-medium">Recent Orders</h3>
                </div>
                <div class="p-4">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">#ORD-001</td>
                                    <td class="px-4 py-3 whitespace-nowrap">John Doe</td>
                                    <td class="px-4 py-3 whitespace-nowrap"><span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Completed</span></td>
                                    <td class="px-4 py-3 whitespace-nowrap">$245.00</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">#ORD-002</td>
                                    <td class="px-4 py-3 whitespace-nowrap">Jane Smith</td>
                                    <td class="px-4 py-3 whitespace-nowrap"><span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded-full">Pending</span></td>
                                    <td class="px-4 py-3 whitespace-nowrap">$128.50</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">#ORD-003</td>
                                    <td class="px-4 py-3 whitespace-nowrap">Robert Johnson</td>
                                    <td class="px-4 py-3 whitespace-nowrap"><span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">Processing</span></td>
                                    <td class="px-4 py-3 whitespace-nowrap">$89.99</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Revenue Chart -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b">
                    <h3 class="text-lg font-medium">Revenue Overview</h3>
                </div>
                <div class="p-4">
                    <div class="h-64 flex items-center justify-center">
                        <p class="text-gray-500">Revenue chart visualization would appear here</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>