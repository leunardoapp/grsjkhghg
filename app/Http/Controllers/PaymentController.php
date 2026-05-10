<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Transaction;
use App\Services\GrsService;
use App\Services\SettingService;
use App\Notifications\BookingConfirmedSms;
use Illuminate\Http\Request;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;
use Exception;

class PaymentController extends Controller
{
    protected GrsService $grs;

    public function __construct(GrsService $grs)
    {
        $this->grs = $grs;
    }

    public function reserve(Request $request)
    {
        $data = $request->validate([
            'property_id' => 'required',
            'room_type_id' => 'required',
            'check_in' => 'required',
            'check_out' => 'required',
        ]);

        // In a real scenario, we'd collect booker info first.
        // For this demo, we'll use auth user data.
        $user = auth()->user();

        $reserveData = [
            'property_id' => $data['property_id'],
            'check_in' => $data['check_in'],
            'check_out' => $data['check_out'],
            'booker_first_name' => $user->name,
            'booker_last_name' => $user->name,
            'booker_phone' => $user->mobile ?? '09120000000',
            'rooms' => [
                [
                    'room_type_id' => $data['room_type_id'],
                    'count' => 1,
                    'adult_count' => 1,
                    'guest_first_name' => $user->name,
                    'guest_last_name' => $user->name,
                ]
            ]
        ];

        $response = $this->grs->reserve($reserveData);

        if (isset($response['data']['confirmation_code'])) {
            $booking = Booking::create([
                'user_id' => $user->id,
                'confirmation_code' => $response['data']['confirmation_code'],
                'property_id' => $data['property_id'],
                'check_in' => $data['check_in'],
                'check_out' => $data['check_out'],
                'total_price' => $response['data']['total_price'] ?? 0,
                'status' => 'reserved',
                'rooms_data' => $reserveData['rooms'],
                'booker_data' => $reserveData,
            ]);

            return redirect()->route('payment.pay', $booking->id);
        }

        return back()->withErrors(['message' => 'خطا در رزرو موقت از GRS']);
    }

    public function pay($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);

        $invoice = (new Invoice)->amount((int)$booking->total_price);

        return Payment::purchase($invoice, function($driver, $transactionId) use ($booking) {
            Transaction::create([
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'ref_id' => $transactionId,
                'status' => 'pending',
            ]);
        })->pay()->render();
    }

    public function callback(Request $request)
    {
        $transactionId = $request->Authority; // ZarinPal specific
        $transaction = Transaction::where('ref_id', $transactionId)->firstOrFail();
        $booking = $transaction->booking;

        try {
            $receipt = Payment::amount((int)$transaction->amount)->transactionId($transactionId)->verify();

            $transaction->update(['status' => 'success', 'payload' => $receipt]);

            // Finalize Booking with GRS
            $grsResponse = $this->grs->book($booking->confirmation_code);

            if (isset($grsResponse['data'])) {
                $booking->update(['status' => 'booked']);

                // Notify User
                auth()->user()->notify(new BookingConfirmedSms($booking));

                return redirect()->route('home')->with('success', 'رزرو شما با موفقیت تایید شد.');
            }

            return redirect()->route('home')->with('error', 'پرداخت موفق بود اما تایید GRS با خطا مواجه شد.');

        } catch (Exception $e) {
            $transaction->update(['status' => 'failed', 'payload' => ['error' => $e->getMessage()]]);
            return redirect()->route('home')->with('error', 'پرداخت ناموفق بود.');
        }
    }
}
