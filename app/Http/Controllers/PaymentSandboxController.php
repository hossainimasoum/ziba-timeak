<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingWaitlist;
use App\Services\PlatformNotifier;
use App\Services\WaitlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentSandboxController extends Controller
{
    public function show(Request $request, Booking $booking): View|RedirectResponse
    {
        abort_unless((int) $booking->customer_id === (int) $request->user()->id, 403);

        if (! in_array($booking->status, [Booking::STATUS_PENDING_DEPOSIT, Booking::STATUS_DEPOSIT_REJECTED], true)) {
            return redirect()->route('customer.bookings.index')
                ->with('success', app()->getLocale() === 'fa'
                    ? 'بیعانه این نوبت قبلاً پرداخت شده است.'
                    : 'The advance payment for this booking has already been processed.');
        }

        $booking->load(['bookable', 'service']);
        $sandboxOtp = (string) (100000 + (($booking->id * 7919) % 899999));

        return view('payments.sandbox', [
            'mode' => 'booking',
            'booking' => $booking,
            'waitlist' => null,
            'providerName' => $booking->bookable?->displayName() ?? 'Nobatino',
            'serviceName' => $booking->service?->displayName() ?? '',
            'slotTime' => $booking->appointment_at->format('Y-m-d H:i'),
            'amount' => (float) $booking->deposit_amount,
            'totalPrice' => (float) $booking->total_price,
            'referenceLabel' => $booking->booking_code,
            'submitUrl' => route('customer.sandbox.process', $booking),
            'cancelUrl' => route('customer.bookings.index'),
            'sandboxOtp' => $sandboxOtp,
        ]);
    }

    public function process(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless((int) $booking->customer_id === (int) $request->user()->id, 403);

        $action = (string) $request->input('action', 'pay');

        if ($action === 'fail') {
            return redirect()->to(route('customer.bookings.index') . '#booking-' . $booking->id)
                ->with('error', app()->getLocale() === 'fa'
                    ? 'پرداخت آزمایشی لغو شد. می‌توانید هر زمان دوباره اقدام به پرداخت بیعانه کنید.'
                    : 'Sandbox payment was cancelled. You can retry paying the advance anytime.');
        }

        $validated = $request->validate([
            'card_number' => ['required', 'string', 'min:12', 'max:25'],
            'cvv2' => ['required', 'string', 'min:3', 'max:4'],
            'exp_month' => ['required', 'string', 'max:2'],
            'exp_year' => ['required', 'string', 'max:2'],
            'otp_code' => ['required', 'string', 'min:4', 'max:8'],
        ]);

        $digits = preg_replace('/\D/', '', $validated['card_number']) ?: '1234';
        $last4 = substr($digits, -4);
        $trackingCode = 'SBX-' . strtoupper(Str::random(8));

        $booking->update([
            'deposit_reference' => $trackingCode,
            'deposit_receipt_note' => "Sandbox Gateway Approved (Card ****{$last4})",
            'deposit_submitted_at' => now(),
            'status' => Booking::STATUS_CONFIRMED,
            'provider_note' => app()->getLocale() === 'fa'
                ? "پرداخت آنلاین بیعانه از طریق سندباکس تأیید شد ({$trackingCode})"
                : "Advance payment verified via Payment Sandbox ({$trackingCode})",
        ]);

        if ($providerUser = $booking->providerUser()) {
            try {
                PlatformNotifier::sendBookingUpdate($booking->fresh(), $providerUser, 'confirmed');
            } catch (\Throwable $e) {
                Log::warning('Sandbox payment provider notification failed.', ['error' => $e->getMessage()]);
            }
        }

        try {
            PlatformNotifier::sendBookingUpdate($booking->fresh(), $request->user(), 'confirmed');
        } catch (\Throwable $e) {
            Log::warning('Sandbox payment customer notification failed.', ['error' => $e->getMessage()]);
        }

        return redirect()->to(route('customer.bookings.index') . '#booking-' . $booking->id)
            ->with('success', app()->getLocale() === 'fa'
                ? "پرداخت بیعانه با موفقیت در سندباکس انجام شد و نوبت شما قطعی گردید! کد رهگیری: {$trackingCode}"
                : "Sandbox advance payment succeeded and your booking is confirmed! Tracking code: {$trackingCode}");
    }

    public function showWaitlist(Request $request, BookingWaitlist $waitlist): View|RedirectResponse
    {
        abort_unless((int) $waitlist->customer_id === (int) $request->user()->id, 403);
        WaitlistService::expireOffersIfAny();
        $waitlist->refresh();

        if (! $waitlist->isOfferActive()) {
            return redirect()->route('customer.bookings.index', ['tab' => 'wl'])
                ->with('error', __('app.waitlist_offer_expired_error'));
        }

        $waitlist->load(['bookable', 'service']);
        $sandboxOtp = (string) (100000 + (($waitlist->id * 6553) % 899999));

        return view('payments.sandbox', [
            'mode' => 'waitlist',
            'booking' => null,
            'waitlist' => $waitlist,
            'providerName' => $waitlist->bookable?->displayName() ?? 'Nobatino',
            'serviceName' => $waitlist->service?->displayName() ?? '',
            'slotTime' => $waitlist->appointment_at->format('Y-m-d H:i'),
            'amount' => (float) ($waitlist->service?->deposit_amount ?? 0),
            'totalPrice' => (float) ($waitlist->service?->price ?? 0),
            'referenceLabel' => 'WL-' . $waitlist->id,
            'submitUrl' => route('customer.waitlist.sandbox.process', $waitlist),
            'cancelUrl' => route('customer.bookings.index', ['tab' => 'wl']),
            'sandboxOtp' => $sandboxOtp,
        ]);
    }

    public function processWaitlist(Request $request, BookingWaitlist $waitlist): RedirectResponse
    {
        abort_unless((int) $waitlist->customer_id === (int) $request->user()->id, 403);

        $action = (string) $request->input('action', 'pay');
        if ($action === 'fail') {
            return redirect()->route('customer.bookings.index', ['tab' => 'wl'])
                ->with('error', app()->getLocale() === 'fa'
                    ? 'پرداخت آزمایشی لغو شد. تا پایان مهلت ۵ ساعته می‌توانید دوباره پرداخت کنید.'
                    : 'Sandbox payment cancelled. You can retry before your 5-hour window expires.');
        }

        $validated = $request->validate([
            'card_number' => ['required', 'string', 'min:12', 'max:25'],
            'cvv2' => ['required', 'string', 'min:3', 'max:4'],
            'exp_month' => ['required', 'string', 'max:2'],
            'exp_year' => ['required', 'string', 'max:2'],
            'otp_code' => ['required', 'string', 'min:4', 'max:8'],
        ]);

        $digits = preg_replace('/\D/', '', $validated['card_number']) ?: '1234';
        $last4 = substr($digits, -4);
        $trackingCode = 'SBX-' . strtoupper(Str::random(8));

        $booking = WaitlistService::confirmOffer($request->user(), $waitlist, [
            'deposit_reference' => $trackingCode,
            'deposit_receipt_note' => "Sandbox Gateway Approved (Card ****{$last4})",
        ], null);

        if (! $booking) {
            return redirect()->route('customer.bookings.index', ['tab' => 'wl'])
                ->with('error', __('app.waitlist_offer_expired_error'));
        }

        $booking->update([
            'status' => Booking::STATUS_CONFIRMED,
            'provider_note' => app()->getLocale() === 'fa'
                ? "تبدیل از لیست انتظار و پرداخت آنلاین در سندباکس ({$trackingCode})"
                : "Converted from waitlist & paid via Payment Sandbox ({$trackingCode})",
        ]);

        return redirect()->to(route('customer.bookings.index') . '#booking-' . $booking->id)
            ->with('success', app()->getLocale() === 'fa'
                ? "نوبت لیست انتظار شما با پرداخت سندباکس قطعی شد! کد رهگیری: {$trackingCode}"
                : "Your waitlist slot is confirmed via Payment Sandbox! Tracking code: {$trackingCode}");
    }
}
