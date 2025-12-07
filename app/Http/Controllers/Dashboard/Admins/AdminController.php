<?php

namespace App\Http\Controllers\Dashboard\Admins;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Dashboard\Admins\Admin;
use App\Traits\Dashboard\Admins\ViewAdminTrait;
use App\Traits\Dashboard\Admins\CreateAdminTrait;
use App\Traits\Dashboard\Admins\DeleteAdminTrait;
use App\Traits\Dashboard\Admins\UpdateAdminTrait;
use App\Traits\Dashboard\Admins\AdminManagementTrait;
use App\Http\Requests\Dashboard\Admins\CreateAdminRequest;
use App\Http\Requests\Dashboard\Admins\UpdateAdminRequest;
use App\Http\Requests\Dashboard\Admins\VerifyOwnerRequest;

class AdminController extends Controller {
    use CreateAdminTrait, UpdateAdminTrait, DeleteAdminTrait, ViewAdminTrait, AdminManagementTrait;
    
    //  ============= CRUD operations START =============  //

    // List all active admins
    public function index(Request $request) {
        $activeAdmins = $this->activeAdmins($request);
        
        return $request->ajax()
            ? [
                'body' => view('Dashboard.components.Pages.admin-table', compact('activeAdmins'))->render(),
                'hasAdminRequest' => $activeAdmins->total() == 0 
            ]
            : view("dashboard.Pages.Admins.admin-list", compact('activeAdmins'));
    }

    // Show all pending admin requests
    public function requests(Request $request) {
        $pendingAdmins = $this->pendingAdmins($request);
        
        return $request->ajax()
            ? view('Dashboard.components.Pages.admin-requests-table', compact('pendingAdmins'))->render()
            : view("dashboard.Pages.Admins.admin-requests", compact('pendingAdmins'));
    }

    // Show form to add a new admin
    public function add(){
        return view('Dashboard.Pages.Admins.create-admin');
    }

    // Handle admin creation request
    public function register(CreateAdminRequest $request){
        $this->createAdmin($request);
        return redirect()->route('admin.list');
    }

    // Show form to edit an existing admin
    public function edit(Admin $admin){
        return $this->viewUpdate($admin);
    }

    // Handle admin update request
    public function update(UpdateAdminRequest $request, Admin $admin){
        $hasSensitiveData = $request->email != $admin->email || config('admins.role.' . $request->role) != $admin->role;

        if($hasSensitiveData){
            return $this->processSinstivData($admin, $request);
        }

        if(! $hasSensitiveData){
            $this->updatePersonalData($request , $admin->id);
            return redirect()->route('admin.list');
        }   
    }

    // Show page to verify owner before sensitive changes
    public function verifyOwner(Request $request){
        $oldRequest = $request->oldRequest;
        $id = $request->id;
        return view('Dashboard.Pages.Admins.admin-verify-owner', compact('oldRequest', 'id'));
    }

    // Update sensitive admin data after verification
    public function updateSensitive(VerifyOwnerRequest $request){
        $this->updateSensitiveData($request);
        return redirect()->route('admin.list');
    }

    // Delete an admin
    public function destroy(Request $request){
        return $this->AdminDestroy($request);
    }

    // Show admin details
    public function details(Admin $admin){
        return view('Dashboard.Pages.Admins.admin-details', compact('admin'));
    }

    //  ============= CRUD operations END =============  //

    // Update admin status (active/suspended)
    public function updateStatus(Request $request){
        return $this->manageStatus($request);
    }

    // Manage pending admin requests (approve/reject)
    public function requestsManagement(Request $request){
        return $this->manageRequests($request);
    }
}