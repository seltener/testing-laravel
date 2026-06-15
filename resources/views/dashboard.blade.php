<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard - {{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] p-6">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-2xl font-bold">Dashboard</h1>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ auth()->user()->name }}</span>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="text-sm text-[#f53003] dark:text-[#FF4433] hover:underline">Log out</button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                <div class="p-6 bg-white dark:bg-[#161615] rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Total Users</p>
                    <p class="text-3xl font-bold mt-1">{{ $totalUsers }}</p>
                </div>
                <div class="p-6 bg-white dark:bg-[#161615] rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Laravel Version</p>
                    <p class="text-3xl font-bold mt-1">{{ app()->version() }}</p>
                </div>
                <div class="p-6 bg-white dark:bg-[#161615] rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Database Driver</p>
                    <p class="text-3xl font-bold mt-1">{{ \Illuminate\Support\Facades\DB::connection()->getDriverName() }}</p>
                </div>
            </div>

            <div class="bg-white dark:bg-[#161615] rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
                <div class="p-6 border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <h2 class="font-semibold">Recent Registrations</h2>
                </div>
                <div class="p-6">
                    @if ($recentUsers->count())
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-[#706f6c] dark:text-[#A1A09A]">
                                    <th class="pb-3 font-medium">Name</th>
                                    <th class="pb-3 font-medium">Email</th>
                                    <th class="pb-3 font-medium">Registered</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentUsers as $user)
                                    <tr class="border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                                        <td class="py-3">{{ $user->name }}</td>
                                        <td class="py-3 text-[#706f6c] dark:text-[#A1A09A]">{{ $user->email ?? '—' }}</td>
                                        <td class="py-3 text-[#706f6c] dark:text-[#A1A09A]">{{ $user->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-[#706f6c] dark:text-[#A1A09A]">No users yet. Be the first to register!</p>
                    @endif
                </div>
            </div>
        </div>
    </body>
</html>
