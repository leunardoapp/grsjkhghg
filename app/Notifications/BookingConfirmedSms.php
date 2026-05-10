<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Kavenegar\KavenegarApi;
use App\Services\SettingService;

class BookingConfirmedSms extends Notification
{
    use Queueable;

    protected Booking $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable): array
    {
        return [KavenegarChannel::class];
    }
}

class KavenegarChannel
{
    public function send($notifiable, Notification $notification)
    {
        $apiKey = SettingService::get('kavenegar_api_key');
        if (!$apiKey) return;

        try {
            $api = new KavenegarApi($apiKey);
            $receptor = $notifiable->mobile;
            $message = "رزرو شما با کد پیگیری {$notification->booking->confirmation_code} تایید شد.";
            $api->Send("10008663", $receptor, $message);
        } catch (\Exception $e) {
            // Log error
        }
    }
}
