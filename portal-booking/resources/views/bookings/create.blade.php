<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Booking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('bookings.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block">User ID</label>
                            <input type="number" name="user_id" class="w-full border rounded" required>
                        </div>

                        <div class="mb-4">
                            <label class="block">Room</label>
                            <select name="room_id" class="w-full border rounded" required>
                                <option value="">Pilih Ruangan</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room['id'] }}">{{ $room['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block">Title</label>
                            <input type="text" name="title" class="w-full border rounded" required>
                        </div>

                        <div class="mb-4">
                            <label class="block">Start Time</label>
                            <input type="datetime-local" name="start_time" class="w-full border rounded" required>
                        </div>

                        <div class="mb-4">
                            <label class="block">End Time</label>
                            <input type="datetime-local" name="end_time" class="w-full border rounded" required>
                        </div>

                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
