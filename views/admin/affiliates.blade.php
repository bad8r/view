@extends('layouts.admin')

@section('title', 'إدارة المسوقين')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">إدارة المسوقين</h2>
        <button onclick="openAddModal()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
            إضافة مسوق جديد
        </button>
    </div>

    <!-- Affiliates Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-right">ID</th>
                    <th class="px-4 py-3 text-right">اسم المستخدم</th>
                    <th class="px-4 py-3 text-right">البريد الإلكتروني</th>
                    <th class="px-4 py-3 text-right">الهاتف</th>
                    <th class="px-4 py-3 text-right">عدد العملاء</th>
                    <th class="px-4 py-3 text-right">إجمالي الطلبات</th>
                    <th class="px-4 py-3 text-right">إجمالي المدفوعات</th>
                      <th class="px-4 py-3">المكتملة</th>

                    <th class="px-4 py-3 text-right">العملة</th>
                    <th class="px-4 py-3 text-right">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($affiliates as $affiliate)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $affiliate->id }}</td>
                    <td class="px-4 py-3">{{ $affiliate->username }}</td>
                    <td class="px-4 py-3">{{ $affiliate->email }}</td>
                    <td class="px-4 py-3">{{ $affiliate->phone }}</td>
                    <td class="px-4 py-3">{{ $affiliate->clients_count }}</td>
                    <td class="px-4 py-3">{{ $affiliate->orders_total }}</td>
                    <td class="px-4 py-3">{{ $affiliate->total_payment }}</td>
                      <td class="px-4 py-3">
{{ $affiliate->orders->where('status', 'مكتمل')->sum('price') /10}}
            </td> 
                    <td class="px-4 py-3">{{ $affiliate->currency }}</td>
                    <td class="px-4 py-3">
                        <button onclick="editAffiliate({{ $affiliate->id }})" class="bg-blue-500 text-white px-2 py-1 rounded text-xs ml-1">تعديل</button>
                        <button onclick="deleteAffiliate({{ $affiliate->id }})" class="bg-red-500 text-white px-2 py-1 rounded text-xs">حذف</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="affiliateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center">
    <div class="bg-white p-6 rounded-lg w-full max-w-md mx-4">
        <h3 id="modalTitle" class="text-lg font-bold mb-4">إضافة مسوق جديد</h3>
        <form id="affiliateForm">
            <input type="hidden" id="affiliateId">
            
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
    <label class="block text-sm font-bold mb-2">العملة</label>
    <input type="text" name="currency" id="currency" class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500" placeholder="ادخل العملة">
</div>

            
            <div class="flex justify-end space-x-reverse space-x-2">
                <button type="button" onclick="closeModal()" class="bg-gray-500 text-white px-4 py-2 rounded">إلغاء</button>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">حفظ</button>
            </div>
        </form>
    </div>
</div>

<script>
const affiliates = @json($affiliates);

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'إضافة مسوق جديد';
    document.getElementById('affiliateForm').reset();
    document.getElementById('affiliateId').value = '';
    document.getElementById('currency').value = 'دولار';
    document.getElementById('affiliateModal').classList.remove('hidden');
    document.getElementById('affiliateModal').classList.add('flex');
}

function editAffiliate(id) {
    const affiliate = affiliates.find(a => a.id === id);
    document.getElementById('modalTitle').textContent = 'تعديل المسوق';
    document.getElementById('affiliateId').value = affiliate.id;
    document.getElementById('username').value = affiliate.username;
    document.getElementById('email').value = affiliate.email;
    document.getElementById('phone').value = affiliate.phone;
    document.getElementById('currency').value = affiliate.currency;
    document.getElementById('password').value = '';
    document.getElementById('affiliateModal').classList.remove('hidden');
    document.getElementById('affiliateModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('affiliateModal').classList.add('hidden');
    document.getElementById('affiliateModal').classList.remove('flex');
}

function deleteAffiliate(id) {
    if (confirm('هل أنت متأكد من حذف هذا المسوق؟ سيتم إلغاء ربطه بجميع العملاء.')) {
        makeRequest(`/admin/affiliates/${id}`, 'DELETE', {});
    }
}

document.getElementById('affiliateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const affiliateId = document.getElementById('affiliateId').value;
    const formData = {
        username: document.getElementById('username').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        currency: document.getElementById('currency').value
    };
    
    if (document.getElementById('password').value) {
        formData.password = document.getElementById('password').value;
    }
    
    const url = affiliateId ? `/admin/affiliates/${affiliateId}` : '/admin/affiliates';
    const method = affiliateId ? 'PUT' : 'POST';
    
    makeRequest(url, method, formData, function(response) {
        if (response.success) {
            closeModal();
        }
    });
});
</script>
@endsection