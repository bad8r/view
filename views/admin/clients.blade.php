@extends('layouts.admin')

@section('title', 'إدارة العملاء')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">إدارة العملاء</h2>
        <button onclick="openAddModal()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
            إضافة عميل جديد
        </button>
    </div>

    <!-- Clients Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-right">ID</th>
                    <th class="px-4 py-3 text-right">اسم المستخدم</th>
                    <th class="px-4 py-3 text-right">البريد الإلكتروني</th>
                    <th class="px-4 py-3 text-right">الهاتف</th>
                    <th class="px-4 py-3 text-right">المسوق</th>
                    <th class="px-4 py-3 text-right">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $client)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $client->id }}</td>
                    <td class="px-4 py-3">{{ $client->username }}</td>
                    <td class="px-4 py-3">{{ $client->email }}</td>
                    <td class="px-4 py-3">{{ $client->phone }}</td>
                    <td class="px-4 py-3">{{ $client->affiliate->username ?? 'بدون مسوق' }}</td>
                    <td class="px-4 py-3">
                        <button onclick="editClient({{ $client->id }})" class="bg-blue-500 text-white px-2 py-1 rounded text-xs ml-1">تعديل</button>
                        <button onclick="deleteClient({{ $client->id }})" class="bg-red-500 text-white px-2 py-1 rounded text-xs">حذف</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="clientModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center">
    <div class="bg-white p-6 rounded-lg w-full max-w-md mx-4">
        <h3 id="modalTitle" class="text-lg font-bold mb-4">إضافة عميل جديد</h3>
        <form id="clientForm">
            <input type="hidden" id="clientId">
            
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">اسم المستخدم</label>
                <input type="text" id="username" required class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">كلمة المرور</label>
                <input type="password" id="password" class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500">
                <small class="text-gray-500">اتركه فارغاً لعدم التغيير (في حالة التعديل)</small>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">البريد الإلكتروني</label>
                <input type="email" id="email" required class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">رقم الهاتف</label>
                <input type="text" id="phone" required class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-bold mb-2">المسوق</label>
                <select id="affiliate_id" class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500">
                    <option value="">بدون مسوق</option>
                    @foreach($affiliates as $affiliate)
                        <option value="{{ $affiliate->id }}">{{ $affiliate->username }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex justify-end space-x-reverse space-x-2">
                <button type="button" onclick="closeModal()" class="bg-gray-500 text-white px-4 py-2 rounded">إلغاء</button>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">حفظ</button>
            </div>
        </form>
    </div>
</div>

<script>
const clients = @json($clients);

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'إضافة عميل جديد';
    document.getElementById('clientForm').reset();
    document.getElementById('clientId').value = '';
    document.getElementById('clientModal').classList.remove('hidden');
    document.getElementById('clientModal').classList.add('flex');
}

function editClient(id) {
    const client = clients.find(c => c.id === id);
    document.getElementById('modalTitle').textContent = 'تعديل العميل';
    document.getElementById('clientId').value = client.id;
    document.getElementById('username').value = client.username;
    document.getElementById('email').value = client.email;
    document.getElementById('phone').value = client.phone;
    document.getElementById('affiliate_id').value = client.affiliate_id || '';
    document.getElementById('password').value = '';
    document.getElementById('clientModal').classList.remove('hidden');
    document.getElementById('clientModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('clientModal').classList.add('hidden');
    document.getElementById('clientModal').classList.remove('flex');
}

function deleteClient(id) {
    if (confirm('هل أنت متأكد من حذف هذا العميل؟')) {
        makeRequest(`/admin/clients/${id}`, 'DELETE', {});
    }
}

document.getElementById('clientForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const clientId = document.getElementById('clientId').value;
    const formData = {
        username: document.getElementById('username').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        affiliate_id: document.getElementById('affiliate_id').value || null
    };
    
    if (document.getElementById('password').value) {
        formData.password = document.getElementById('password').value;
    }
    
    const url = clientId ? `/admin/clients/${clientId}` : '/admin/clients';
    const method = clientId ? 'PUT' : 'POST';
    
    makeRequest(url, method, formData, function(response) {
        if (response.success) {
            closeModal();
        }
    });
});
</script>
@endsection