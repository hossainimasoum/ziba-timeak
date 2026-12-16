<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingMessage;
use App\Models\User;
use App\Services\PlatformNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingChatController extends Controller
{
    public function show(Request $request, Booking $booking): View
    {
        [$user, $peerUser] = $this->authorizeParticipant($request, $booking);

        $booking->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $booking->messages()->with('sender')->get();
        $peerPhone = (int) $user->id === (int) $booking->customer_id
            ? $booking->providerPhone()
            : $booking->customer?->phone;

        return view('bookings.chat', compact('booking', 'user', 'peerUser', 'peerPhone', 'messages'));
    }

    public function messages(Request $request, Booking $booking): JsonResponse
    {
        [$user] = $this->authorizeParticipant($request, $booking);
        $afterId = (int) $request->query('after_id', 0);

        $booking->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $booking->messages()
            ->with('sender')
            ->when($afterId > 0, fn ($q) => $q->where('id', '>', $afterId))
            ->get()
            ->map(fn (BookingMessage $msg) => [
                'id' => $msg->id,
                'sender_id' => $msg->sender_id,
                'sender_name' => $msg->sender->name,
                'is_mine' => (int) $msg->sender_id === (int) $user->id,
                'message_type' => $msg->message_type,
                'message' => $msg->message,
                'attachment_url' => $msg->attachment_path ? route('bookings.chat.attachment', [$booking, $msg]) : null,
                'created_at' => $msg->created_at->format('H:i'),
            ]);

        return response()->json(['messages' => $messages]);
    }

    public function store(Request $request, Booking $booking): JsonResponse
    {
        [$user, $peerUser] = $this->authorizeParticipant($request, $booking);

        $validated = $request->validate([
            'message_type' => ['nullable', Rule::in([BookingMessage::TYPE_TEXT, BookingMessage::TYPE_CALL_REQUEST])],
            'message' => ['nullable', 'string', 'max:1500'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:15360'],
        ]);

        $type = $validated['message_type'] ?? BookingMessage::TYPE_TEXT;
        $body = trim((string) ($validated['message'] ?? ''));

        if ($type === BookingMessage::TYPE_CALL_REQUEST && $body === '') {
            $body = __('app.call_request_default_msg');
        }

        if ($body === '' && ! $request->hasFile('attachment')) {
            return response()->json(['error' => 'Empty message'], 422);
        }

        $attachmentPath = $request->hasFile('attachment')
            ? $request->file('attachment')->store('chat_attachments', 'local')
            : null;

        $msg = BookingMessage::create([
            'booking_id' => $booking->id,
            'sender_id' => $user->id,
            'message_type' => $type,
            'message' => $body,
            'attachment_path' => $attachmentPath,
        ]);

        if ($peerUser) {
            PlatformNotifier::notifyUser(
                $peerUser,
                $type === BookingMessage::TYPE_CALL_REQUEST ? 'call_request' : 'chat_message',
                ($type === BookingMessage::TYPE_CALL_REQUEST ? 'Callback requested: ' : 'New message: ') . $booking->booking_code,
                ($type === BookingMessage::TYPE_CALL_REQUEST ? 'درخواست تماس: ' : 'پیام جدید: ') . $booking->booking_code,
                $body,
                $body,
                route('bookings.chat.show', $booking)
            );
        }

        return response()->json([
            'message' => [
                'id' => $msg->id,
                'sender_id' => $msg->sender_id,
                'sender_name' => $user->name,
                'is_mine' => true,
                'message_type' => $msg->message_type,
                'message' => $msg->message,
                'attachment_url' => $msg->attachment_path ? route('bookings.chat.attachment', [$booking, $msg]) : null,
                'created_at' => $msg->created_at->format('H:i'),
            ],
        ], 201);
    }

    public function attachment(Request $request, Booking $booking, BookingMessage $message): StreamedResponse
    {
        $this->authorizeParticipant($request, $booking);
        abort_unless((int) $message->booking_id === (int) $booking->id, 404);
        abort_unless($message->attachment_path && Storage::disk('local')->exists($message->attachment_path), 404);

        return Storage::disk('local')->response($message->attachment_path);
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

        $peerUser = $isCustomer ? $providerUser : $booking->customer;

        return [$user, $peerUser];
    }
}
