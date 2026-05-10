<?php

namespace App\Http\Controllers;

use App\Services\GrsService;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class HotelController extends Controller
{
    protected GrsService $grs;

    public function __construct(GrsService $grs)
    {
        $this->grs = $grs;
    }

    public function index()
    {
        try {
            $cities = $this->grs->getCities()['data'] ?? [];
        } catch (\Exception $e) {
            $cities = [];
        }
        return view('hotels.index', compact('cities'));
    }

    public function search(Request $request)
    {
        $params = $request->validate([
            'city_id' => 'required|integer',
            'check_in' => 'required|string',
            'check_out' => 'required|string',
            'adults_count' => 'required|integer|min:1',
        ]);

        // Convert Jalali to Gregorian if needed by API
        // GRS API expects yyyy-mm-dd (Gregorian)
        $params['check_in'] = Jalalian::fromFormat('Y/m/d', $params['check_in'])->toCarbon()->format('Y-m-d');
        $params['check_out'] = Jalalian::fromFormat('Y/m/d', $params['check_out'])->toCarbon()->format('Y-m-d');

        try {
            $suggestions = $this->grs->getSuggestion($params)['data'] ?? [];
        } catch (\Exception $e) {
            $suggestions = [];
        }

        return view('hotels.search_results', compact('suggestions', 'params'));
    }

    public function showRooms(Request $request, $propertyId)
    {
        $checkIn = $request->query('check_in');
        $checkOut = $request->query('check_out');

        try {
            $rooms = $this->grs->getAvailableRooms($propertyId, $checkIn, $checkOut)['data'] ?? [];
        } catch (\Exception $e) {
            $rooms = [];
        }

        return view('hotels.rooms', compact('rooms', 'propertyId', 'checkIn', 'checkOut'));
    }
}
