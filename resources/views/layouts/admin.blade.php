<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>مسابقة المثقف الأول — لوحة الإدارة</title>
    @include('layouts._meta_og')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .print_hidden {
                display: none !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-slate-50 ramadan-pattern-light text-slate-800" x-data="{ mobileMenuOpen: false }">
    <div class="min-h-screen flex">
        <!-- Desktop Sidebar -->
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 bg-slate-900 ramadan-pattern-dark text-slate-100 border-l border-amber-500/20 print_hidden print:hidden">
            @include('layouts._admin_aside')
        </aside>

        <!-- Mobile Sidebar Backdrop -->
        <div
            x-cloak
            x-show="mobileMenuOpen"
            x-transition.opacity
            @click="mobileMenuOpen = false"
            class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-40 lg:hidden print:hidden"
        ></div>

        <!-- Mobile Slide-over Sidebar -->
        <aside
            x-cloak
            x-show="mobileMenuOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="fixed inset-y-0 right-0 w-72 bg-slate-900 ramadan-pattern-dark text-slate-100 z-50 flex flex-col shadow-2xl lg:hidden print:hidden"
        >
            @include('layouts._admin_aside')
        </aside>

        <!-- Main Column -->
        <div class="flex-1 flex flex-col min-w-0">
            @include('layouts.admin_navigation')

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                {{ $slot }}
            </main>

            <footer class="py-4 px-6 text-center text-xs text-slate-400 border-t border-slate-200/70 print_hidden print:hidden">
                🌙 رمضان مبارك • © {{ date('Y') }} مسابقة المثقف الأول — جميع الحقوق محفوظة
            </footer>
        </div>
    </div>
</body>

</html>
