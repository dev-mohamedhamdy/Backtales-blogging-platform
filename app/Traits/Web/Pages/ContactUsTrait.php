<?php

namespace App\Traits\Web\Pages;

use App\Events\Web\ContactMessageEvent;
use App\Models\Web\Pages\BlockedIps;
use App\Models\Web\Pages\ContactMessages;

/**
 * Handle Contact Us form submission logic.
 */
trait ContactUsTrait {
    /**
     * Store a new contact message with basic anti-spam checks.
     */
    public function sendMessages($request){
        // Limit pending messages per IP (max 5 not yet reviewed)
        $pendingCount = ContactMessages::where('ip_address', $request->ip())->where('status', 'new')->count();

        if ($pendingCount >= 5) {
            return response()->json([
                'status'  => true,
                'type'    => 'error',
                'title'   => 'Limit Reached',
                'message' => 'You already have 5 pending messages. Please wait until they are reviewed.',
            ], 200);
        }

        // Block requests from banned IPs
        if (BlockedIps::where('ip_address', $request->ip())->exists()) {
            return response()->json([
                'status'  => true,
                'type'    => 'error',
                'title'   => 'Access Denied',
                'message' => 'Your access has been restricted due to policy violations.',
            ], 200);
        }

        // Create new contact message
        $message = ContactMessages::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'subject'    => $request->subject,
            'message'    => $request->message,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Trigger event and return success response
        if ($message) {
            event(new ContactMessageEvent(null, 'create-message' ,$message));

            return response()->json([
                'status'  => true,
                'type'    => 'success',
                'title'   => 'Message Sent',
                'message' => 'Your message has been sent successfully. Our team will contact you soon.',
            ]);
        }

        // Fallback failure response
        return response()->json([
            'status'  => true,
            'type'    => 'error',
            'title'   => 'Message Failed',
            'message' => 'Unable to send your message right now. Please try again later.',
        ]);
    }
}