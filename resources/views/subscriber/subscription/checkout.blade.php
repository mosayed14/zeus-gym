<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Checkout - Zeus Gym</title>
    @include('components.responsive-styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .glass-morphism {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .glass-morphism-dark {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-blue-900 to-gray-900 min-h-screen">
    <div class="min-h-screen">
        <!-- Navigation -->
        @include('subscriber.navigation')

        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-white mb-4">
                    Complete Your Payment
                </h1>
                <p class="text-gray-300 text-lg">
                    Choose your payment method to activate your subscription
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Payment Methods -->
                <div class="glass-morphism-dark rounded-xl p-6">
                    <h3 class="text-2xl font-bold text-white mb-6">
                        Select Payment Method
                    </h3>

                    <div class="space-y-4">
                        @forelse($paymentMethods)
                            <label class="flex items-center p-4 border border-gray-600 rounded-lg cursor-pointer hover:bg-gray-800 transition">
                                <input type="radio" name="payment_method" value="{{ $key }}" class="mr-3">
                                <div class="flex-1">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-{{ $value['icon'] }} text-blue-400 text-2xl mr-3"></i>
                                        <span class="text-white font-semibold text-lg">{{ $value['name'] }}</span>
                                    </div>
                                    <p class="text-gray-300 text-sm">{{ $value['description'] }}</p>
                                    @if($value['requires_proof'])
                                        <div class="mt-2 p-2 bg-yellow-900 bg-opacity-30 border border-yellow-600 rounded text-yellow-400 text-xs">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Payment proof required
                                        </div>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <button onclick="proceedWithPayment()" id="paymentBtn"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-lg transition duration-300 ease-in-out">
                        <span id="paymentBtnText">Proceed with Payment</span>
                        <i id="paymentBtnLoader" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                    </button>
                </div>

                <!-- Order Summary -->
                <div class="glass-morphism-dark rounded-xl p-6">
                    <h3 class="text-2xl font-bold text-white mb-6">
                        Order Summary
                    </h3>

                    <div class="space-y-4">
                        <!-- Plan Details -->
                        <div class="border-b border-gray-600 pb-4">
                            <h4 class="text-lg font-semibold text-white mb-3">
                                {{ $plan->name }}
                            </h4>
                            <div class="space-y-2">
                                <div class="flex justify-between text-gray-300">
                                    <span>Duration:</span>
                                    <span>{{ $plan->duration }} {{ $plan->duration_type }}</span>
                                </div>
                                <div class="flex justify-between text-gray-300">
                                    <span>Sessions:</span>
                                    <span>{{ $plan->session_count === null ? 'Unlimited' : $plan->session_count }}</span>
                                </div>
                                @if($plan->includes_personal_training)
                                    <div class="flex justify-between text-gray-300">
                                        <span>Personal Training:</span>
                                        <span><i class="fas fa-check text-green-500"></i></span>
                                    </div>
                                @endif
                                @if($plan->includes_group_classes)
                                    <div class="flex justify-between text-gray-300">
                                        <span>Group Classes:</span>
                                        <span><i class="fas fa-check text-green-500"></i></span>
                                    </div>
                                @endif
                                @if($plan->includes_spa_access)
                                    <div class="flex justify-between text-gray-300">
                                        <span>SPA Access:</span>
                                        <span><i class="fas fa-check text-green-500"></i></span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Price Details -->
                        <div class="border-b border-gray-600 pb-4">
                            <div class="flex justify-between text-gray-300 mb-2">
                                <span>Plan Price:</span>
                                <span>${{ number_format($plan->price, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-300">
                                <span>Tax:</span>
                                <span>$0.00</span>
                            </div>
                            <div class="flex justify-between text-gray-300">
                                <span>Discount:</span>
                                <span>$0.00</span>
                            </div>
                        </div>

                        <!-- Total -->
                        <div class="pt-4">
                            <div class="flex justify-between text-white text-xl font-bold">
                                <span>Total:</span>
                                <span>${{ number_format($plan->price, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Selected Payment Method -->
                    <div id="selectedPaymentMethod" class="hidden mt-6 p-4 bg-blue-900 bg-opacity-50 border border-blue-600 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-blue-400 mr-2"></i>
                            <span class="text-white">Selected: <span id="selectedMethodName" class="font-bold"></span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bank Details Modal -->
    <div id="bankModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="glass-morphism-dark rounded-xl p-8 max-w-2xl w-full">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-white">
                        Bank Transfer Details
                    </h3>
                    <button onclick="closeBankModal()" class="text-gray-400 hover:text-white">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    @forelse($paymentMethods['bank_transfer']['bank_details'] ?? [])
                        <div class="flex justify-between text-gray-300">
                            <span class="font-semibold">{{ $key }}:</span>
                            <span>{{ $value }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 p-4 bg-yellow-900 bg-opacity-30 border border-yellow-600 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-yellow-400 mt-1 mr-3"></i>
                        <div class="text-yellow-200 text-sm">
                            <p class="font-semibold mb-2">Important Instructions:</p>
                            <ul class="list-disc list-inside space-y-1">
                                <li>Include your Member ID in the transfer description</li>
                                <li>Upload payment proof after making the transfer</li>
                                <li>Allow 1-2 business days for payment processing</li>
                                <li>Keep your transfer receipt for verification</li>
                            </ul>
                        </div>
                    </div>

                <div class="flex space-x-4 mt-6">
                    <button onclick="closeBankModal()" 
                            class="flex-1 bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                        Close
                    </button>
                    <button onclick="confirmBankTransfer()" id="confirmBtn"
                            class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                        <span id="confirmBtnText">I've Made the Transfer</span>
                        <i id="confirmBtnLoader" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-pulse">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-pulse">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <script>
        let paymentMethods = @json($paymentMethods);
        let selectedMethod = null;

        // Payment method selection
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                selectedMethod = this.value;
                updateSelectedPaymentDisplay();
            });
        });

        function updateSelectedPaymentDisplay() {
            const selectedDiv = document.getElementById('selectedPaymentMethod');
            const methodNameSpan = document.getElementById('selectedMethodName');
            
            if (selectedMethod && paymentMethods[selectedMethod]) {
                selectedDiv.classList.remove('hidden');
                methodNameSpan.textContent = paymentMethods[selectedMethod].name;
            } else {
                selectedDiv.classList.add('hidden');
            }
        }

        function proceedWithPayment() {
            if (!selectedMethod) {
                showError('Please select a payment method');
                return;
            }

            if (selectedMethod === 'bank_transfer') {
                showBankModal();
            } else {
                processPayment();
            }
        }

        function showBankModal() {
            document.getElementById('bankModal').classList.remove('hidden');
        }

        function closeBankModal() {
            document.getElementById('bankModal').classList.add('hidden');
        }

        function confirmBankTransfer() {
            const confirmBtn = document.getElementById('confirmBtn');
            const confirmBtnText = document.getElementById('confirmBtnText');
            const confirmBtnLoader = document.getElementById('confirmBtnLoader');

            confirmBtn.disabled = true;
            confirmBtnText.textContent = 'Processing...';
            confirmBtnLoader.classList.remove('hidden');

            // Process bank transfer
            const formData = new FormData();
            formData.append('plan_id', '{{ $plan->id }}');
            formData.append('payment_method', 'bank_transfer');
            formData.append('_token', '{{ csrf_token() }}');

            fetch('{{ route('subscriber.payment.process') }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect_url;
                } else {
                    showError(data.message || 'Payment processing failed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Network error. Please try again.');
            })
            .finally(() => {
                confirmBtn.disabled = false;
                confirmBtnText.textContent = "I've Made the Transfer";
                confirmBtnLoader.classList.add('hidden');
            });
        }

        function processPayment() {
            const paymentBtn = document.getElementById('paymentBtn');
            const paymentBtnText = document.getElementById('paymentBtnText');
            const paymentBtnLoader = document.getElementById('paymentBtnLoader');

            paymentBtn.disabled = true;
            paymentBtnText.textContent = 'Processing...';
            paymentBtnLoader.classList.remove('hidden');

            const formData = new FormData();
            formData.append('plan_id', '{{ $plan->id }}');
            formData.append('payment_method', selectedMethod);
            formData.append('_token', '{{ csrf_token() }}');

            // Add credit card fields if selected
            if (selectedMethod === 'credit_card') {
                const cardNumber = document.getElementById('card_number')?.value;
                const cardExpiry = document.getElementById('card_expiry')?.value;
                const cardCvv = document.getElementById('card_cvv')?.value;
                const cardholderName = document.getElementById('cardholder_name')?.value;

                if (cardNumber) formData.append('card_number', cardNumber);
                if (cardExpiry) formData.append('card_expiry', cardExpiry);
                if (cardCvv) formData.append('card_cvv', cardCvv);
                if (cardholderName) formData.append('cardholder_name', cardholderName);
            }

            fetch('{{ route('subscriber.payment.process') }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.requires_upload) {
                        window.location.href = data.redirect_url;
                    } else {
                        window.location.href = data.redirect_url;
                    }
                } else {
                    showError(data.message || 'Payment processing failed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Network error. Please try again.');
            })
            .finally(() => {
                paymentBtn.disabled = false;
                paymentBtnText.textContent = 'Proceed with Payment';
                paymentBtnLoader.classList.add('hidden');
            });
        }

        function showError(message) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
            errorDiv.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    ${message}
                </div>
            `;
            document.body.appendChild(errorDiv);

            setTimeout(() => {
                errorDiv.remove();
            }, 5000);
        }

        // Auto-hide flash messages
        setTimeout(() => {
            const flashMessages = document.querySelectorAll('.fixed.top-4.right-4');
            flashMessages.forEach(msg => msg.remove());
        }, 5000);

        // Close modals on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeBankModal();
            }
        });
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>
