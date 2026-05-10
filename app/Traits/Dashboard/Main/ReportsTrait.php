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
                'title'   => __('dashboard/main.reports.comment_not_found_title'),
                'message' => __('dashboard/main.reports.comment_not_found_msg'),
            ], 200);
        }

        $commentDeleted = $comment->delete();

        if ($commentDeleted) {
            // Broadcast event to other users for real-time UI update
            broadcast(new ReportEvent($comment->id, 'delete'))->toOthers();

            return response()->json([
                'status'  => true,
                'type'    => 'success',
                'title'   => __('dashboard/main.reports.comment_deleted_title'),
                'message' => __('dashboard/main.reports.comment_deleted_msg'),
            ], 200);
        }

        return response()->json([
            'status'  => false,
            'type'    => 'error',
            'title'   => __('dashboard/main.reports.server_error_title'),
            'message' => __('dashboard/main.reports.comment_delete_error_msg'),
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
                'title'   => __('dashboard/main.reports.report_not_found_title'),
                'message' => __('dashboard/main.reports.report_not_found_msg'),
            ], 200);
        }

        $reportDeleted = $report->delete();

        if ($reportDeleted) {
            // Broadcast event for the associated comment to update UI in real-time
            broadcast(new ReportEvent($report->comment->id, 'delete'))->toOthers();

            return response()->json([
                'status'  => true,
                'type'    => 'success',
                'title'   => __('dashboard/main.reports.report_ignored_title'),
                'message' => __('dashboard/main.reports.report_ignored_msg'),
            ], 200);
        }

        return response()->json([
            'status'  => false,
            'type'    => 'error',
            'title'   => __('dashboard/main.reports.server_error_title'),
            'message' => __('dashboard/main.reports.report_ignore_error_msg'),
        ], 200);
    }
}