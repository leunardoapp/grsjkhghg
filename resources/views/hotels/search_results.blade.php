@extends('layouts.app')

@section('title', 'نتایج جستجو')

@section('content')
<h1 class="text-2xl font-bold mb-6">نتایج جستجو برای هتل‌ها</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($suggestions as $hotel)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <img src="{{ $hotel['image'] ?? 'https://via.placeholder.com/400x250' }}" alt="{{ $hotel['name'] }}" class="w-full h-48 object-cover">
            <div class="p-4">
                <h2 class="text-xl font-bold mb-2">{{ $hotel['name'] }}</h2>
                <p class="text-gray-600 mb-4">{{ $hotel['address'] ?? '' }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-blue-600 font-bold">{{ number_format($hotel['min_price'] ?? 0) }} ریال</span>
                    <a href="{{ route('hotels.rooms', ['propertyId' => $hotel['id'], 'check_in' => $params['check_in'], 'check_out' => $params['check_out']]) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">مشاهده اتاق‌ها</a>
                </div>
            </div>
        </div>
    @empty
        <p class="col-span-full text-center text-gray-600">متاسفانه هتلی پیدا نشد.</p>
    @endforelse
</div>
@endsection
