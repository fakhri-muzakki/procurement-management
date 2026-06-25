<x-filament-panels::page.simple>
    {{-- <h1 class="text-slate-900 text-center text-3xl font-bold dark:text-slate-50">Sign in</h1> --}}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <div x-data="{ open: true }" x-show="open"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div
            class="
            relative w-full max-w-md
            rounded-2xl
            bg-white
            p-6
            shadow-xl

            dark:bg-neutral-900
        ">
            <button @click="open = false"
                class="
                absolute right-4 top-4
                text-gray-500
                hover:text-gray-800

                dark:hover:text-white
            ">
                ✕
            </button>

            <h2
                class="
                text-xl font-semibold
                text-gray-900
                dark:text-white
            ">
                Demo Accounts
            </h2>

            <p
                class="
                mt-2 text-sm
                text-gray-600
                dark:text-gray-400
            ">
                Use one of the following accounts to explore
                different procurement workflows based on role permissions.
            </p>

            <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-2">

                <div class="rounded-lg border border-gray-200 dark:border-neutral-800 p-3">
                    <p class="font-medium text-orange-500">Admin</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        admin@example.com
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 dark:border-neutral-800 p-3">
                    <p class="font-medium text-blue-500">Employee</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        employee@example.com
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 dark:border-neutral-800 p-3">
                    <p class="font-medium text-purple-500">Manager</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        manager@example.com
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 dark:border-neutral-800 p-3">
                    <p class="font-medium text-emerald-500">Finance</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        finance@example.com
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 dark:border-neutral-800 p-3">
                    <p class="font-medium text-pink-500">Purchasing</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        purchasing@example.com
                    </p>
                </div>

            </div>

            <div
                class="
                mt-4 rounded-lg
                bg-gray-100
                p-3 text-sm

                dark:bg-neutral-800
            ">
                <p class="font-medium text-gray-900 dark:text-white">
                    Password
                </p>

                <p class="text-gray-600 dark:text-gray-400">
                    password
                </p>
            </div>

            <button @click="open = false"
                class="
                mt-5 w-full
                rounded-lg
                bg-orange-500
                py-2.5

                text-sm
                font-medium
                text-white

                hover:bg-orange-600
            ">
                Continue to Demo
            </button>
        </div>
    </div>
    <form wire:submit="authenticate">
        {{ $this->form }}

        <x-filament::button type="submit" class="mt-4 w-full">
            Login
        </x-filament::button>
    </form>
</x-filament-panels::page.simple>
