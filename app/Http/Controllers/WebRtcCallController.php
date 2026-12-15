<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CallSignal;
use App\Models\User;
use App\Services\PlatformNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WebRtcCallController extends Controller
{
    public function sendSignal(Request $request, Booking $booking): JsonResponse
    {
        [$user, $peerUser] = $this->authorizeParticipant($request, $booking);
        abort_unless($peerUser !== null, 422);

        $validated = $request->validate([
            'signal_type' => ['required', Rule::in(['ringing', 'offer', 'answer', 'ice', 'hangup', 'reject'])],
            'payload' => ['nullable', 'string'],
        ]);

        $signal = CallSignal::create([
            'booking_id' => $booking->id,
            'caller_id' => $user->id,
            'callee_id' => $peerUser->id,
            'signal_type' => $validated['signal_type'],
            'payload' => $validated['payload'] ?? null,
        ]);

        if ($validated['signal_type'] === 'ringing') {
            PlatformNotifier::notifyUser(
                $peerUser,
                'incoming_call',
                'Incoming voice call: ' . $booking->booking_code,
                'تماس صوتی ورودی: ' . $booking->booking_code,
                $user->name . ' is calling you in browser.',
                $user->name . ' در حال تماس صوتی با شماست.',
                route('bookings.chat.show', $booking)
            );
        }

        return response()->json(['id' => $signal->id], 201);
    }

    public function pollSignals(Request $request, Booking $booking): JsonResponse
    {
        [$user] = $this->authorizeParticipant($request, $booking);

        $signals = CallSignal::where('booking_id', $booking->id)
            ->where('callee_id', $user->id)
            ->whereNull('consumed_at')
            ->orderBy('id')
            ->get();

        if ($signals->isNotEmpty()) {
            CallSignal::whereIn('id', $signals->pluck('id'))->update(['consumed_at' => now()]);
        }

        return response()->json([
            'signals' => $signals->map(fn (CallSignal $s) => [
                'id' => $s->id,
                'caller_id' => $s->caller_id,
                'signal_type' => $s->signal_type,
                'payload' => $s->payload,
            ]),
        ]);
    }

    /**
     * @return array{0: User, 1: ?User}
     */
    private function authorizeParticipant(Request $request, Booking $booking): array
    {
        $user = $request->user();
        $providerUser = $booking->providerUser();

        $isCustomer = (int) $booking->customer_id === (int) $user->id;
        $isProvider = $providerUser && (int) $providerUser->id === (int) $user->id;

        abort_unless($isCustomer || $isProvider, 403);

        return [$user, $isCustomer ? $providerUser : $booking->customer];
    }
}
