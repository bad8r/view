<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة العملاء - المسوق</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100 font-arabic">

    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-purple-700 to-purple-500 text-white shadow-md p-4">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
            <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-reverse md:space-x-6 font-semibold">
                <a href="{{ route('affiliate.dashboard') }}" class="hover:text-yellow-200 transition">الرئيسية</a>
                <a href="{{ route('affiliate.clients') }}" class="text-yellow-300 border-b-2 border-yellow-300">عملائي</a>
                <a href="{{ route('affiliate.orders') }}" class="hover:text-yellow-200 transition">الطلبات</a>
            </div>
            <form method="POST" action="{{ route('affiliate.logout') }}" class="inline w-full md:w-auto">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 px-5 py-2 rounded-lg shadow transition w-full md:w-auto">
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mx-auto mt-10 px-4">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            
            <!-- Header -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 space-y-4 md:space-y-0">
                <h2 class="text-3xl font-bold text-gray-800">إدارة العملاء</h2>
                <button onclick="openAddModal()" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-5 py-2 rounded-lg shadow transition w-full md:w-auto">
                    + إضافة عميل جديد
                </button>
            </div>

            <!-- Clients Table -->
            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="w-full text-sm text-gray-700">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-right">اسم المستخدم</th>
                            <th class="px-4 py-3 text-right">البريد الإلكتروني</th>
                            <th class="px-4 py-3 text-right hidden md:table-cell">الهاتف</th>
                            <th class="px-4 py-3 text-right">عدد الطلبات</th>
                            <th class="px-4 py-3 text-right">تاريخ التسجيل</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clients as $client)
                        <tr class="border-t hover:bg-gray-50 transition">
                            <td class="px-4 py-3">{{ $client->username }}</td>
                            <td class="px-4 py-3">{{ $client->email }}</td>
                            <td class="px-4 py-3 hidden md:table-cell">{{ $client->phone }}</td>
                            <td class="px-4 py-3">{{ $client->orders->count() }}</td>
                            <td class="px-4 py-3">{{ $client->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-gray-500 font-medium">
                                🚀 لا يوجد عملاء حالياً. ابدأ بإضافة أول عميل لك!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Summary Stats -->
            @if($clients->count() > 0)
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-blue-50 p-6 rounded-xl text-center shadow">
                    <h4 class="font-semibold text-blue-800">إجمالي العملاء</h4>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $clients->count() }}</p>
                </div>
                <div class="bg-green-50 p-6 rounded-xl text-center shadow">
                    <h4 class="font-semibold text-green-800">إجمالي الطلبات</h4>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $clients->sum(fn($c) => $c->orders->count()) }}</p>
                </div>
                <div class="bg-purple-50 p-6 rounded-xl text-center shadow">
                    <h4 class="font-semibold text-purple-800">العملاء النشطون</h4>
                    <p class="text-3xl font-bold text-purple-600 mt-2">{{ $clients->filter(fn($c) => $c->orders->count() > 0)->count() }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Add Client Modal -->
    <div id="clientModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white p-6 rounded-2xl w-full max-w-md shadow-xl transform transition-all scale-95">
            <h3 class="text-xl font-bold mb-4 text-gray-800">إضافة عميل جديد</h3>
            <form id="clientForm">
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">اسم المستخدم</label>
                    <input type="text" id="username" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">كلمة المرور</label>
                    <input type="password" id="password" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">البريد الإلكتروني</label>
                    <input type="email" id="email" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2">رقم الهاتف</label>
                    <input type="text" id="phone" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div class="flex justify-end space-x-2 space-x-reverse">
                    <button type="button" onclick="closeModal()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">إلغاء</button>
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-lg transition">إضافة العميل</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function openAddModal() {
            document.getElementById('clientForm').reset();
            document.getElementById('clientModal').classList.remove('hidden');
            document.getElementById('clientModal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('clientModal').classList.add('hidden');
            document.getElementById('clientModal').classList.remove('flex');
        }

        document.getElementById('clientForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                username: document.getElementById('username').value,
                password: document.getElementById('password').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value
            };
            
            fetch('/affiliate/clients', {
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
                    alert('⚠️ حدث خطأ أثناء إضافة العميل');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('⚠️ حدث خطأ أثناء إضافة العميل');
            });
        });
    </script>
</body>
</html>
