<?php

namespace App\Http\Controllers\Dashboard\Main;

use App\Http\Controllers\Controller;
use App\Models\Web\Comments\CommentReport;
use App\Traits\Dashboard\Main\ReportsTrait;
use Illuminate\Http\Request;

/**
 * Class ReportsController
 *
 * Handles administrative operations related to comment reports within the dashboard.
 * This includes displaying reported comments, deleting associated comments,
 * and ignoring specific reports.
 */
class ReportsController extends Controller {

    /**
     * Reuse report-related logic from ReportsTrait.
     */
    use ReportsTrait;

    /**
     * Display a listing of all comment reports.
     *
     * Eager loads related user and comment owner data to optimize query performance
     * and prevent N+1 query issues.
     *
     * @return \Illuminate\View\View
     */
    public function index(){
        $reports = CommentReport::with(['user','comment.user'])->get();

        return view('Dashboard.Pages.Main.reports', compact('reports'));
    }

    /**
     * Delete a reported comment.
     *
     * Delegates the deletion logic to the ReportsTrait to maintain separation of concerns
     * and keep the controller lightweight.
     *
     * @param \Illuminate\Http\Request $request
     * @return mixed
     */
    public function deleteComment(Request $request){
        return $this->destroyComment($request);
    }

    /**
     * Ignore a specific report.
     *
     * Delegates the ignore logic to the ReportsTrait, allowing reuse of business logic
     * across multiple controllers if needed.
     *
     * @param \Illuminate\Http\Request $request
     * @return mixed
     */
    public function ignoreReport(Request $request){
        return $this->ignoreUserReport($request);
    }
}