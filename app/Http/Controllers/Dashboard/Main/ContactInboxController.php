<?php

namespace App\Http\Controllers\Dashboard\Main;

use App\Http\Controllers\Controller;
use App\Models\Web\Pages\ContactMessages;
use App\Traits\Dashboard\Main\ContactInboxTrait;
use Illuminate\Http\Request;

/**
 * Manage contact inbox messages in dashboard.
 */
class ContactInboxController extends Controller {
    use ContactInboxTrait;

    /**
     * Show inbox page or load message via AJAX.
     */
    public function index(ContactMessages $currentMessage, Request $request){
        if ($request->ajax() && $request->header('X-Inbox-Load') == "true") {
            return view('Dashboard.components.Pages.contact-inbox-message', compact('currentMessage'))->render();
        }
        
        $records = $this->indexRecords($currentMessage);
        
        if ($request->header('X-Inbox-Load') == "false" && $request->ajax()) {
            return [
                'body' => view('Dashboard.components.Pages.inbox-list-messages', $records)->render(),
                'hasMorePage' => $records['messages']->hasMorePages()
            ];
        }
        return view('Dashboard/Pages/Main/contact-inbox', $records);
    }

    /**
     * Update message status.
     */
    public function updateStatus(Request $request){
        return $this->updateMessageStatus($request);
    }

    /**
     * Delete a single message.
     */
    public function destroy(Request $request){
        return $this->destroyMessage($request);
    }

    /**
     * Delete all messages.
     */
    public function destroyAll(){
        return $this->destroyAllMessage();
    }

    /**
     * Delete message and ban user.
     */
    public function deleteAndBan(Request $request){
        return $this->deleteWithBanUser($request);
    }

    /**
     * Reply to a message.
     */
    public function reply(Request $request){
        return $this->replyMessage($request);
    }
}