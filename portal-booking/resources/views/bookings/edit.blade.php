<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Booking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block">User ID</label>
                            <input type="number" name="user_id" value="{{ $booking->user_id }}" class="w-full border rounded" required>
                        </div>

                        <div class="mb-4">
                            <label class="block">Room ID</label>
                            <input type="number" name="room_id" value="{{ $booking->room_id }}" class="w-full border rounded" required>
                        </div>

                        <div class="mb-4">
                            <label class="block">Title</label>
                            <input type="text" name="title" value="{{ $booking->title }}" class="w-full border rounded" required>
                        </div>

                        <div class="mb-4">
                            <label class="block">Start Time</label>
                            <input type="datetime-local" name="start_time" value="{{ \Carbon\Carbon::parse($booking->start_time)->format('Y-m-d\TH:i') }}" class="w-full border rounded" required>
                        </div>

                        <div class="mb-4">
                            <label class="block">End Time</label>
                            <input type="datetime-local" name="end_time" value="{{ \Carbon\Carbon::parse($booking->end_time)->format('Y-m-d\TH:i') }}" class="w-full border rounded" required>
                        </div>

                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
