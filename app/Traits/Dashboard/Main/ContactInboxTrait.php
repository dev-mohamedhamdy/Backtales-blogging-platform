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
                'title'   => __('dashboard/main.contact-inbox.msg_not_found_title'),
                'message' => __('dashboard/main.contact-inbox.msg_not_found_desc'),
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
                'title'   => __('dashboard/main.contact-inbox.msg_not_found_title'),
                'message' => __('dashboard/main.contact-inbox.msg_not_found_desc'),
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
                'title'   => __('dashboard/main.contact-inbox.msg_not_found_title'),
                'message' => __('dashboard/main.contact-inbox.msg_not_found_desc'),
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
                'title'   => __('dashboard/main.contact-inbox.msg_not_found_title'),
                'message' => __('dashboard/main.contact-inbox.msg_not_found_desc'),
            ], 200);
        }

        if ($message->status == 'replied') {
            return response()->json([
                'status'  => false,
                'is_impty' => false,
                'type'    => 'error',
                'title'   => __('dashboard/main.contact-inbox.msg_replied_title'),
                'message' => __('dashboard/main.contact-inbox.msg_replied_desc'),
            ], 200);
        }

        return response()->json([
            'status'    => true,
            'targetUrl' => "https://mail.google.com/mail/?view=cm&fs=1" . "&to=" . urlencode($message->email) . "&su=" . rawurlencode('Re: ' . $message->subject) . "&body=" . rawurlencode(__('dashboard/main.contact-inbox.email_greeting', ['name' => $message->name]) . "\r\n\r\n" . __('dashboard/main.contact-inbox.email_thank_you') . "\r\n\r\n" ."━━━━━━━━━━━━━━━━━━━━━━\r\n\r\n" . __('dashboard/main.contact-inbox.email_write_reply') . "\r\n\r\n" ."━━━━━━━━━━━━━━━━━━━━━━\r\n" . __('dashboard/main.contact-inbox.email_original_msg') . ":\r\n" ."{$message->message}\r\n" ."━━━━━━━━━━━━━━━━━━━━━━\r\n\r\n" . __('dashboard/main.contact-inbox.email_best_regards') . ",\r\n" .Auth::user()->f_name . ' ' . Auth::user()->l_name . "\r\n" . __('dashboard/main.contact-inbox.email_support_team'))
        ], 200);
    }
}