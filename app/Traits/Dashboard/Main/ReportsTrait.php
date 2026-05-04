<?php

namespace App\Traits\Dashboard\Main;

use App\Events\Web\ReportEvent;
use App\Models\Web\Comments\Comment;
use App\Models\Web\Comments\CommentReport;

/**
 * Trait ReportsTrait
 *
 * Provides reusable methods for handling comment reports in the dashboard.
 * Includes functionality to delete comments and ignore reports,
 * with real-time broadcasting for UI updates.
 */
trait ReportsTrait
{
    /**
     * Retrieve all comment reports with related user and comment data.
     */
    public function indexRecord(){
        return CommentReport::with([
            'user:id,f_name,l_name,status',
            'user.profile:id,avatar,gender,user_id',
            'comment:id,user_id,content,created_at',
            'comment.user:id,f_name,l_name,status',
            'comment.user.profile:id,avatar,gender,user_id'
        ])->cursor();
    }

    /**
     * Delete a comment based on the request input.
     *
     * Workflow:
     * - Finds the comment by ID.
     * - Returns an error if the comment does not exist.
     * - Deletes the comment and broadcasts an event to update other users in real-time.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyComment($request){
        $comment = Comment::find($request->id);

        if (!$comment) {
            return response()->json([
                'status'  => false,
                'type'    => 'error',
                'title'   => 'Not Found',
                'message' => 'This comment is missing; it may have been deleted already.',
            ], 200);
        }

        $commentDeleted = $comment->delete();

        if ($commentDeleted) {
            // Broadcast event to other users for real-time UI update
            broadcast(new ReportEvent($comment->id, 'delete'))->toOthers();

            return response()->json([
                'status'  => true,
                'type'    => 'success',
                'title'   => 'Deleted Successfully',
                'message' => 'The comment has been removed.',
            ], 200);
        }

        return response()->json([
            'status'  => false,
            'type'    => 'error',
            'title'   => 'Server Error',
            'message' => 'Could not delete the comment. Please try again later.',
        ], 200);
    }

    /**
     * Ignore a user report (delete the report).
     *
     * Workflow:
     * - Finds the report by ID.
     * - Returns an error if the report does not exist.
     * - Deletes the report and broadcasts an event to update other users in real-time.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function ignoreUserReport($request){
        $report = CommentReport::find($request->id);

        if (!$report) {
            return response()->json([
                'status'  => false,
                'type'    => 'error',
                'title'   => 'Report Not Found',
                'message' => 'This report does not exist; it may have been handled already.',
            ], 200);
        }

        $reportDeleted = $report->delete();

        if ($reportDeleted) {
            // Broadcast event for the associated comment to update UI in real-time
            broadcast(new ReportEvent($report->comment->id, 'delete'))->toOthers();

            return response()->json([
                'status'  => true,
                'type'    => 'success',
                'title'   => 'Report Ignored',
                'message' => 'The report has been dismissed successfully.',
            ], 200);
        }

        return response()->json([
            'status'  => false,
            'type'    => 'error',
            'title'   => 'Server Error',
            'message' => 'Could not ignore the report. Please try again later.',
        ], 200);
    }
}