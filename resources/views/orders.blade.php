<x-layouts.app title="Orders">
    <!-- Orders Page -->
    <div id="orders" class="page-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Orders</h2>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200 flex items-center" onclick="toggleModal('orderModal')">
                <i class="fas fa-plus mr-2"></i> New Order
            </button>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- Table rows remain same -->
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#ORD-001</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">John Doe</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Jun 15, 2023</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">$245.00</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Completed</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-blue-600 hover:text-blue-800 mr-3">View</a>
                                <a href="#" class="text-red-600 hover:text-red-800">Cancel</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<!-- Order Modal -->
<div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-start justify-center z-50 hidden overflow-y-auto">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl mx-4 my-8">
        <!-- Header -->
        <div class="flex justify-between items-center p-6 border-b border-gray-200 bg-white sticky top-0 z-10">
            <h3 class="text-2xl font-bold text-gray-800">Create New Order</h3>
            <button class="text-gray-400 hover:text-gray-600 transition duration-200" onclick="toggleModal('orderModal')">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Form Content -->
        <div class="p-6 max-h-[calc(100vh-200px)] overflow-y-auto">
            <form id="orderForm" action="{{ route('orders.store') }}" method="POST">
                @csrf
                <div class="mb-8">
                    <label class="block text-lg font-semibold text-gray-700 mb-3">Select Customer</label>
                    <div class="relative">
                        <!-- Search Input -->
                        <div class="relative">
                            <input type="hidden" name="customer_id" value="">
                            <input 
                                type="text" 
                                name="customer_name"
                                id="customerSearch" 
                                placeholder="Search customers..." 
                                class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white"
                            >
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fas fa-search"></i>
                            </div>
                        </div>
                        
                        <!-- Customer Options Container -->
                        <div id="customerOptions" class="hidden absolute z-20 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                            <!-- Options will be dynamically populated here -->
                        </div>
                    </div>
                </div>
                
                <!-- Selected Customer Display -->
                <div id="selectedCustomer" class="hidden p-4 bg-blue-50 rounded-lg border border-blue-200 mb-6">
                    <h3 class="font-semibold text-blue-800 mb-2">Selected Customer:</h3>
                    <p id="selectedCustomerText" class="text-gray-700"></p>
                </div>

                <!-- Products Section -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <label class="block text-lg font-semibold text-gray-700">Products</label>
                        <button type="button" onclick="addProduct()" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-200 flex items-center gap-2">
                            <i class="fas fa-plus"></i>
                            Add Product
                        </button>
                    </div>
                    
                    <div id="productsContainer" class="space-y-4">
                        <!-- Product rows will be added here -->
                    </div>
                </div>

                <!-- Order Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Order Status</label>
                        <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option>Pending</option>
                            <option>Processing</option>
                            <option>Shipped</option>
                            <option>Delivered</option>
                            <option>Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Order Date</label>
                        <input type="date" name="order_date" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Shipping Address</label>
                    <textarea name="shipping_address" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" placeholder="Enter complete shipping address"></textarea>
                </div>

                <!-- Notes -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Order Notes</label>
                    <textarea name="note" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" placeholder="Any additional notes..."></textarea>
                </div>

                <!-- Order Summary -->
                <div class="border-t border-gray-200 pt-6 mt-6">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h3>
                        
                        <div class="space-y-3">
                            <!-- Total Products -->
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Total Products:</span>
                                <span id="totalProducts" class="text-gray-800 font-semibold">0</span>
                            </div>
                            
                            <!-- Subtotal -->
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Subtotal:</span>
                                <span id="subtotalAmount" class="text-gray-800 font-semibold">$0.00</span>
                            </div>
                            
                            <!-- Tax -->
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Tax (10%):</span>
                                <span id="taxAmount" class="text-gray-800 font-semibold">$0.00</span>
                            </div>
                            
                            <!-- Shipping -->
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Shipping:</span>
                                <span id="shippingAmount" class="text-gray-800 font-semibold">$0.00</span>
                            </div>
                            
                            <!-- Divider -->
                            <div class="border-t border-gray-300 my-2"></div>
                            
                            <!-- Total Amount -->
                            <div class="flex justify-between items-center">
                                <span class="text-lg text-gray-800 font-bold">Total Amount:</span>
                                <span id="totalAmount" class="text-xl text-blue-600 font-bold">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="flex justify-end space-x-3 p-6 border-t border-gray-200 bg-gray-50 sticky bottom-0">
            <button type="button" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200 font-medium" onclick="toggleModal('orderModal')">Cancel</button>
            <button type="submit" form="orderForm" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200 font-medium">Create Order</button>
        </div>
    </div>
</div>

<script>
    var customers = [];
    var products = [];

    // DOM Elements
    const customerSearch = document.getElementById('customerSearch');
    const customerOptions = document.getElementById('customerOptions');
    const selectedCustomer = document.getElementById('selectedCustomer');
    const selectedCustomerText = document.getElementById('selectedCustomerText');

    // Product counter
    let productCount = 0;
    let subtotalAmount = 0;
    let taxAmount = 0;
    let shippingAmount = 0;
    let totalAmount = 0;

    // Function to show customer options
    function showCustomerOptions() {
        fetch('{{ route('customers.getCustomer') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
            .then(response => response.json())
            .then(data => {
                console.log(data);
                customers = data;
                customerOptions.classList.remove('hidden');
                populateCustomerOptions(data);
            })
            .catch(error => {
                customerOptions.innerHTML = '<div class="p-4 text-gray-500 text-center">Error fetching customers</div>';
                console.error('Error:', error);
            });
    }

    // Function to hide customer options
    function hideCustomerOptions() {
        setTimeout(() => {
            customerOptions.classList.add('hidden');
        }, 200);
    }

    // Function to populate customer options
    function populateCustomerOptions(customersToShow) {
        customerOptions.innerHTML = '';
        
        if (customersToShow.length === 0) {
            customerOptions.innerHTML = '<div class="p-4 text-gray-500 text-center">No customers found</div>';
            return;
        }
        
        customersToShow.forEach(customer => {
            const optionElement = document.createElement('div');
            optionElement.className = 'p-3 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-b-0';
            optionElement.innerHTML = `
                <input type="hidden" name="customer_id" value="${customer.id}">SS
                <p class="font-medium text-gray-800">${customer.name}</p>
                <p class="text-sm text-gray-500">${customer.email}</p>
            `;
            
            optionElement.addEventListener('click', () => {
                selectCustomer(customer);
            });
            
            customerOptions.appendChild(optionElement);
        });
    }

    // Function to select a customer
    function selectCustomer(customer) {
        customerSearch.value = `${customer.name} (${customer.email})`;
        selectedCustomerText.textContent = `${customer.name} - ${customer.email}`;
        selectedCustomer.classList.remove('hidden');
        customerOptions.classList.add('hidden');
    }

    // Product search functionality
    function setupProductSearch(productSearchInput, productOptions) {
        productSearchInput.addEventListener('focus', function() {
            fetch('{{ route('products.getProduct') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                products = data;
                productOptions.classList.remove('hidden');
                populateProductOptions(data, productOptions);
            });
        });

        productSearchInput.addEventListener('blur', function() {
            setTimeout(() => {
                productOptions.classList.add('hidden');
            }, 200);
        });

        productSearchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const filteredProducts = products.filter(product => 
                product.name.toLowerCase().includes(searchTerm) || 
                product.category.toLowerCase().includes(searchTerm)
            );
            populateProductOptions(filteredProducts, productOptions);
        });
    }

    // Function to populate product options
    function populateProductOptions(productsToShow, productOptions) {
        productOptions.innerHTML = '';
        
        if (productsToShow.length === 0) {
            productOptions.innerHTML = '<div class="p-4 text-gray-500 text-center">No products found</div>';
            return;
        }
        
        productsToShow.forEach(product => {
            const optionElement = document.createElement('div');
            optionElement.className = 'p-3 hover:bg-green-50 cursor-pointer border-b border-gray-100 last:border-b-0';
            optionElement.innerHTML = `
                <p class="font-medium text-gray-800">${product.name}</p>
                <p class="text-sm text-gray-500">${product.category} - $${product.price}</p>
            `;
            
            optionElement.addEventListener('click', function() {
                const productRow = this.closest('.product-row');
                const productSearch = productRow.querySelector('.product-search');
                const priceInput = productRow.querySelector('.price-input');
                const subtotalelem = document.getElementById('subtotalAmount');
                const totalAmountelem = document.getElementById('totalAmount');
                const productIdInput = productRow.querySelector('input[name="product_id"]');

                productIdInput.value = product.id;
                subtotalAmount += parseInt(product.price);
                totalAmount = subtotalAmount + taxAmount + shippingAmount;
                subtotalelem.textContent = subtotalAmount;
                totalAmountelem.textContent = totalAmount;


                productSearch.value = `${product.name}`;
                priceInput.value = `$${product.price}`;
                productOptions.classList.add('hidden');
            });
            
            productOptions.appendChild(optionElement);
        });
    }

    // Add product row
    function addProduct() {
        productCount++;
        const totalProducts = document.getElementById('totalProducts');
        totalProducts.textContent = productCount;

        const container = document.getElementById('productsContainer');
        const productRow = document.createElement('div');
        productRow.className = 'product-row relative p-4 bg-gray-50 rounded-lg border border-gray-200';
        productRow.innerHTML = `
            <div class="flex items-start gap-4">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Product</label>
                    <div class="relative">
                        <input type="hidden" name="product_id" value="">
                        <input 
                            type="text" 
                            name="product_name"
                            class="product-search w-full px-3 py-2 pl-9 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 bg-white" 
                            placeholder="Search products..."
                        >
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <i class="fas fa-search text-sm"></i>
                        </div>
                        <div class="product-options hidden absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-40 overflow-y-auto"></div>
                    </div>
                </div>
                <div class="w-24">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Quantity</label>
                    <input onchange="updateSubtotal(this)" name="quantity" type="number" class="quantity-input w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500" value="1" min="1">
                </div>
                <div class="w-28">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Price</label>
                    <input type="text" name="price" class="price-input w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 bg-gray-100" value="" readonly>
                </div>
                <div class="flex items-end pt-2">
                    <button type="button" onclick="removeProduct(this)" class="text-red-500 hover:text-red-700 p-2 transition duration-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(productRow);

        // Setup search for the new product row
        const productSearch = productRow.querySelector('.product-search');
        const productOptions = productRow.querySelector('.product-options');
        setupProductSearch(productSearch, productOptions);
    }

    function updateSubtotal(input) {
        const subtotalelem = document.getElementById('subtotalAmount');
        const totalAmountelem = document.getElementById('totalAmount');

            
        const quantity = parseInt(input.value);
        const price = parseInt(input.closest('.product-row').querySelector('.price-input').value.replace('$', ''));
        subtotalAmount += price;
        totalAmount = subtotalAmount + taxAmount + shippingAmount;
        // console.log(quantity, price, subtotalAmount, totalAmount);
        subtotalelem.textContent = subtotalAmount;
        totalAmountelem.textContent = totalAmount;
    }

    // Remove product row
    function removeProduct(button) {
        button.closest('.product-row').remove();
    }

    // Modal toggle function
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.toggle('hidden');
        document.body.classList.toggle('overflow-hidden');
    }

    // Event Listeners for customer search
    customerSearch.addEventListener('focus', showCustomerOptions);
    customerSearch.addEventListener('blur', hideCustomerOptions);
    
    customerSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        if (searchTerm === '') {
            populateCustomerOptions(customers);
            return;
        }
        
        const filteredCustomers = customers.filter(customer => 
            customer.name.toLowerCase().includes(searchTerm) || 
            customer.email.toLowerCase().includes(searchTerm)
        );
        
        populateCustomerOptions(filteredCustomers);
    });

    

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        populateCustomerOptions(customers);
        addProduct();
    }); 
</script>
</x-layouts.app>