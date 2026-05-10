<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class GrsService
{
    protected string $baseUrl;
    protected ?string $clientToken;

    public function __construct()
    {
        $this->baseUrl = SettingService::get('grs_host_url', config('services.grs.host_url', 'https://api.eghamat24.com'));
        $this->clientToken = SettingService::get('grs_client_token', config('services.grs.client_token'));
    }

    protected function request()
    {
        return Http::withHeaders([
            'Client-Token' => $this->clientToken ?? '',
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->baseUrl($this->baseUrl);
    }

    public function getCities()
    {
        $response = $this->request()->get('/v1/cities');
        return $response->json();
    }

    public function getProperties(array $filters = [])
    {
        $response = $this->request()->get('/v1/properties', $filters);
        return $response->json();
    }

    public function getSuggestion(array $params)
    {
        // params: city_id, check_in, check_out, adults_count, etc.
        $response = $this->request()->get('/v1/suggestion', $params);
        return $response->json();
    }

    public function getAvailableRooms(int $propertyId, string $checkIn, string $checkOut)
    {
        $response = $this->request()->get('/v1/available-rooms', [
            'property_id' => $propertyId,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
        ]);
        return $response->json();
    }

    public function reserve(array $data)
    {
        $response = $this->request()->post('/v1/reserve', $data);
        return $response->json();
    }

    public function book(string $confirmationCode)
    {
        $response = $this->request()->post('/v1/book', [
            'confirmation_code' => $confirmationCode
        ]);
        return $response->json();
    }

    public function cancel(string $confirmationCode)
    {
        $response = $this->request()->post('/v1/cancel', [
            'confirmation_code' => $confirmationCode
        ]);
        return $response->json();
    }

    public function getReserveDetails(string $confirmationCode)
    {
        $response = $this->request()->get('/v1/reserve-details', [
            'confirmation_code' => $confirmationCode
        ]);
        return $response->json();
    }
}
