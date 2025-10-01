<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center
                bg-gradient-to-br from-indigo-400 via-blue-300 to-purple-400
                dark:from-slate-900 dark:via-slate-800 dark:to-slate-900">

        <main class="w-full max-w-md
                     bg-white/80 dark:bg-slate-900/80
                     backdrop-blur-xl rounded-3xl shadow-2xl px-8 py-12 text-center">

            <!-- العنوان -->
            <h1 class="text-4xl font-extrabold text-gray-900 dark:text-gray-100 mb-4">
                📝 To-Do App
            </h1>

            <!-- الوصف -->
            <p class="text-gray-600 dark:text-gray-400 mb-10 text-lg">
                مرحباً بك! اختر طريقة الدخول للمتابعة 👇
            </p>

            <!-- الأزرار -->
            <div class="flex flex-col gap-5">
                <!-- زر تسجيل الدخول -->
                <a href="{{ route('login') }}"
                   class="w-full py-3 rounded-xl
                          bg-gradient-to-r from-blue-500 to-indigo-600
                          text-gray-900 dark:text-white font-semibold text-lg
                          shadow-lg hover:shadow-xl hover:scale-[1.03]
                          transition duration-300">
                    تسجيل الدخول
                </a>

                <!-- زر إنشاء حساب -->
                <a href="{{ route('register') }}"
                   class="w-full py-3 rounded-xl
                          bg-gradient-to-r from-purple-400 to-pink-500
                          text-gray-900 dark:text-white font-semibold text-lg
                          shadow-lg hover:shadow-xl hover:scale-[1.03]
                          transition duration-300">
                    إنشاء حساب
                </a>
            </div>

        </main>
    </div>
</x-guest-layout>
