<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلبات العملاء - المسوق</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-arabic">
    <!-- Navigation -->
    <nav class="bg-purple-600 text-white p-4">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
            <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-reverse md:space-x-6">
                <a href="{{ route('affiliate.dashboard') }}" class="hover:text-purple-200">الرئيسية</a>
                <a href="{{ route('affiliate.clients') }}" class="hover:text-purple-200">عملائي</a>
                <a href="{{ route('affiliate.orders') }}" class="hover:text-purple-200 text-purple-200">الطلبات</a>
            </div>
            <form method="POST" action="{{ route('affiliate.logout') }}" class="inline w-full md:w-auto">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded w-full md:w-auto">تسجيل الخروج</button>
            </form>
        </div>
    </nav>

    <div class="container mx-auto mt-8 px-4">
        <!-- Summary Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-blue-500 text-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold">إجمالي الطلبات</h3>
                <p class="text-2xl font-bold">{{ $orders->count() }}</p>
            </div>
            
            <div class="bg-green-500 text-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold">طلبات مكتملة</h3>
                <p class="text-2xl font-bold">{{ $orders->where('status', 'مكتمل')->count() }}</p>
            </div>
            
            <div class="bg-yellow-500 text-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold">طلبات جارية</h3>
                <p class="text-2xl font-bold">{{ $orders->where('status', 'تحت الإجراء')->count() }}</p>
            </div>
            
            <div class="bg-purple-500 text-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold">إجمالي العمولات</h3>
                <p class="text-xl font-bold">${{ number_format($orders->where('status', 'مكتمل')->sum('price') * 0.1, 2) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold mb-6">طلبات العملاء</h2>

            <!-- Filter Tabs -->
            <div class="flex flex-wrap space-x-reverse space-x-2 mb-6 border-b">
                <button onclick="filterOrders('all')" class="filter-btn px-4 py-2 font-medium text-purple-600 border-b-2 border-purple-600" data-filter="all">
                    جميع الطلبات
                </button>
                <button onclick="filterOrders('مقبول')" class="filter-btn px-4 py-2 font-medium text-gray-500 hover:text-purple-600" data-filter="مقبول">
                    مقبول
                </button>
                <button onclick="filterOrders('تحت الإجراء')" class="filter-btn px-4 py-2 font-medium text-gray-500 hover:text-purple-600" data-filter="تحت الإجراء">
                    تحت الإجراء
                </button>
                <button onclick="filterOrders('مكتمل')" class="filter-btn px-4 py-2 font-medium text-gray-500 hover:text-purple-600" data-filter="مكتمل">
                    مكتمل
                </button>
            </div>

            <!-- Orders Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-2 md:px-4 py-3 text-right">العميل</th>
                            <th class="px-2 md:px-4 py-3 text-right">الخدمة</th>
                            <th class="px-2 md:px-4 py-3 text-right">القيمة</th>
                            <th class="px-2 md:px-4 py-3 text-right">العمولة</th>
                            <th class="px-2 md:px-4 py-3 text-right">الحالة</th>
                            <th class="px-2 md:px-4 py-3 text-right hidden md:table-cell">نوع الخدمة</th>
                            <th class="px-2 md:px-4 py-3 text-right">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTableBody">
                        @forelse($orders as $order)
                        <tr class="border-b hover:bg-gray-50 order-row" data-status="{{ $order->status }}">
                            <td class="px-2 md:px-4 py-3">{{ $order->client->username }}</td>
                            <td class="px-2 md:px-4 py-3">{{ $order->gig_name }}</td>
                            <td class="px-2 md:px-4 py-3">${{ $order->price }}</td>
                            <td class="px-2 md:px-4 py-3">
                                @if($order->status == 'مكتمل')
                                    <span class="text-green-600 font-semibold">${{ number_format($order->price * 0.1, 2) }}</span>
                                @else
                                    <span class="text-gray-400">--</span>
                                @endif
                            </td>
                            <td class="px-2 md:px-4 py-3">
                                <span class="inline-flex px-2 py-1 text-xs rounded-full 
                                    {{ $order->status == 'مكتمل' ? 'bg-green-100 text-green-800' : 
                                       ($order->status == 'تحت الإجراء' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-2 md:px-4 py-3 hidden md:table-cell">{{ $order->service_type }}</td>
                            <td class="px-2 md:px-4 py-3">{{ $order->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                لا توجد طلبات حالياً
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Earnings Summary -->
            @if($orders->count() > 0)
            <div class="mt-8 bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center">
                        <h4 class="text-lg font-semibold">العمولات المحققة</h4>
                        <p class="text-3xl font-bold">${{ number_format($orders->where('status', 'مكتمل')->sum('price') * 0.1, 2) }}</p>
                    </div>
                    <div class="text-center">
                        <h4 class="text-lg font-semibold">العمولات المعلقة</h4>
                        <p class="text-3xl font-bold">${{ number_format($orders->whereNotIn('status', ['مكتمل', 'مرفوض'])->sum('price') * 0.1, 2) }}</p>
                    </div>
                    <div class="text-center">
                        <h4 class="text-lg font-semibold">الحد الأدنى للسحب</h4>
                        <p class="text-2xl font-bold">$500</p>
                        <p class="text-sm opacity-80">
                            @if($orders->where('status', 'مكتمل')->sum('price') * 0.1 >= 500)
                                يمكنك السحب الآن!
                            @else
                                باقي ${{ number_format(500 - ($orders->where('status', 'مكتمل')->sum('price') * 0.1), 2) }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <script>
        function filterOrders(status) {
            const rows = document.querySelectorAll('.order-row');
            const buttons = document.querySelectorAll('.filter-btn');
            
            // Update button styles
            buttons.forEach(btn => {
                btn.classList.remove('text-purple-600', 'border-b-2', 'border-purple-600');
                btn.classList.add('text-gray-500');
            });
            
            const activeBtn = document.querySelector(`[data-filter="${status}"]`);
            activeBtn.classList.remove('text-gray-500');
            activeBtn.classList.add('text-purple-600', 'border-b-2', 'border-purple-600');
            
            // Filter rows
            rows.forEach(row => {
                if (status === 'all' || row.dataset.status === status) {
                    row.style.display = 'table-row';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>