@extends('layouts.app')

@section('title', 'جستجوی هتل')

@section('content')
<div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6 text-center">رزرو آنلاین هتل</h1>
    <form action="{{ route('hotels.search') }}" method="GET" class="space-y-4">
        <div>
            <label class="block text-gray-700">شهر مقصد</label>
            <select name="city_id" class="w-full border p-2 rounded" required>
                @foreach($cities as $city)
                    <option value="{{ $city['id'] }}">{{ $city['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700">تاریخ ورود (1403/01/01)</label>
                <input type="text" name="check_in" placeholder="1403/03/20" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block text-gray-700">تاریخ خروج</label>
                <input type="text" name="check_out" placeholder="1403/03/25" class="w-full border p-2 rounded" required>
            </div>
        </div>
        <div>
            <label class="block text-gray-700">تعداد بزرگسال</label>
            <input type="number" name="adults_count" value="1" min="1" class="w-full border p-2 rounded" required>
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded hover:bg-blue-700 transition">جستجو</button>
    </form>
</div>
@endsection
