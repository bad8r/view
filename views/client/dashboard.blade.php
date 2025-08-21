<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة العميل</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100 font-arabic" style="font-family:'Tahoma', sans-serif !important;">

    <!-- Navigation -->
    <nav style="background:#1e3a8a !important; color:#fff !important; padding:15px !important; box-shadow:0 3px 10px rgba(0,0,0,0.3) !important;">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center space-x-3 space-x-reverse">
                <img src="{{ asset('logo-1.png') }}" alt="Logo" style="height:40px !important; width:auto !important;">
                <h1 style="font-size:22px !important; font-weight:bold !important;">لوحة العميل</h1>
            </div>

            <!-- Logout -->
            <form method="POST" action="{{ route('client.logout') }}" class="inline">
                @csrf
                <button type="submit" style="background:#ef4444 !important; color:#fff !important; padding:8px 18px !important; border-radius:6px !important; font-weight:bold !important; transition:0.3s !important;">
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </nav>

    <div class="container mx-auto mt-8 px-4">
        <div style="background:#fff !important; border-radius:12px !important; box-shadow:0 6px 16px rgba(0,0,0,0.1) !important; padding:25px !important; border-top:5px solid #fbbf24 !important;">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 space-y-4 md:space-y-0">
                <h2 style="font-size:20px !important; font-weight:bold !important; color:#1e3a8a !important;">طلباتي</h2>
                <button onclick="openAddModal()" style="background:#2563eb !important; color:#fff !important; padding:10px 20px !important; border-radius:8px !important; font-weight:bold !important; transition:0.3s !important;">
                    + طلب خدمة جديدة
                </button>
            </div>

            <!-- Orders Table -->
            <div class="overflow-x-auto">
                <table style="width:100% !important; border-collapse:collapse !important; font-size:14px !important;">
                    <thead style="background:#f1f5f9 !important; border-bottom:2px solid #e5e7eb !important;">
                        <tr>
                            <th style="padding:12px !important; text-align:right !important; font-weight:bold !important; color:#1e3a8a !important;">اسم الخدمة</th>
                            <th style="padding:12px !important; text-align:right !important; font-weight:bold !important; color:#1e3a8a !important;">السعر</th>
                            <th style="padding:12px !important; text-align:right !important; font-weight:bold !important; color:#1e3a8a !important;">الحالة</th>
                            <th style="padding:12px !important; text-align:right !important; font-weight:bold !important; color:#1e3a8a !important;">نوع الخدمة</th>
                            <th style="padding:12px !important; text-align:right !important; font-weight:bold !important; color:#1e3a8a !important;">مدة الخدمة</th>
                            <th style="padding:12px !important; text-align:right !important; font-weight:bold !important; color:#1e3a8a !important;">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr style="border-bottom:1px solid #eee !important; transition:0.2s !important;" onmouseover="this.style.backgroundColor='#f9fafb'" onmouseout="this.style.backgroundColor='#fff'">
                            <td style="padding:12px !important;">{{ $order->gig_name }}</td>
                            <td style="padding:12px !important;">${{ $order->price }}</td>
                            <td style="padding:12px !important;">
                                <span style="padding:4px 10px !important; font-size:12px !important; border-radius:20px !important;
                                    background:{{ $order->status == 'مكتمل' ? '#dcfce7' : ($order->status == 'تحت الإجراء' ? '#fef9c3' : '#dbeafe') }} !important; 
                                    color:{{ $order->status == 'مكتمل' ? '#166534' : ($order->status == 'تحت الإجراء' ? '#92400e' : '#1e3a8a') }} !important;">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td style="padding:12px !important;">{{ $order->service_type }}</td>
                            <td style="padding:12px !important;">{{ $order->service_duration }}</td>
                            <td style="padding:12px !important;">{{ $order->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="padding:20px !important; text-align:center !important; color:#6b7280 !important;">
                                لا توجد طلبات حالياً
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Order Modal -->
    <div id="orderModal" class="fixed inset-0 hidden items-center justify-center p-4" style="background:rgba(0,0,0,0.6) !important;">
        <div style="background:#fff !important; padding:25px !important; border-radius:12px !important; width:100% !important; max-width:500px !important; max-height:90vh !important; overflow-y:auto !important; border-top:5px solid #fbbf24 !important;">
            <h3 style="font-size:18px !important; font-weight:bold !important; margin-bottom:15px !important; color:#1e3a8a !important;">طلب خدمة جديدة</h3>
            <form id="orderForm">
                <div style="margin-bottom:15px !important;">
                    <label style="font-size:14px !important; font-weight:bold !important; display:block !important; margin-bottom:5px !important;">اسم الخدمة</label>
                    <input type="text" id="gig_name" required style="width:100% !important; padding:10px !important; border:1px solid #ccc !important; border-radius:6px !important;">
                </div>
                
                <div style="margin-bottom:15px !important;">
                    <label style="font-size:14px !important; font-weight:bold !important; display:block !important; margin-bottom:5px !important;">السعر المتوقع</label>
                    <input type="number" step="0.01" id="price" required style="width:100% !important; padding:10px !important; border:1px solid #ccc !important; border-radius:6px !important;">
                </div>
                
                <div style="margin-bottom:15px !important;">
                    <label style="font-size:14px !important; font-weight:bold !important; display:block !important; margin-bottom:5px !important;">نوع الخدمة</label>
                    <input type="text" id="service_type" required placeholder="مثال: تصميم موقع، تطبيق موبايل" style="width:100% !important; padding:10px !important; border:1px solid #ccc !important; border-radius:6px !important;">
                </div>
                
                <div style="margin-bottom:15px !important;">
                    <label style="font-size:14px !important; font-weight:bold !important; display:block !important; margin-bottom:5px !important;">مدة الخدمة المطلوبة</label>
                    <input type="text" id="service_duration" required placeholder="مثال: أسبوع، شهر" style="width:100% !important; padding:10px !important; border:1px solid #ccc !important; border-radius:6px !important;">
                </div>
                
                <div style="margin-bottom:20px !important;">
                    <label style="font-size:14px !important; font-weight:bold !important; display:block !important; margin-bottom:5px !important;">تفاصيل الطلب</label>
                    <textarea id="description" rows="4" required placeholder="اشرح تفاصيل الخدمة المطلوبة" style="width:100% !important; padding:10px !important; border:1px solid #ccc !important; border-radius:6px !important;"></textarea>
                </div>
                
                <div class="flex justify-end space-x-2 space-x-reverse">
                    <button type="button" onclick="closeModal()" style="background:#6b7280 !important; color:#fff !important; padding:8px 16px !important; border-radius:6px !important; margin-left:10px !important;">إلغاء</button>
                    <button type="submit" style="background:#2563eb !important; color:#fff !important; padding:8px 16px !important; border-radius:6px !important;">إرسال الطلب</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function openAddModal() {
            document.getElementById('orderForm').reset();
            document.getElementById('orderModal').classList.remove('hidden');
            document.getElementById('orderModal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('orderModal').classList.add('hidden');
            document.getElementById('orderModal').classList.remove('flex');
        }

        document.getElementById('orderForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                gig_name: document.getElementById('gig_name').value,
                price: document.getElementById('price').value,
                service_type: document.getElementById('service_type').value,
                service_duration: document.getElementById('service_duration').value,
                description: document.getElementById('description').value
            };
            
            fetch('/client/orders', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal();
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء إرسال الطلب');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء إرسال الطلب');
            });
        });
    </script>
</body>
</html>
