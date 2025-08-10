<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>متجرنا المريس الإلكتروني - الأفضل للتسوق</title>
  <!-- TailwindCSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- أيقونات Feather Icons -->
  <script src="https://unpkg.com/feather-icons"></script>
  <style>
    .icon-spin { animation: spin 5s linear infinite; }
    .icon-bounce { animation: bounce 2.5s ease-in-out infinite; }
    .icon-pulse { animation: pulse 3s ease-in-out infinite; }
    @keyframes spin { 0% { transform: rotate(0deg);} 100% { transform: rotate(360deg);} }
    @keyframes bounce { 0%, 100% { transform: translateY(0);} 50% { transform: translateY(-12px);} }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.6; } }
    .text-shadow { text-shadow: 0 0 5px rgba(0,0,0,0.6); }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-thumb { background-color: #4f46e5; border-radius: 3px; }
  </style>
</head>
<body class="bg-gray-50 font-sans text-gray-900">

  <!-- ناف بار (بدون زر تسجيل الدخول) -->
  <nav id="navbar" class="fixed w-full top-0 z-50 transition-colors duration-500 bg-transparent">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <a href="#" class="text-indigo-600 font-bold text-2xl tracking-wide">متجر المريسي</a>
      <!-- تم حذف زر تسجيل الدخول -->
    </div>
  </nav>

  <main class="pt-24">

    <!-- الهيرو -->
    <section class="relative bg-gradient-to-r from-indigo-600 via-sky-600 to-indigo-700 text-white min-h-[600px] flex flex-col justify-center items-center text-center px-6 overflow-hidden">
      <h1 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight text-shadow">
        اكتشف الأفضل في عالم التسوق،<br/>
        منتجات عالية الجودة توصل إلى باب منزلك بكل سهولة وأمان<br/>
        لا تفوت عروضنا وأسعارنا المميزة
      </h1>
      <p class="max-w-3xl text-lg md:text-xl font-light mb-10 text-shadow">
        تسوق الآن من أفضل المنتجات مع خدمة توصيل سريعة وآمنة
      </p>

      <!-- زر واحد فقط → للداشبورد -->
      <a href="{{ route('dashboard') }}"
         class="inline-flex items-center justify-center bg-white text-indigo-700 font-extrabold px-10 py-3.5 rounded-xl shadow-xl ring-2 ring-white/30 hover:shadow-2xl transition transform hover:-translate-y-1">
        ابدأ الآن
        <svg class="ms-2" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M5 12h14M13 5l7 7-7 7" stroke="#1e3a8a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>

      <!-- زخارف متحركة -->
      <svg xmlns="http://www.w3.org/2000/svg" class="absolute top-12 left-8 w-20 h-20 text-white opacity-20 icon-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <circle cx="12" cy="12" r="10" stroke-width="2" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
      </svg>
      <svg xmlns="http://www.w3.org/2000/svg" class="absolute bottom-20 right-10 w-24 h-24 text-white opacity-15 icon-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-width="2" stroke-linejoin="round" stroke-linecap="round" d="M13 16h-1v-4h-1m1-4h.01M12 19a7 7 0 100-14 7 7 0 000 14z"/>
      </svg>
      <svg xmlns="http://www.w3.org/2000/svg" class="absolute top-40 right-24 w-16 h-16 text-white opacity-20 icon-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-width="2" stroke-linejoin="round" stroke-linecap="round" d="M5 13l4 4L19 7"/>
      </svg>
    </section>

    <!-- من نحن -->
    <section id="about" class="max-w-5xl mx-auto my-20 px-6 text-center">
      <h2 class="text-4xl font-extrabold mb-6 text-indigo-700">من نحن</h2>
      <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mx-auto">
        نحن متجر إلكتروني رائد ملتزم بتوفير أفضل المنتجات والخدمات لتجربة تسوق فريدة تلبي حاجات عملائنا بكل احترافية وراحة.
      </p>
      <div class="flex justify-center gap-12 mt-10">
        <div class="flex flex-col items-center max-w-xs">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-indigo-600 icon-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1م1-4h.01M12 19a7 7 0 100-14 7 7 0 000 14z"/>
          </svg>
          <p class="mt-3 font-semibold text-indigo-700">توفير جودة عالية</p>
        </div>
        <div class="flex flex-col items-center max-w-xs">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-indigo-600 icon-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
          </svg>
          <p class="mt-3 font-semibold text-indigo-700">خدمة عملاء متميزة</p>
        </div>
        <div class="flex flex-col items-center max-w-xs">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-indigo-600 icon-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
          </svg>
          <p class="mt-3 font-semibold text-indigo-700">توصيل سريع وآمن</p>
        </div>
      </div>
    </section>

    <!-- ميزات المتجر -->
    <section id="features" class="bg-white py-20 px-6">
      <div class="max-w-7xl mx-auto text-center mb-16">
        <h2 class="text-4xl font-extrabold mb-4 text-indigo-700">ميزات المتجر</h2>
        <p class="text-gray-600 max-w-4xl mx-auto text-lg">
          نضمن لك تجربة تسوق سهلة، موثوقة، ومريحة مع مجموعة واسعة من الميزات التي تلبي كافة احتياجاتك.
        </p>
      </div>
      <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 text-center">
        <div class="p-8 rounded-xl shadow-lg hover:shadow-xl transition cursor-default">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 text-indigo-600 mx-auto mb-6 icon-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <circle cx="12" cy="12" r="10" stroke-width="2"/>
            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" />
          </svg>
          <h3 class="text-2xl font-semibold mb-2">توصيل سريع</h3>
          <p class="text-gray-600 max-w-md mx-auto">نوفر توصيل خلال 24 ساعة مع تتبع مباشر لطلبك.</p>
        </div>
        <div class="p-8 rounded-xl shadow-lg hover:shadow-xl transition cursor-default">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 text-indigo-600 mx-auto mb-6 icon-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-width="2" stroke-linejoin="round" stroke-linecap="round" d="M5 13l4 4L19 7" />
          </svg>
          <h3 class="text-2xl font-semibold mb-2">منتجات أصلية</h3>
          <p class="text-gray-600 max-w-md mx-auto">جميع المنتجات مضمونة وأصلية من العلامات التجارية العالمية.</p>
        </div>
        <div class="p-8 rounded-xl shadow-lg hover:shadow-xl transition cursor-default">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 text-indigo-600 mx-auto mb-6 icon-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-width="2" stroke-linejoin="round" stroke-linecap="round" d="M12 4v16m8-8H4" />
          </svg>
          <h3 class="text-2xl font-semibold mb-2">دعم متواصل</h3>
          <p class="text-gray-600 max-w-md mx-auto">فريق دعم يعمل 24/7 لمساعدتك في أي استفسار أو مشكلة.</p>
        </div>
      </div>
    </section>

    <!-- تم حذف: المنتجات المميزة + آراء العملاء -->

  </main>

  <!-- الفوتر -->
  <footer class="bg-indigo-900 text-indigo-200 py-10 mt-20">
    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6 md:gap-0">
      <div class="text-center md:text-left text-sm md:text-base">&copy; 2025 متجرنا. كل الحقوق محفوظة.</div>
      <div class="flex gap-8 text-xl">
        <a href="#" aria-label="فيسبوك" class="hover:text-white transition">
          <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-7 h-7">
            <path d="M22 12c0-5.522-4.477-10-10-10S2 6.478 2 12c0 4.991 3.657 9.128 8.438 9.879v-6.987H7.898v-2.892h2.54v-2.205c0-2.507 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.466h-1.26c-1.243 0-1.63.772-1.63 1.562v1.872h2.773l-.443 2.892h-2.33v6.987C18.343 21.127 22 16.99 22 12z"/>
          </svg>
        </a>
        <a href="#" aria-label="تويتر" class="hover:text-white transition">
          <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-7 h-7">
            <path d="M23 3a10.9 10.9 0 01-3.14.86 4.48 4.48 0 00-7.86 4.1A12.94 12.94 0 013 4.79a4.48 4.48 0 001.39 6 4.41 4.41 0 01-2.03-.56v.06a4.48 4.48 0 003.6 4.4 4.52 4.52 0 01-2.02.08 4.48 4.48 0 004.18 3.12 9 9 0 01-5.6 1.93A9.32 9.32 0 012 19.54a12.84 12.84 0 006.95 2.03c8.34 0 12.91-6.91 12.91-12.91 0-.2 0-.39-.01-.58A9.18 9.18 0 0023 3z"/>
          </svg>
        </a>
        <a href="#" aria-label="إنستغرام" class="hover:text-white transition">
          <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-7 h-7">
            <path d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zm8.5 2a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm-3 2a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"/>
          </svg>
        </a>
      </div>
    </div>
  </footer>

  <script>
    feather.replace();
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      if(window.scrollY > 80){
        navbar.classList.add('bg-white','shadow-md');
        navbar.classList.remove('bg-transparent');
      } else {
        navbar.classList.remove('bg-white','shadow-md');
        navbar.classList.add('bg-transparent');
      }
    });
  </script>

</body>
</html>
