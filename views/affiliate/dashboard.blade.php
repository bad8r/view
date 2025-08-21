<!-- Affiliate Dashboard -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة المسوق</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gradient-to-br from-blue-50 to-gray-100 font-arabic min-h-screen">

    <!-- Navigation -->
    <nav class="bg-blue-900 text-white p-4 shadow-lg">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
            <!-- Logo + Links -->
            <div class="flex items-center space-x-3 space-x-reverse">
                <img src="{{ asset('logo-1.png') }}" alt="Logo" class="h-10 w-10 rounded-full border-2 border-yellow-400 shadow">
                <div class="flex flex-col md:flex-row md:space-x-reverse md:space-x-6">
                    <a href="{{ route('affiliate.dashboard') }}" class="hover:text-yellow-400 font-medium {{ request()->routeIs('affiliate.dashboard') ? 'text-yellow-400' : '' }}">الرئيسية</a>
                    <a href="{{ route('affiliate.clients') }}" class="hover:text-yellow-400 font-medium">عملائي</a>
                    <a href="{{ route('affiliate.orders') }}" class="hover:text-yellow-400 font-medium">الطلبات</a>
                </div>
            </div>
            <!-- Logout -->
            <form method="POST" action="{{ route('affiliate.logout') }}" class="inline w-full md:w-auto">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg shadow-md w-full md:w-auto transition">
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </nav>

    <div class="container mx-auto mt-8 px-4">

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="bg-blue-700 text-white p-6 rounded-xl shadow-lg hover:scale-105 transform transition">
                <div class="flex items-center">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold">عدد العملاء</h3>
                        <p class="text-3xl font-bold">{{ $clients->count() }}</p>
                    </div>
                    <div class="text-4xl opacity-90">👥</div>
                </div>
            </div>

            <div class="bg-blue-800 text-white p-6 rounded-xl shadow-lg hover:scale-105 transform transition">
                <div class="flex items-center">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold">إجمالي الطلبات</h3>
                        <p class="text-3xl font-bold">{{ $orders->count() }}</p>
                    </div>
                    <div class="text-4xl opacity-90">📦</div>
                </div>
            </div>

            <div class="bg-yellow-500 text-white p-6 rounded-xl shadow-lg hover:scale-105 transform transition">
                <div class="flex items-center">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold">إجمالي العمولات</h3>
                        <p class="text-2xl font-bold">{{ number_format($affiliate->total_payment, 2) }}</p>
                        <p class="text-sm">{{ $affiliate->currency }}</p>
                    </div>
                    <div class="text-4xl opacity-90">💰</div>
                </div>
            </div>

            <div class="bg-blue-600 text-white p-6 rounded-xl shadow-lg hover:scale-105 transform transition">
                <div class="flex items-center">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold">طلبات مكتملة</h3>
                        <p class="text-3xl font-bold">{{ $orders->where('status', 'مكتمل')->count() }}</p>
                    </div>
                    <div class="text-4xl opacity-90">✅</div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-10 border border-gray-200">
            <h2 class="text-2xl font-bold mb-4 text-blue-900">آخر الأنشطة</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-right">العميل</th>
                            <th class="px-4 py-3 text-right">الخدمة</th>
                            <th class="px-4 py-3 text-right">القيمة</th>
                            <th class="px-4 py-3 text-right">الحالة</th>
                            <th class="px-4 py-3 text-right">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders->take(10) as $order)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-4 py-3">{{ $order->client->username }}</td>
                            <td class="px-4 py-3">{{ $order->gig_name }}</td>
                            <td class="px-4 py-3">${{ $order->price }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-1 text-xs rounded-full font-medium 
                                    {{ $order->status == 'مكتمل' ? 'bg-green-100 text-green-800' : 
                                       ($order->status == 'تحت الإجراء' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $order->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500 italic">
                                لا توجد أنشطة حالياً
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200 hover:shadow-xl transition">
                <h3 class="text-xl font-bold mb-3 text-blue-900">إضافة عميل جديد</h3>
                <p class="text-gray-600 mb-4">قم بإضافة عملاء جدد لزيادة عمولاتك</p>
                <a href="{{ route('affiliate.clients') }}" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg shadow-md transition">
                    إدارة العملاء
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200 hover:shadow-xl transition">
                <h3 class="text-xl font-bold mb-3 text-blue-900">تتبع الطلبات</h3>
                <p class="text-gray-600 mb-4">راقب حالة طلبات عملائك والعمولات</p>
                <a href="{{ route('affiliate.orders') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow-md transition">
                    عرض الطلبات
                </a>
            </div>
        </div>
    </div>
</body>
</html>
