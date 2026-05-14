<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إعدادات الردود الذكية - Zeus Gym</title>
    @include('components.responsive-styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');
        body { font-family: 'Tajawal', sans-serif; background: linear-gradient(135deg, #0f0f23, #1a1a3e, #0f0f23); min-height: 100vh; }
        .glass { background: rgba(0,0,0,0.3); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.1); }
        .form-input { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; padding: 0.75rem; border-radius: 8px; width: 100%; }
        .form-input:focus { outline: none; border-color: #3b82f6; }
        .modal { display: none; position: fixed; z-index: 50; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); }
        .modal.active { display: flex; align-items: center; justify-content: center; }
        .modal-content { background: linear-gradient(135deg, #1a1a3e, #0f0f23); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 2rem; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto; }
    </style>
</head>
<body class="text-white p-6">
    <div class="container mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold" style="background: linear-gradient(135deg,#3b82f6,#1e40af); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    <i class="fas fa-robot ml-2"></i>إعدادات الردود الذكية
                </h1>
                <p class="text-gray-400 mt-1">تحكم في ردود المساعد الذكي في الشات</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ url('/admin/control-panel') }}" class="text-gray-400 hover:text-blue-400"><i class="fas fa-arrow-left ml-1"></i>العودة</a>
                <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-500 px-4 py-2 rounded-lg text-white"><i class="fas fa-plus ml-1"></i>إضافة رد</button>
            </div>
        </div>

        <!-- Responses Table -->
        <div class="glass rounded-xl overflow-hidden">
            <div class="table-responsive"><table class="w-full">
                <thead class="bg-gray-800 bg-opacity-50">
                    <tr>
                        <th class="text-right p-3 text-gray-400">#</th>
                        <th class="text-right p-3 text-gray-400">الكلمات المفتاحية</th>
                        <th class="text-right p-3 text-gray-400">الرد</th>
                        <th class="text-center p-3 text-gray-400">تحويل للأدمن</th>
                        <th class="text-center p-3 text-gray-400">نشط</th>
                        <th class="text-center p-3 text-gray-400">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($responses as $r)
                    <tr class="border-t border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                        <td class="p-3 text-gray-400">{{ $r->sort_order }}</td>
                        <td class="p-3 text-sm">{{ $r->keywords }}</td>
                        <td class="p-3 text-sm text-gray-300 max-w-xs truncate">{{ $r->response }}</td>
                        <td class="p-3 text-center">{!! $r->needs_admin ? '<i class="fas fa-check text-green-400"></i>' : '<i class="fas fa-times text-gray-600"></i>' !!}</td>
                        <td class="p-3 text-center">{!! $r->is_active ? '<i class="fas fa-check-circle text-green-400"></i>' : '<i class="fas fa-times-circle text-red-400"></i>' !!}</td>
                        <td class="p-3 text-center">
                            <button onclick="editResponse({{ $r->id }})" class="text-yellow-400 hover:text-yellow-300 ml-2"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteResponse({{ $r->id }})" class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center p-8 text-gray-400">لا توجد ردود</td></tr>
                    @endforelse
                </tbody>
            </table></div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="responseModal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold" id="modalTitle" style="background: linear-gradient(135deg,#3b82f6,#1e40af); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">إضافة رد جديد</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-white"><i class="fas fa-times text-xl"></i></button>
            </div>
            <form id="responseForm" class="space-y-4">
                @csrf
                <input type="hidden" name="id" id="responseId">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">الكلمات المفتاحية *</label>
                    <input type="text" name="keywords" id="respKeywords" class="form-input" required placeholder="مثال: سعر,أسعار,بكام">
                    <p class="text-xs text-gray-500 mt-1">افصل بين الكلمات بفاصلة ,</p>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">الرد *</label>
                    <textarea name="response" id="respResponse" rows="4" class="form-input" required></textarea>
                </div>
                <div class="flex gap-6">
                    <label class="flex items-center gap-2 text-gray-300">
                        <input type="checkbox" name="needs_admin" id="respNeedsAdmin" class="w-4 h-4 accent-blue-600">
                        تحويل للأدمن
                    </label>
                    <label class="flex items-center gap-2 text-gray-300">
                        <input type="checkbox" name="is_active" id="respIsActive" checked class="w-4 h-4 accent-blue-600">
                        نشط
                    </label>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">الترتيب</label>
                    <input type="number" name="sort_order" id="respSortOrder" value="0" min="0" class="form-input w-24">
                </div>
                <button type="submit" class="bg-green-600 hover:bg-green-500 w-full py-3 rounded-lg text-white font-medium">
                    <i class="fas fa-save ml-2"></i>حفظ
                </button>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'إضافة رد جديد';
            document.getElementById('responseForm').reset();
            document.getElementById('responseId').value = '';
            document.getElementById('respIsActive').checked = true;
            document.getElementById('responseModal').classList.add('active');
        }

        function editResponse(id) {
            fetch(`/admin/ai-responses/${id}/edit`)
                .then(r => r.json())
                .then(data => {
                    document.getElementById('modalTitle').textContent = 'تعديل الرد';
                    document.getElementById('responseId').value = data.id;
                    document.getElementById('respKeywords').value = data.keywords;
                    document.getElementById('respResponse').value = data.response;
                    document.getElementById('respNeedsAdmin').checked = data.needs_admin;
                    document.getElementById('respIsActive').checked = data.is_active;
                    document.getElementById('respSortOrder').value = data.sort_order;
                    document.getElementById('responseModal').classList.add('active');
                });
        }

        function deleteResponse(id) {
            if (!confirm('حذف هذا الرد؟')) return;
            fetch(`/admin/ai-responses/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            }).then(r => r.json()).then(d => { if (d.success) location.reload(); });
        }

        document.getElementById('responseForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('responseId').value;
            const url = id ? `/admin/ai-responses/${id}` : '/admin/ai-responses';
            const fd = new FormData(this);

            fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }, body: fd })
                .then(r => r.json())
                .then(d => { if (d.success) { alert(d.message); location.reload(); } else { alert(d.message || 'خطأ'); } });
        });

        function closeModal() { document.getElementById('responseModal').classList.remove('active'); }
        window.addEventListener('click', e => { if (e.target.classList.contains('modal')) closeModal(); });
    </script>

    @auth @include('components.support-chat') @endauth
    @include('components.copyright-footer')
</body>
</html>

