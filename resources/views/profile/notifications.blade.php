<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notifications') }}
            </h2>
            @if(Auth::user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.markAllAsRead') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">Mark all as read</button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="divide-y divide-gray-100">
                    @forelse ($notifications as $notification)
                        <div class="p-6 {{ $notification->read_at ? 'bg-white' : 'bg-indigo-50/30' }} transition">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <p class="text-sm {{ $notification->read_at ? 'text-gray-600' : 'text-gray-900 font-bold' }}">
                                        {{ $notification->data['message'] }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                @if(!$notification->read_at)
                                    <a href="{{ route('notifications.read', $notification->id) }}" class="ml-4 text-xs font-bold text-indigo-600 hover:underline">View Detail</a>
                                @elseif(isset($notification->data['url']))
                                    <a href="{{ $notification->data['url'] }}" class="ml-4 text-xs font-medium text-gray-400 hover:text-gray-600 underline">View Again</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center text-gray-500">
                            No notifications yet.
                        </div>
                    @endforelse
                </div>
                <div class="p-6 border-t border-gray-100">
                    {{ $notifications->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
