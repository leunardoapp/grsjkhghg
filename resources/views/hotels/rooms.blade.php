@extends('layouts.app')

@section('title', 'انتخاب اتاق')

@section('content')
<h1 class="text-2xl font-bold mb-6">اتاق‌های موجود</h1>

<div class="space-y-4">
    @forelse($rooms as $room)
        <div class="bg-white p-4 rounded-lg shadow-md flex justify-between items-center">
            <div>
                <h2 class="text-lg font-bold">{{ $room['name'] }}</h2>
                <p class="text-gray-600">{{ $room['description'] ?? '' }}</p>
            </div>
            <div class="text-left">
                <div class="text-xl font-bold text-blue-600 mb-2">{{ number_format($room['price'] ?? 0) }} ریال</div>
                <form action="{{ route('booking.reserve') }}" method="POST">
                    @csrf
                    <input type="hidden" name="property_id" value="{{ $propertyId }}">
                    <input type="hidden" name="room_type_id" value="{{ $room['id'] }}">
                    <input type="hidden" name="check_in" value="{{ $checkIn }}">
                    <input type="hidden" name="check_out" value="{{ $checkOut }}">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">رزرو موقت و پرداخت</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-center text-gray-600">اتاقی یافت نشد.</p>
    @endforelse
</div>
@endsection
