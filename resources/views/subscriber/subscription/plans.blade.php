<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Plans - Zeus Gym</title>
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
        .plan-card {
            transition: all 0.3s ease;
        }
        .plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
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
                    Choose Your Membership Plan
                </h1>
                <p class="text-gray-300 text-lg">
                    Select the perfect plan for your fitness journey
                </p>
            </div>

            <!-- Plans Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @forelse($plans)
                    @foreach($plans as $plan)
                        <div class="plan-card glass-morphism-dark rounded-xl p-6 relative">
                            <!-- Popular Badge -->
                            @if($plan->is_popular)
                                <div class="absolute -top-3 -right-3 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                                    POPULAR
                                </div>
                            @endif

                            <!-- Plan Name -->
                            <h3 class="text-2xl font-bold text-white mb-2">
                                {{ $plan->name }}
                            </h3>

                            <!-- Price -->
                            <div class="text-center mb-6">
                                <span class="text-4xl font-bold text-blue-400">
                                    ${{ number_format($plan->price, 2) }}
                                </span>
                                <span class="text-gray-400 text-lg">
                                    /{{ $plan->duration_type === 'months' ? 'month' : ($plan->duration_type === 'years' ? 'year' : 'day') }}
                                </span>
                            </div>

                            <!-- Features -->
                            <div class="space-y-3 mb-8">
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                    <span>{{ $plan->session_count === null ? 'Unlimited' : $plan->session_count . ' sessions' }}</span>
                                </div>
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                    <span>{{ $plan->duration }} {{ $plan->duration_type }}</span>
                                </div>
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                    <span>{{ $plan->description }}</span>
                                </div>
                                @if($plan->includes_personal_training)
                                    <div class="flex items-center text-gray-300">
                                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                        <span>Personal Training</span>
                                    </div>
                                @endif
                                @if($plan->includes_group_classes)
                                    <div class="flex items-center text-gray-300">
                                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                        <span>Group Classes</span>
                                    </div>
                                @endif
                                @if($plan->includes_spa_access)
                                    <div class="flex items-center text-gray-300">
                                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                        <span>SPA Access</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Select Button -->
                            <button onclick="selectPlan({{ $plan->id }}, '{{ $plan->name }}', {{ $plan->price }})"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300 ease-in-out">
                                <i class="fas fa-arrow-right mr-2"></i>
                                Select Plan
                            </button>
                        </div>
                    @endforeach
                @empty
                    <div class="col-span-full text-center">
                        <div class="glass-morphism-dark rounded-xl p-8">
                            <i class="fas fa-exclamation-triangle text-yellow-500 text-5xl mb-4"></i>
                            <h3 class="text-2xl font-bold text-white mb-2">
                                No Plans Available
                            </h3>
                            <p class="text-gray-300">
                                We're currently working on our subscription plans. Please check back later.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Current Subscription -->
            @if($subscriber->activeSubscription)
                <div class="glass-morphism-dark rounded-xl p-6 mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-white mb-2">
                                Current Subscription
                            </h3>
                            <p class="text-gray-300">
                                You have an active {{ $subscriber->activeSubscription->subscriptionPlan->name }} plan
                                @if($subscriber->activeSubscription->remaining_sessions !== null)
                                    with {{ $subscriber->activeSubscription->remaining_sessions }} sessions remaining
                                @endif
                            </p>
                        </div>
                        <div class="text-right">
                            <a href="{{ route('subscriber.subscription.index') }}" 
                               class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-300">
                                Manage Subscription
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Plan Selection Modal -->
    <div id="planModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="glass-morphism-dark rounded-xl p-8 max-w-md w-full">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-white">
                        Confirm Plan Selection
                    </h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-white">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="mb-6">
                    <p class="text-gray-300 mb-2">
                        You've selected the <span id="selectedPlanName" class="font-bold text-blue-400"></span> plan.
                    </p>
                    <p class="text-3xl font-bold text-white text-center">
                        $<span id="selectedPlanPrice"></span>
                    </p>
                </div>

                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-white mb-3">
                        Choose Payment Method
                    </h4>
                    
                    <div class="space-y-3">
                        <label class="flex items-center p-3 border border-gray-600 rounded-lg cursor-pointer hover:bg-gray-800 transition">
                            <input type="radio" name="payment_method" value="credit_card" class="mr-3">
                            <div class="flex-1">
                                <div class="flex items-center">
                                    <i class="fas fa-credit-card text-blue-400 mr-2"></i>
                                    <span class="text-white font-medium">Credit Card</span>
                                </div>
                                <p class="text-gray-400 text-sm mt-1">Pay instantly and securely</p>
                            </div>
                        </label>

                        <label class="flex items-center p-3 border border-gray-600 rounded-lg cursor-pointer hover:bg-gray-800 transition">
                            <input type="radio" name="payment_method" value="bank_transfer" class="mr-3">
                            <div class="flex-1">
                                <div class="flex items-center">
                                    <i class="fas fa-university text-blue-400 mr-2"></i>
                                    <span class="text-white font-medium">Bank Transfer</span>
                                </div>
                                <p class="text-gray-400 text-sm mt-1">Transfer to our bank account</p>
                            </div>
                        </label>

                        <label class="flex items-center p-3 border border-gray-600 rounded-lg cursor-pointer hover:bg-gray-800 transition">
                            <input type="radio" name="payment_method" value="cash" class="mr-3">
                            <div class="flex-1">
                                <div class="flex items-center">
                                    <i class="fas fa-money-bill-wave text-blue-400 mr-2"></i>
                                    <span class="text-white font-medium">Cash</span>
                                </div>
                                <p class="text-gray-400 text-sm mt-1">Pay at the gym counter</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="flex space-x-4">
                    <button onclick="closeModal()" 
                            class="flex-1 bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                        Cancel
                    </button>
                    <button onclick="proceedToPayment()" id="proceedBtn"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                        <span id="proceedBtnText">Proceed to Payment</span>
                        <i id="proceedBtnLoader" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedPlan = null;

        function selectPlan(planId, planName, price) {
            selectedPlan = {
                id: planId,
                name: planName,
                price: price
            };

            document.getElementById('selectedPlanName').textContent = planName;
            document.getElementById('selectedPlanPrice').textContent = price.toFixed(2);
            document.getElementById('planModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('planModal').classList.add('hidden');
            selectedPlan = null;
        }

        function proceedToPayment() {
            if (!selectedPlan) return;

            const proceedBtn = document.getElementById('proceedBtn');
            const proceedBtnText = document.getElementById('proceedBtnText');
            const proceedBtnLoader = document.getElementById('proceedBtnLoader');

            // Show loading state
            proceedBtn.disabled = true;
            proceedBtnText.textContent = 'Processing...';
            proceedBtnLoader.classList.remove('hidden');

            // Get selected payment method
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value;

            if (!paymentMethod) {
                showError('Please select a payment method');
                proceedBtn.disabled = false;
                proceedBtnText.textContent = 'Proceed to Payment';
                proceedBtnLoader.classList.add('hidden');
                return;
            }

            // Submit to backend
            const formData = new FormData();
            formData.append('plan_id', selectedPlan.id);
            formData.append('payment_method', paymentMethod);
            formData.append('_token', '{{ csrf_token() }}');

            fetch('{{ route('subscriber.subscription.purchase') }}', {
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
                    // Redirect to payment page
                    window.location.href = data.redirect_url;
                } else {
                    showError(data.message || 'Failed to process subscription');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Network error. Please try again.');
            })
            .finally(() => {
                proceedBtn.disabled = false;
                proceedBtnText.textContent = 'Proceed to Payment';
                proceedBtnLoader.classList.add('hidden');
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

        // Close modal when clicking outside
        document.getElementById('planModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>
