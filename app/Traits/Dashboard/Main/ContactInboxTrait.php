<?php

namespace App\Traits\Dashboard\Main;

use App\Events\Web\ContactMessageEvent;
use App\Models\Web\Pages\BlockedIps;
use App\Models\Web\Pages\ContactMessages;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Handle contact inbox operations in dashboard.
 */
trait ContactInboxTrait {
    /**
     * Prepare inbox page data.
     */
    public function indexRecords($currentMessage): array {
        return [
            'messages' => ContactMessages::select('id', 'name', 'subject', 'status', 'created_at')->paginate(50),
            'has_message_replied' => ContactMessages::where('status', 'replied')->exists(),
            'currentMessage' => $currentMessage,
        ];
    }

    /**
     * Update message status.
     */
    public function updateMessageStatus($request){
        $message = ContactMessages::find($request->messageId);

        if (!$message) {
            return response()->json([
                'status'  => false,
                'type'    => 'error',
                'title'   => 'Message is not found',
                'message' => 'This message is missing; it may have been deleted. Please reload the page.',
            ], 200);
        }

        $messageUpdated = false;

        if ($request->status == 'read' && $message->status == 'new') { $messageUpdated = $message->update(['status' => 'read']);} 
        elseif ($request->status == 'replied' && $message->status == 'read') { $messageUpdated = $message->update(['status' => 'replied']);}

        if ($messageUpdated) {
            event(new ContactMessageEvent($message->id, $request->status));
            return response()->json(['status' => true]);
        }

        return response()->json(['status' => false]);
    }

    /**
     * Delete a replied message.
     */
    public function destroyMessage($request){
        $message = ContactMessages::where('status', 'replied')
            ->where('id', $request->messageId)
            ->first();

        if (!$message) {
            return response()->json([
                'status'  => false,
                'type'    => 'error',
                'title'   => 'Message is not found',
                'message' => 'This message is missing; it may have been deleted. Please reload the page.',
            ], 200);
        }

        $deleted = $message->delete();

        if ($deleted) {
            event(new ContactMessageEvent($message->id, 'signle-delete'));
            return response()->json(['status' => true]);
        }

        return response()->json(['status' => false]);
    }

    /**
     * Delete all replied messages.
     */
    public function destroyAllMessage(){
        $deleted = ContactMessages::where('status', 'replied')->delete();

        if ($deleted) {
            event(new ContactMessageEvent(null, 'delete-all'));
            return response()->json(['status' => true]);
        }

        return response()->json(['status' => false]);
    }

    /**
     * Delete message and ban its IP.
     */
    public function deleteWithBanUser($request){
        $message = ContactMessages::find($request->messageId);

        if (!$message) {
            return response()->json([
                'status'  => false,
                'type'    => 'error',
                'title'   => 'Message is not found',
                'message' => 'This message is missing; it may have been deleted. Please reload the page.',
            ], 200);
        }

        return DB::transaction(function () use ($message) {
            BlockedIps::firstOrCreate(['ip_address' => $message->ip_address]);

            $deleted = $message->delete();

            event(new ContactMessageEvent($message->id, 'delete-and-ban'));

            return response()->json(['status' => (bool) $deleted]);
        });
    }

    /**
     * Generate reply email link.
     */
    public function replyMessage($request){
        $message = ContactMessages::find($request->messageId);

        if (!$message) {
            return response()->json([
                'status'  => false,
                'is_impty' => true,
                'type'    => 'error',
                'title'   => 'Message is not found',
                'message' => 'This message is missing; it may have been deleted. Please reload the page.',
            ], 200);
        }

        if ($message->status == 'replied') {
            return response()->json([
                'status'  => false,
                'is_impty' => false,
                'type'    => 'error',
                'title'   => 'He replied',
                'message' => 'This message has been answered by another admin.',
            ], 200);
        }

        return response()->json([
            'status'    => true,
            'targetUrl' => "https://mail.google.com/mail/?view=cm&fs=1" . "&to=" . urlencode($message->email) . "&su=" . rawurlencode('Re: ' . $message->subject) . "&body=" . rawurlencode("Hello {$message->name}\r\n\r\n" ."Thank you for contacting us.\r\n\r\n" ."━━━━━━━━━━━━━━━━━━━━━━\r\n\r\n" ."[Write your reply here]\r\n\r\n" ."━━━━━━━━━━━━━━━━━━━━━━\r\n" ."Original Message:\r\n" ."{$message->message}\r\n" ."━━━━━━━━━━━━━━━━━━━━━━\r\n\r\n" ."Best regards,\r\n" .Auth::user()->f_name . ' ' . Auth::user()->l_name . "\r\n" ."Support Team")
        ], 200);
    }
}