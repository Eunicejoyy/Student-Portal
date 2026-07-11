<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Dashboard') }}
                </h2>
                <p class="text-sm text-gray-500">Manage students, view activity, and access portal tools.</p>
            </div>
            <a href="{{ route('students.index') }}" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                View Students
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-lg bg-blue-500 p-6 text-white shadow">
                    <h2 class="text-2xl font-semibold">Students</h2>
                    <p class="mt-2 text-4xl font-bold">{{ \App\Models\Student::count() }}</p>
                </div>

                <div class="rounded-lg bg-green-500 p-6 text-white shadow">
                    <h2 class="text-2xl font-semibold">Welcome</h2>
                    <p class="mt-2 text-lg">{{ Auth::user()->name }}</p>
                    <p class="mt-1 text-sm">Role: {{ Auth::user()->role }}</p>
                </div>

                <div class="rounded-lg bg-purple-500 p-6 text-white shadow">
                    <h2 class="text-2xl font-semibold">Portal Status</h2>
                    <p class="mt-2 text-lg">Online</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
