@extends('layouts.admin')

@section('title', 'ضبط العمل المحاسبي البسيط')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <!-- Statistics Cards -->
    <div class="bg-blue-500 text-white p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="flex-1">
                <h3 class="text-lg font-semibold">إجمالي الطلبات</h3>
                <p class="text-3xl font-bold">{{ $totalOrders }}</p>
            </div>
            <div class="text-4xl opacity-80">📦</div>
        </div>
    </div>

    <div class="bg-green-500 text-white p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="flex-1">
                <h3 class="text-lg font-semibold">إجمالي الإيرادات</h3>
                <p class="text-3xl font-bold">${{ number_format($totalRevenue, 2) }}</p>
            </div>
            <div class="text-4xl opacity-80">💰</div>
        </div>
    </div>

    <div class="bg-purple-500 text-white p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="flex-1">
                <h3 class="text-lg font-semibold">إجمالي العملاء</h3>
                <p class="text-3xl font-bold">{{ $totalClients }}</p>
            </div>
            <div class="text-4xl opacity-80">👥</div>
        </div>
    </div>

    <div class="bg-orange-500 text-white p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="flex-1">
                <h3 class="text-lg font-semibold">إجمالي المسوقين</h3>
                <p class="text-3xl font-bold">{{ $totalAffiliates }}</p>
            </div>
            <div class="text-4xl opacity-80">🤝</div>
        </div>
    </div>

    <div class="bg-red-500 text-white p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="flex-1">
                <h3 class="text-lg font-semibold">طلبات معلقة</h3>
                <p class="text-3xl font-bold">{{ $pendingOrders }}</p>
            </div>
            <div class="text-4xl opacity-80">⏳</div>
        </div>
    </div>

    <div class="bg-teal-500 text-white p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="flex-1">
                <h3 class="text-lg font-semibold">متوسط قيمة الطلب</h3>
                <p class="text-3xl font-bold">${{ $totalOrders > 0 ? number_format($totalRevenue / $totalOrders, 2) : '0.00' }}</p>
            </div>
            <div class="text-4xl opacity-80">📈</div>
        </div>
    </div>
</div>



    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold mb-4">تحليل الأداء</h3>
        <div class="space-y-4">
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                <span class="font-semibold">معدل إنجاز الطلبات</span>
                <span class="text-green-600 font-bold">
                    {{ $totalOrders > 0 ? number_format((($totalOrders - $pendingOrders) / $totalOrders) * 100, 1) : 0 }}%
                </span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                <span class="font-semibold">عملاء جدد هذا الشهر</span>
                <span class="text-blue-600 font-bold">{{ $totalClients }}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                <span class="font-semibold">نشاط المسوقين</span>
                <span class="text-purple-600 font-bold">{{ $totalAffiliates }} نشط</span>
            </div>
        </div>
    </div>
</div>
@endsection