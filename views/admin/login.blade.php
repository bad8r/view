<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دخول الإدارة</title>
</head>
<body style="margin:0 !important; padding:0 !important; font-family:'Tahoma', sans-serif !important; background:linear-gradient(135deg,#0B192C,#1e3a8a,#fbbf24) !important; height:100vh !important; display:flex !important; align-items:center !important; justify-content:center !important;">

    <div style="background:#fff !important; padding:40px !important; border-radius:16px !important; box-shadow:0 10px 30px rgba(0,0,0,0.25) !important; width:100% !important; max-width:400px !important; text-align:center !important;">
        
        <h2 style="font-size:26px !important; font-weight:bold !important; color:#0B192C !important; margin-bottom:30px !important; letter-spacing:1px !important;">
            دخول الإدارة
        </h2>
        
        @if(session('error'))
            <div style="background:#fee2e2 !important; border:1px solid #f87171 !important; color:#b91c1c !important; padding:12px 15px !important; border-radius:10px !important; margin-bottom:20px !important; font-size:14px !important; text-align:right !important;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="/admin/login" style="margin:0 !important;">
            @csrf
            <div style="margin-bottom:22px !important; text-align:right !important;">
                <label style="display:block !important; color:#374151 !important; font-size:14px !important; font-weight:bold !important; margin-bottom:8px !important;">اسم المستخدم</label>
                <input type="text" name="username" required 
                       style="width:100% !important; padding:12px !important; border:1px solid #d1d5db !important; border-radius:10px !important; font-size:15px !important; outline:none !important; transition:0.3s !important; box-sizing:border-box !important;" 
                       onfocus="this.style.borderColor='#1e3a8a'">
            </div>
            
            <div style="margin-bottom:28px !important; text-align:right !important;">
                <label style="display:block !important; color:#374151 !important; font-size:14px !important; font-weight:bold !important; margin-bottom:8px !important;">كلمة المرور</label>
                <input type="password" name="password" required 
                       style="width:100% !important; padding:12px !important; border:1px solid #d1d5db !important; border-radius:10px !important; font-size:15px !important; outline:none !important; transition:0.3s !important; box-sizing:border-box !important;" 
                       onfocus="this.style.borderColor='#1e3a8a'">
            </div>
            
            <button type="submit" 
                    style="width:100% !important; background:#1e3a8a !important; color:#fff !important; font-weight:bold !important; font-size:16px !important; padding:14px !important; border:none !important; border-radius:10px !important; cursor:pointer !important; transition:0.3s !important; letter-spacing:0.5px !important;"
                    onmouseover="this.style.background='#0B192C'" 
                    onmouseout="this.style.background='#1e3a8a'">
                دخول
            </button>
        </form>
    </div>

</body>
</html>
