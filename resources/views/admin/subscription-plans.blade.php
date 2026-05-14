<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>خطط الاشتراكات - Zeus Gym</title>
    @include('components.responsive-styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');
        
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #0f0f23 100%);
            min-height: 100vh;
        }
        
        .glass-morphism-dark {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6, #1e40af, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.3s ease;
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transition: all 0.3s ease;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-2px);
        }
        
        .plan-card {
            transition: all 0.3s ease;
        }
        
        .plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.2);
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 50;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
        }
        
        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: linear-gradient(135deg, #1a1a3e 0%, #0f0f23 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .form-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.75rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .checkbox-wrapper input[type="checkbox"] {
            width: 1.25rem;
            height: 1.25rem;
            accent-color: #3b82f6;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="glass-morphism-dark p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2 space-x-reverse">
                <i class="fas fa-dumbbell text-blue-500 text-2xl"></i>
                <h1 class="text-2xl font-bold gradient-text">Zeus Gym</h1>
            </div>
            <div class="flex space-x-6 space-x-reverse">
                <a href="{{ url('/admin/control-panel') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                    <i class="fas fa-arrow-left ml-2"></i>العودة للوحة التحكم
                </a>
                <a href="{{ url('/account') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                    <i class="fas fa-user ml-2"></i>الحساب
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto p-6">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold gradient-text mb-2">خطط الاشتراكات</h2>
                <p class="text-gray-400">إدارة وتعديل خطط الاشتراكات المتاحة</p>
            </div>
            <button onclick="openAddPlanModal()" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                <i class="fas fa-plus ml-2"></i>إضافة خطة جديدة
            </button>
        </div>

        <!-- Plans Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="plansGrid">
            @forelse($plans as $plan)
            <div class="plan-card glass-morphism-dark rounded-xl p-6" data-plan-id="{{ $plan->id }}">
                <!-- Plan Header -->
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-white mb-2">{{ $plan->name }}</h3>
                        <div class="text-3xl font-bold text-blue-400">
                            {{ $plan->price }} 
                            <span class="text-sm text-gray-400">{{ $plan->duration_type == 'months' ? 'شهرياً' : ($plan->duration_type == 'years' ? 'سنوياً' : 'لجلسة') }}</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="editPlan({{ $plan->id }})" class="text-yellow-400 hover:text-yellow-300 transition-colors">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deletePlan({{ $plan->id }})" class="text-red-400 hover:text-red-300 transition-colors">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>

                <!-- Plan Description -->
                <p class="text-gray-300 mb-4">{{ $plan->description }}</p>

                <!-- Plan Features -->
                <div class="space-y-2 mb-4">
                    @if($plan->session_count)
                    <div class="flex items-center text-gray-300">
                        <i class="fas fa-calendar-check text-blue-400 ml-2"></i>
                        <span>{{ $plan->session_count == null ? 'غير محدود' : $plan->session_count . ' جلسة' }}</span>
                    </div>
                    @endif
                    @if($plan->includes_personal_training)
                    <div class="flex items-center text-green-400">
                        <i class="fas fa-dumbbell ml-2"></i>
                        <span>تدريب شخصي</span>
                    </div>
                    @endif
                    @if($plan->includes_group_classes)
                    <div class="flex items-center text-green-400">
                        <i class="fas fa-users ml-2"></i>
                        <span>فصول جماعية</span>
                    </div>
                    @endif
                    @if($plan->includes_spa_access)
                    <div class="flex items-center text-green-400">
                        <i class="fas fa-spa ml-2"></i>
                        <span>وصول للسبا</span>
                    </div>
                    @endif
                </div>

                <!-- Plan Status -->
                <div class="flex justify-between items-center">
                    <span class="px-3 py-1 rounded-full text-sm {{ $plan->is_active ? 'bg-green-500 bg-opacity-20 text-green-400' : 'bg-red-500 bg-opacity-20 text-red-400' }}">
                        {{ $plan->is_active ? 'نشط' : 'غير نشط' }}
                    </span>
                    @if($plan->is_popular)
                    <span class="px-3 py-1 rounded-full text-sm bg-yellow-500 bg-opacity-20 text-yellow-400">
                        <i class="fas fa-star ml-1"></i>الأكثر شعبية
                    </span>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-credit-card text-gray-400 text-5xl mb-4"></i>
                <p class="text-gray-400 text-xl">لا توجد خطط اشتراك حالياً</p>
                <button onclick="openAddPlanModal()" class="btn-primary px-6 py-3 rounded-lg text-white font-medium mt-4">
                    <i class="fas fa-plus ml-2"></i>إضافة خطة جديدة
                </button>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Add/Edit Plan Modal -->
    <div id="planModal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold gradient-text" id="modalTitle">إضافة خطة جديدة</h3>
                <button onclick="closePlanModal()" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="planForm" action="{{ route('admin.subscription-plans.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="plan_id" id="planId" value="">

                <!-- Basic Information -->
                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">اسم الخطة *</label>
                        <input type="text" name="name" id="planName" class="form-input w-full" required>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">الوصف *</label>
                        <textarea name="description" id="planDescription" rows="3" class="form-input w-full" required></textarea>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">السعر *</label>
                        <input type="number" name="price" id="planPrice" step="0.01" min="0" class="form-input w-full" required>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">نوع الاشتراك</label>
                        <select name="duration_type" id="planDurationType" class="form-input w-full" required>
                            <option value="months">شهري</option>
                            <option value="years">سنوي</option>
                            <option value="sessions">بالجلسة</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">عدد الجلسات</label>
                        <input type="number" name="session_count" id="planSessionCount" min="0" class="form-input w-full" placeholder="اتركه فارغاً لغير محدود">
                    </div>
                </div>

                <!-- Features -->
                <div class="space-y-4 mb-6">
                    <h4 class="text-lg font-semibold text-white">المميزات</h4>
                    <div class="checkbox-wrapper">
                        <input type="checkbox" name="includes_personal_training" id="includesPersonalTraining">
                        <label for="includesPersonalTraining" class="text-gray-300">تدريب شخصي</label>
                    </div>
                    <div class="checkbox-wrapper">
                        <input type="checkbox" name="includes_group_classes" id="includesGroupClasses">
                        <label for="includesGroupClasses" class="text-gray-300">فصول جماعية</label>
                    </div>
                    <div class="checkbox-wrapper">
                        <input type="checkbox" name="includes_spa_access" id="includesSpaAccess">
                        <label for="includesSpaAccess" class="text-gray-300">وصول للسبا</label>
                    </div>
                </div>

                <!-- Status -->
                <div class="space-y-4 mb-6">
                    <h4 class="text-lg font-semibold text-white">الحالة</h4>
                    <div class="checkbox-wrapper">
                        <input type="checkbox" name="is_active" id="isActive" checked>
                        <label for="isActive" class="text-gray-300">نشط</label>
                    </div>
                    <div class="checkbox-wrapper">
                        <input type="checkbox" name="is_popular" id="isPopular">
                        <label for="isPopular" class="text-gray-300">الأكثر شعبية</label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex gap-3">
                    <button type="submit" class="btn-success flex-1 px-6 py-3 rounded-lg text-white font-medium">
                        <i class="fas fa-save ml-2"></i>حفظ الخطة
                    </button>
                    <button type="button" onclick="closePlanModal()" class="btn-danger px-6 py-3 rounded-lg text-white font-medium">
                        <i class="fas fa-times ml-2"></i>إلغاء
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="text-center">
                <i class="fas fa-exclamation-triangle text-red-500 text-5xl mb-4"></i>
                <h3 class="text-2xl font-bold text-white mb-4">تأكيد الحذف</h3>
                <p class="text-gray-300 mb-6">هل أنت متأكد من حذف هذه الخطة؟ هذا الإجراء لا يمكن التراجع عنه.</p>
                <div class="flex gap-3">
                    <button onclick="confirmDelete()" class="btn-danger px-6 py-3 rounded-lg text-white font-medium">
                        <i class="fas fa-trash ml-2"></i>حذف
                    </button>
                    <button onclick="closeDeleteModal()" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                        <i class="fas fa-times ml-2"></i>إلغاء
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentPlanId = null;

        // Open Add Plan Modal
        function openAddPlanModal() {
            document.getElementById('modalTitle').textContent = 'إضافة خطة جديدة';
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('planForm').action = '{{ route("admin.subscription-plans.store") }}';
            document.getElementById('planId').value = '';
            document.getElementById('planForm').reset();
            document.getElementById('isActive').checked = true;
            document.getElementById('isPopular').checked = false;
            document.getElementById('planModal').classList.add('active');
        }

        // Edit Plan
        function editPlan(planId) {
            currentPlanId = planId;
            
            // Fetch plan data
            fetch(`/admin/subscription-plans/${planId}/edit`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Plan data:', data); // Debug log
                    
                    document.getElementById('modalTitle').textContent = 'تعديل الخطة';
                    document.getElementById('formMethod').value = 'POST';
                    document.getElementById('planForm').action = `/admin/subscription-plans/${planId}`;
                    document.getElementById('planId').value = planId;
                    
                    // Fill form fields with proper checks
                    document.getElementById('planName').value = data.name || '';
                    document.getElementById('planDescription').value = data.description || '';
                    document.getElementById('planPrice').value = data.price || '';
                    document.getElementById('planDurationType').value = data.duration_type || 'months';
                    document.getElementById('planSessionCount').value = data.session_count || '';
                    
                    // Handle checkboxes properly
                    document.getElementById('includesPersonalTraining').checked = Boolean(data.includes_personal_training);
                    document.getElementById('includesGroupClasses').checked = Boolean(data.includes_group_classes);
                    document.getElementById('includesSpaAccess').checked = Boolean(data.includes_spa_access);
                    document.getElementById('isActive').checked = Boolean(data.is_active);
                    document.getElementById('isPopular').checked = Boolean(data.is_popular);
                    
                    console.log('Form filled with data:', {
                        name: document.getElementById('planName').value,
                        price: document.getElementById('planPrice').value,
                        durationType: document.getElementById('planDurationType').value,
                        isActive: document.getElementById('isActive').checked
                    });
                    
                    document.getElementById('planModal').classList.add('active');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('حدث خطأ أثناء جلب بيانات الخطة: ' + error.message);
                });
        }

        // Delete Plan
        function deletePlan(planId) {
            currentPlanId = planId;
            document.getElementById('deleteModal').classList.add('active');
        }

        // Confirm Delete
        function confirmDelete() {
            if (currentPlanId) {
                fetch(`/admin/subscription-plans/${currentPlanId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove plan from grid
                        const planCard = document.querySelector(`[data-plan-id="${currentPlanId}"]`);
                        if (planCard) {
                            planCard.remove();
                        }
                        
                        // Show success message
                        alert('تم حذف الخطة بنجاح');
                        closeDeleteModal();
                        
                        // Check if no plans left
                        const plansGrid = document.getElementById('plansGrid');
                        if (plansGrid.children.length === 0) {
                            location.reload();
                        }
                    } else {
                        alert(data.message || 'حدث خطأ أثناء حذف الخطة');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('حدث خطأ أثناء حذف الخطة');
                });
            }
        }

        // Close Modals
        function closePlanModal() {
            document.getElementById('planModal').classList.remove('active');
            document.getElementById('planForm').reset();
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
            currentPlanId = null;
        }

        // Handle Form Submission
        document.getElementById('planForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const url = this.action;
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message || 'تم حفظ الخطة بنجاح');
                    closePlanModal();
                    location.reload();
                } else {
                    let errorMsg = data.message || 'حدث خطأ أثناء حفظ الخطة';
                    if (data.errors) {
                        let details = '';
                        for (const [field, msgs] of Object.entries(data.errors)) {
                            details += '\n- ' + msgs.join(', ');
                        }
                        errorMsg += details;
                    }
                    alert(errorMsg);
                    console.error('Validation errors:', data.errors);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء حفظ الخطة');
            });
        });

        // Close modals when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('active');
            }
        });
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

