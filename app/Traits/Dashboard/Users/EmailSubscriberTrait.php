<?php

namespace App\Traits\Dashboard\Users;

use App\Models\Web\Pages\EmailSubscriber;

/**
 * Trait EmailSubscriberTrait
 *
 * Contains reusable business logic for email subscriber management.
 * Designed to keep controllers thin and centralize data operations.
 */
trait EmailSubscriberTrait {

    /**
     * Retrieve paginated email subscribers with optional filtering.
     *
     * Supports filtering by subscriber type:
     * - user
     * - guest
     *
     * Results are always ordered by latest created records.
     *
     * @param  mixed  $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function indexRecord($request){

        // Initialize base query for email subscribers
        $query = EmailSubscriber::query();

        // Apply type filter if provided in request (sort parameter)
        $query->when($request->filled('sort'), function ($q) use ($request) {

            $sort = $request->get('sort');

            // Ensure only valid types are applied to prevent invalid filtering
            if (in_array($sort, ['user', 'guest'])) {
                $q->where('type', $sort);
            }
        });

        // Return paginated results ordered by latest entries
        return $query->latest()->paginate(6);
    }

    /**
     * Create a new email subscriber if it does not already exist.
     *
     * Uses firstOrCreate to prevent duplicate email entries.
     *
     * Optionally returns a JSON response if the request includes
     * the "data-response" header set to true.
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\JsonResponse|null
     */
    public function storeEmail($request){

        $subscriber = EmailSubscriber::firstOrCreate(
            [
                'email' => $request->email
            ],
            [
                'email' => $request->email,
                'type'  => $request->type,
            ]
        );

        // Return JSON response only when explicitly requested via header
        if (filter_var($request->header('data-response'), FILTER_VALIDATE_BOOLEAN)) {

            return $subscriber->wasRecentlyCreated
                ? response()->json(['status' => true], 200)
                : response()->json(['status' => false], 200);
        }
    }

    /**
     * Delete an email subscriber by email address.
     *
     * Steps:
     * - Find subscriber by email
     * - Return error response if not found
     * - Delete the record if it exists
     *
     * Returns JSON responses only when "data-response" header is enabled.
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\JsonResponse|null
     */
    public function destroyEmail($request){

        // Attempt to find subscriber by email
        $subscriber = EmailSubscriber::where('email', $request->email)->first();

        // Handle case where subscriber does not exist
        if (!$subscriber) {
            return response()->json([
                'status'  => false,
                'type'    => 'error',
                'title'   => 'Record Not Found',
                'message' => 'This item does not exist or has already been deleted.',
            ], 200);
        }

        // Attempt deletion
        $is_deleted = $subscriber->delete();

        // Return response only if AJAX mode is enabled via header
        if (filter_var($request->header('data-response'), FILTER_VALIDATE_BOOLEAN)) {

            if ($is_deleted) {
                return response()->json([
                    'status'  => true,
                    'type'    => 'success',
                    'title'   => 'Deleted Successfully',
                    'message' => 'The record has been permanently removed from your account.',
                ], 200);
            }

            return response()->json([
                'status'  => false,
                'type'    => 'error',
                'title'   => 'Deletion Failed',
                'message' => 'We couldn’t delete this record. It might be linked to other data or already removed.',
            ], 200);
        }
    }
}