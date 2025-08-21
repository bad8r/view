@extends('layouts.admin')

@section('title', 'إدارة الطلبات')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">إدارة الطلبات</h2>
        <button onclick="openAddModal()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
            إضافة طلب جديد
        </button>
    </div>

    <!-- Orders Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-2 py-3 text-right">ID</th>
                    <th class="px-2 py-3 text-right">اسم الخدمة</th>
                    <th class="px-2 py-3 text-right">العميل</th>
                    <th class="px-2 py-3 text-right">السعر</th>
                    <th class="px-2 py-3 text-right">الحالة</th>
                    <th class="px-2 py-3 text-right">نوع الخدمة</th>
                    <th class="px-2 py-3 text-right">مدة الخدمة</th>
                    <th class="px-2 py-3 text-right">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-2 py-3">{{ $order->id }}</td>
                    <td class="px-2 py-3">{{ $order->gig_name }}</td>
                    <td class="px-2 py-3">{{ $order->client->username }}</td>
                    <td class="px-2 py-3">${{ $order->price }}</td>
                    <td class="px-2 py-3">
                        <select onchange="updateStatus({{ $order->id }}, this.value)" class="text-xs p-1 border rounded">
                            <option value="مقبول" {{ $order->status == 'مقبول' ? 'selected' : '' }}>مقبول</option>
                            <option value="تحت الإجراء" {{ $order->status == 'تحت الإجراء' ? 'selected' : '' }}>تحت الإجراء</option>
                            <option value="مكتمل 20%" {{ $order->status == 'مكتمل 20%' ? 'selected' : '' }}>مكتمل 20%</option>
                            <option value="مكتمل 50%" {{ $order->status == 'مكتمل 50%' ? 'selected' : '' }}>مكتمل 50%</option>
                            <option value="مكتمل 80%" {{ $order->status == 'مكتمل 80%' ? 'selected' : '' }}>مكتمل 80%</option>
                            <option value="مكتمل" {{ $order->status == 'مكتمل' ? 'selected' : '' }}>مكتمل</option>
                        </select>
                    </td>
                    <td class="px-2 py-3">{{ $order->service_type }}</td>
                    <td class="px-2 py-3">{{ $order->service_duration }}</td>
                    <td class="px-2 py-3">
                        <button onclick="editOrder({{ $order->id }})" class="bg-blue-500 text-white px-2 py-1 rounded text-xs ml-1">تعديل</button>
                        <button onclick="deleteOrder({{ $order->id }})" class="bg-red-500 text-white px-2 py-1 rounded text-xs">حذف</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="orderModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center">
    <div class="bg-white p-6 rounded-lg w-full max-w-md mx-4 max-h-screen overflow-y-auto">
        <h3 id="modalTitle" class="text-lg font-bold mb-4">إضافة طلب جديد</h3>
        <form id="orderForm">
            <input type="hidden" id="orderId">
            
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">العميل</label>
                <select id="client_id" required class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500">
                    <option value="">اختر العميل</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->username }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">اسم الخدمة</label>
                <input type="text" id="gig_name" required class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">السعر</label>
                <input type="number" step="0.01" id="price" required class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">نوع الخدمة</label>
                <input type="text" id="service_type" required class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">مدة الخدمة</label>
                <input type="text" id="service_duration" required class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-bold mb-2">الوصف</label>
                <textarea id="description" rows="3" class="w-full px-3 py-2 border rounded focus:outline-none focus:border-blue-500"></textarea>
            </div>
            
            <div class="flex justify-end space-x-reverse space-x-2">
                <button type="button" onclick="closeModal()" class="bg-gray-500 text-white px-4 py-2 rounded">إلغاء</button>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">حفظ</button>
            </div>
        </form>
    </div>
</div>

<script>
const orders = @json($orders);

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'إضافة طلب جديد';
    document.getElementById('orderForm').reset();
    document.getElementById('orderId').value = '';
    document.getElementById('orderModal').classList.remove('hidden');
    document.getElementById('orderModal').classList.add('flex');
}

function editOrder(id) {
    const order = orders.find(o => o.id === id);
    document.getElementById('modalTitle').textContent = 'تعديل الطلب';
    document.getElementById('orderId').value = order.id;
    document.getElementById('client_id').value = order.client_id;
    document.getElementById('gig_name').value = order.gig_name;
    document.getElementById('price').value = order.price;
    document.getElementById('service_type').value = order.service_type;
    document.getElementById('service_duration').value = order.service_duration;
    document.getElementById('description').value = order.description;
    document.getElementById('orderModal').classList.remove('hidden');
    document.getElementById('orderModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('orderModal').classList.add('hidden');
    document.getElementById('orderModal').classList.remove('flex');
}

function deleteOrder(id) {
    if (confirm('هل أنت متأكد من حذف هذا الطلب؟')) {
        makeRequest(`/admin/orders/${id}`, 'DELETE', {});
    }
}

function updateStatus(id, status) {
    makeRequest(`/admin/orders/${id}`, 'PUT', { status: status });
}

document.getElementById('orderForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const orderId = document.getElementById('orderId').value;
    const formData = {
        client_id: document.getElementById('client_id').value,
        gig_name: document.getElementById('gig_name').value,
        price: document.getElementById('price').value,
        service_type: document.getElementById('service_type').value,
        service_duration: document.getElementById('service_duration').value,
        description: document.getElementById('description').value
    };
    
    const url = orderId ? `/admin/orders/${orderId}` : '/admin/orders';
    const method = orderId ? 'PUT' : 'POST';
    
    makeRequest(url, method, formData, function(response) {
        if (response.success) {
            closeModal();
        }
    });
});
</script>
@endsection