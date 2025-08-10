<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>تسجيل الدخول - متجرنا</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen font-sans">

  <div class="bg-white p-10 rounded-lg shadow-lg w-full max-w-md">
    <h1 class="text-3xl font-bold text-center mb-8 text-indigo-700">تسجيل الدخول</h1>

    <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
      @csrf
      <div>
        <label for="email" class="block mb-2 font-semibold">البريد الإلكتروني</label>
        <input type="email" name="email" id="email" required
          class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" />
      </div>

      <div>
        <label for="password" class="block mb-2 font-semibold">كلمة المرور</label>
        <input type="password" name="password" id="password" required
          class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" />
      </div>

      <div class="flex items-center justify-between">
        <label class="flex items-center gap-2">
          <input type="checkbox" name="remember" class="form-checkbox h-4 w-4 text-indigo-600" />
          <span>تذكرني</span>
        </label>
        <a href="#" class="text-indigo-600 hover:underline text-sm">نسيت كلمة المرور؟</a>
      </div>

      <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded font-semibold hover:bg-indigo-700 transition">
        تسجيل الدخول
      </button>
    </form>
  </div>

</body>
</html>
