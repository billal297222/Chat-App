<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h3 class="text-lg font-bold mb-4">Users</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($users as $user)
                <a href="{{ route('chat.index', $user->id) }}" class="p-4 border rounded shadow hover:bg-gray-50">
                    {{ $user->name }}
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>
