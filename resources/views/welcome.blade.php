<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procurement Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        (() => {
            const theme = localStorage.getItem('theme') || 'system';

            const applyTheme = (theme) => {
                const html = document.documentElement;

                if (theme === 'system') {
                    html.classList.toggle(
                        'dark',
                        window.matchMedia('(prefers-color-scheme: dark)').matches
                    );
                } else {
                    html.classList.toggle('dark', theme === 'dark');
                }
            };

            applyTheme(theme);

            window.matchMedia('(prefers-color-scheme: dark)')
                .addEventListener('change', () => {
                    if ((localStorage.getItem('theme') || 'system') === 'system') {
                        applyTheme('system');
                    }
                });

            window.applyTheme = applyTheme;
        })();
    </script>
</head>

<body
    class="
        bg-white text-zinc-900
        dark:bg-[#0a0a0a] dark:text-white
        transition-colors duration-300
    ">
    {{-- Background Blur --}}
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div
            class="
                absolute top-0 left-1/2 h-[500px] w-[500px]
                -translate-x-1/2 rounded-full
                bg-orange-500/20 blur-3xl
            ">
        </div>

        <div
            class="
                absolute bottom-0 right-0 h-[400px] w-[400px]
                rounded-full bg-orange-500/10 blur-3xl
            ">
        </div>
    </div>

    {{-- Navbar --}}
    <header
        class="
            sticky top-0 z-50
            border-b border-zinc-200
            dark:border-zinc-800

            bg-white/80
            dark:bg-[#0a0a0a]/80

            backdrop-blur
        ">
        <div
            class="
                mx-auto flex max-w-7xl
                items-center justify-between
                px-6 py-4
            ">
            <div class="flex items-center gap-3">
                <div
                    class="
                        h-10 w-10 rounded-xl
                        bg-orange-500
                    ">
                </div>

                <div>
                    <h1 class="font-bold text-lg">
                        Procurement Manage
                    </h1>

                    <p
                        class="
                            text-xs
                            text-zinc-500
                            dark:text-zinc-400
                        ">
                        Procurement Platform
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                {{-- Theme Toggle --}}
                <div class="relative">
                    <button id="theme-toggle"
                        class="
                            rounded-xl
                            border border-zinc-300
                            dark:border-zinc-700

                            px-4 py-2
                            text-sm
                        ">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                        </svg>

                    </button>

                    <div id="theme-menu"
                        class="
                            hidden
                            absolute right-0 mt-2
                            w-44 overflow-hidden

                            rounded-2xl

                            border border-zinc-200
                            dark:border-zinc-800

                            bg-white
                            dark:bg-zinc-900

                            shadow-xl
                        ">
                        <button data-theme="light"
                            class="
                                block w-full px-4 py-3 text-left
                                hover:bg-zinc-100
                                dark:hover:bg-zinc-800
                            ">
                            ☀️ Light
                        </button>

                        <button data-theme="dark"
                            class="
                                block w-full px-4 py-3 text-left
                                hover:bg-zinc-100
                                dark:hover:bg-zinc-800
                            ">
                            🌙 Dark
                        </button>

                        <button data-theme="system"
                            class="
                                block w-full px-4 py-3 text-left
                                hover:bg-zinc-100
                                dark:hover:bg-zinc-800
                            ">
                            💻 System
                        </button>
                    </div>
                </div>

                <a href="/dashboard"
                    class="
                        rounded-xl
                        bg-orange-500
                        px-5 py-2

                        font-medium
                        text-white

                        hover:bg-orange-600
                    ">
                    Dashboard
                </a>
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="
            mx-auto max-w-7xl
            px-6 py-28
        ">
        <div class="max-w-4xl">
            <span
                class="
                    rounded-full
                    border border-orange-500/20
                    bg-orange-500/10

                    px-4 py-2
                    text-sm

                    text-orange-500
                ">
                Modern Procurement Management
            </span>

            <h1
                class="
                    mt-8
                    text-5xl font-bold
                    tracking-tight

                    md:text-7xl
                ">
                Streamline Procurement Workflow
            </h1>

            <p
                class="
                    mt-8 max-w-3xl
                    text-lg leading-8

                    text-zinc-600
                    dark:text-zinc-400
                ">
                Procurement Management helps organizations manage
                purchase requests, approval workflows,
                vendor relationships, purchase orders,
                and goods receipt processes from a
                centralized platform.
            </p>

            <div class="mt-10 flex gap-4">
                <a href="/dashboard"
                    class="
                        rounded-xl
                        bg-orange-500
                        px-6 py-3

                        text-white
                        font-medium

                        hover:bg-orange-600
                    ">
                    Open Dashboard
                </a>

                <a href="#features"
                    class="
                        rounded-xl

                        border border-zinc-300
                        dark:border-zinc-700

                        px-6 py-3
                    ">
                    Explore Features
                </a>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="
            mx-auto max-w-7xl
            px-6 py-20
        ">
        <h2 class="
                mb-12 text-center
                text-4xl font-bold
            ">
            Core Features
        </h2>

        <div
            class="
                grid gap-6
                md:grid-cols-2
                lg:grid-cols-3
            ">
            @foreach ([
        'Purchase Requests' => 'Create and manage procurement requests.',
        'Approval Workflow' => 'Manager, finance and purchasing approvals.',
        'Vendor Management' => 'Manage vendor information centrally.',
        'Purchase Orders' => 'Generate purchase orders for approved requests.',
        'Goods Receipt' => 'Track incoming goods and deliveries.',
        'Analytics Dashboard' => 'Monitor procurement performance.',
    ] as $title => $description)
                <div
                    class="
                        rounded-3xl
                        border border-zinc-200
                        dark:border-zinc-800

                        bg-white
                        dark:bg-zinc-900/50

                        p-8
                    ">
                    <h3 class="font-semibold text-xl">
                        {{ $title }}
                    </h3>

                    <p
                        class="
                            mt-4
                            text-zinc-600
                            dark:text-zinc-400
                        ">
                        {{ $description }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Workflow --}}
    <section class="
            mx-auto max-w-7xl
            px-6 py-20
        ">
        <h2 class="
                mb-12 text-center
                text-4xl font-bold
            ">
            Procurement Workflow
        </h2>

        <div class="
                grid gap-4
                md:grid-cols-7
            ">
            @foreach (['Purchase Request', 'Manager Approval', 'Finance Approval', 'Purchasing Review', 'Purchase Order', 'Goods Receipt', 'Completed'] as $step)
                <div
                    class="
                        rounded-2xl
                        border border-zinc-200
                        dark:border-zinc-800

                        bg-white
                        dark:bg-zinc-900/50

                        p-6 text-center
                    ">
                    {{ $step }}
                </div>
            @endforeach
        </div>
    </section>

    {{-- Roles --}}
    <section class="
            mx-auto max-w-7xl
            px-6 py-20
        ">
        <h2 class="
                mb-12 text-center
                text-4xl font-bold
            ">
            Role Based Access
        </h2>

        <div class="
                grid gap-6
                md:grid-cols-5
            ">
            @foreach ([
        'Employee' => 'Create Purchase Requests',
        'Manager' => 'Approve Requests',
        'Finance' => 'Budget Verification',
        'Purchasing' => 'Vendor & PO Management',
        'Admin' => 'System Administration',
    ] as $role => $description)
                <div
                    class="
                        rounded-2xl
                        border border-zinc-200
                        dark:border-zinc-800

                        bg-white
                        dark:bg-zinc-900/50

                        p-6
                    ">
                    <h3 class="font-semibold">
                        {{ $role }}
                    </h3>

                    <p
                        class="
                            mt-2 text-sm
                            text-zinc-600
                            dark:text-zinc-400
                        ">
                        {{ $description }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Footer --}}
    <footer class="
            border-t border-zinc-200
            dark:border-zinc-800
        ">
        <div class="
                mx-auto max-w-7xl
                px-6 py-8
            ">
            <p class="
                    text-center text-sm
                    text-zinc-500
                ">
                Procurement Management • Laravel 12 • Filament 4 • PostgreSQL
            </p>
        </div>
    </footer>

    <script>
        const toggle =
            document.getElementById('theme-toggle');

        const menu =
            document.getElementById('theme-menu');

        toggle.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

        document
            .querySelectorAll('[data-theme]')
            .forEach((button) => {
                button.addEventListener('click', () => {
                    const theme =
                        button.dataset.theme;

                    localStorage.setItem(
                        'theme',
                        theme
                    );

                    window.applyTheme(theme);

                    menu.classList.add('hidden');
                });
            });

        document.addEventListener('click', (e) => {
            if (
                !toggle.contains(e.target) &&
                !menu.contains(e.target)
            ) {
                menu.classList.add('hidden');
            }
        });
    </script>

</body>

</html>
