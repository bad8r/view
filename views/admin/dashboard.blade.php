@extends('layouts.admin')

@section('title', 'الرئيسية')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Quick Stats Cards -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center">
            <div class="flex-1">
                <h3 class="text-lg font-semibold opacity-90">إجمالي العملاء</h3>
                <p class="text-3xl font-bold">{{ \App\Models\Client::count() }}</p>
                <p class="text-sm opacity-75 mt-1">+{{ \App\Models\Client::whereDate('created_at', today())->count() }} اليوم</p>
            </div>
            <div class="text-4xl opacity-80">👥</div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center">
            <div class="flex-1">
                <h3 class="text-lg font-semibold opacity-90">إجمالي الطلبات</h3>
                <p class="text-3xl font-bold">{{ \App\Models\Order::count() }}</p>
                <p class="text-sm opacity-75 mt-1">+{{ \App\Models\Order::whereDate('created_at', today())->count() }} اليوم</p>
            </div>
            <div class="text-4xl opacity-80">📦</div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center">
            <div class="flex-1">
                <h3 class="text-lg font-semibold opacity-90">المسوقين النشطين</h3>
                <p class="text-3xl font-bold">{{ \App\Models\Affiliate::count() }}</p>
                <p class="text-sm opacity-75 mt-1">{{ \App\Models\Affiliate::where('clients_total', '>', 0)->count() }} منهم نشط</p>
            </div>
            <div class="text-4xl opacity-80">🤝</div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center">
            <div class="flex-1">
                <h3 class="text-lg font-semibold opacity-90">الإيرادات</h3>
                <p class="text-3xl font-bold">${{ number_format(\App\Models\Order::sum('price'), 0) }}</p>
                <p class="text-sm opacity-75 mt-1">هذا الشهر</p>
            </div>
            <div class="text-4xl opacity-80">💰</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <a href="{{ route('admin.clients') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-shadow">
        <div class="text-center">
            <div class="text-4xl mb-3">👤</div>
            <h3 class="text-lg font-semibold text-gray-800">إدارة العملاء</h3>
            <p class="text-gray-600 text-sm">إضافة وتعديل العملاء</p>
        </div>
    </a>

    <a href="{{ route('admin.orders') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-shadow">
        <div class="text-center">
            <div class="text-4xl mb-3">📋</div>
            <h3 class="text-lg font-semibold text-gray-800">إدارة الطلبات</h3>
            <p class="text-gray-600 text-sm">متابعة وإدارة الطلبات</p>
        </div>
    </a>

    <a href="{{ route('admin.affiliates') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-shadow">
        <div class="text-center">
            <div class="text-4xl mb-3">🤝</div>
            <h3 class="text-lg font-semibold text-gray-800">إدارة المسوقين</h3>
            <p class="text-gray-600 text-sm">متابعة المسوقين والعمولات</p>
        </div>
    </a>

    <a href="{{ route('admin.accounting') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-shadow">
        <div class="text-center">
            <div class="text-4xl mb-3">📊</div>
            <h3 class="text-lg font-semibold text-gray-800">المحاسبة</h3>
            <p class="text-gray-600 text-sm">تقارير وإحصائيات</p>
        </div>
    </a>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold mb-4 flex items-center">
            <span class="ml-2">📦</span>
            آخر الطلبات
        </h3>
        <div class="space-y-3">
            @forelse(\App\Models\Order::with('client')->latest()->take(5)->get() as $order)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <div>
                    <p class="font-semibold text-sm">{{ $order->gig_name }}</p>
                    <p class="text-gray-600 text-xs">{{ $order->client->username }}</p>
                </div>
                <div class="text-left">
                    <p class="font-bold text-green-600">${{ $order->price }}</p>
                    <p class="text-xs text-gray-500">{{ $order->created_at->format('M d') }}</p>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">لا توجد طلبات حالياً</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Clients -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold mb-4 flex items-center">
            <span class="ml-2">👤</span>
            عملاء جدد
        </h3>
        <div class="space-y-3">
            @forelse(\App\Models\Client::with('affiliate')->latest()->take(5)->get() as $client)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <div>
                    <p class="font-semibold text-sm">{{ $client->username }}</p>
                    <p class="text-gray-600 text-xs">{{ $client->email }}</p>
                </div>
                <div class="text-left">
                    <p class="text-xs text-purple-600">
                        {{ $client->affiliate ? $client->affiliate->username : 'مباشر' }}
                    </p>
                    <p class="text-xs text-gray-500">{{ $client->created_at->format('M d') }}</p>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">لا يوجد عملاء حالياً</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Status Overview -->
<div class="mt-8 bg-white rounded-lg shadow p-6">
    <h3 class="text-xl font-bold mb-4">نظرة عامة على الطلبات</h3>
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        @php
            $statuses = ['مقبول', 'تحت الإجراء', 'مكتمل 20%', 'مكتمل 50%', 'مكتمل'];
            $colors = ['bg-blue-500', 'bg-yellow-500', 'bg-orange-500', 'bg-green-400', 'bg-green-600'];
        @endphp
        
        @foreach($statuses as $index => $status)
        @php
            $count = \App\Models\Order::where('status', $status)->count();
            $percentage = \App\Models\Order::count() > 0 ? ($count / \App\Models\Order::count()) * 100 : 0;
        @endphp
        <div class="text-center">
            <div class="w-16 h-16 {{ $colors[$index] }} text-white rounded-full flex items-center justify-center mx-auto mb-2">
                <span class="text-xl font-bold">{{ $count }}</span>
            </div>
            <p class="text-sm font-semibold">{{ $status }}</p>
            <p class="text-xs text-gray-500">{{ number_format($percentage, 1) }}%</p>
        </div>
        @endforeach
    </div>
</div>
@endsection