<x-guest-layout>
    <div class="max-w-md mx-auto mt-10 bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
            Trello-like
        </h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
            Accedi oppure registrati per usare le tue bacheche.
        </p>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('login') }}"
               class="flex-1 inline-flex justify-center items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="flex-1 inline-flex justify-center items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-800 dark:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700">
                Register
            </a>
        </div>
    </div>
</x-guest-layout>
