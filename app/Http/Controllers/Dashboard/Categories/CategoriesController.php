<?php

namespace App\Http\Controllers\Dashboard\Categories;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Dashboard\Categories\Category;
use App\Traits\Dashboard\Categories\CreateCategoryTrait; // Trait for creating categories
use App\Traits\Dashboard\Categories\UpdateCategoryTrait; // Trait for updating categories
use App\Traits\Dashboard\Categories\DestroyCategoryTrait; // Trait for deleting categories
use App\Http\Requests\Dashboard\Categories\UpdateCategoryRequest; // Form request to validate update
use App\Http\Requests\Dashboard\Categories\CreateCategoryRequest; // Form request to validate creation
use App\Traits\Dashboard\Categories\CategoriesTrait;

class CategoriesController extends Controller
{
    // Using traits to handle create, update, and delete functionality
    use CreateCategoryTrait, UpdateCategoryTrait, DestroyCategoryTrait, CategoriesTrait;

    // Display a list of categories, placing the 'other' category at the end
    public function index(){
        $categories = $this->indexRecord();
        // dd($categories);
        return view('Dashboard.Pages.Categories.categories-list', compact('categories'));
    }

    // Show the page to add a new category
    public function add(){
        // Check if the admin has permission to access using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('admin.access')){
            return abort(403);
        }
        return view('Dashboard.Pages.Categories.create-category');
    }

    // Handle the creation of a new category using validated data
    public function create(CreateCategoryRequest $request){
        // Check if the admin has permission to access using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('admin.access')){
            return abort(403);
        }
        $this->createCategory($request); // Call the method from the trait
        return redirect()->route('categories'); // Redirect back to the categories list
    }

    // Show the edit page for a specific category
    public function edit(Category $category){
        // Check if the admin has permission to access using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('admin.access')){
            return abort(403);
        }
        return view('Dashboard.Pages.Categories.update-category', compact('category'));
    }

    // Handle updating a category with validated data
    public function update(UpdateCategoryRequest $request, Category $category){
        // Check if the admin has permission to access using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('admin.access')){
            return abort(403);
        }
        $this->updateCategory($request, $category); // Call the method from the trait
        return redirect()->route('categories'); // Redirect back to the categories list
    }

    // Handle deleting a category
    public function destroy(Request $request) {
        // Check if the admin has permission to access using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('admin.access')){
            return response()->json([
                'type' => 'error',
                'title' => 'Access Denied',
                'message' => 'You do not have permission to delete this category.'
            ]);
        }
        return $this->destroyCategory($request); // Call the method from the trait
    }
    
    // Handle showing a single category page with its posts
    public function category(Category $category) {
        $records = $this->categoryPosts($category);
        return view('Dashboard.Pages.Categories.single-category', $records);
    }
}