<?php

namespace App\Http\Controllers\Dashboard\Categories;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Dashboard\Categories\Category;
use App\Traits\Dashboard\Categories\CreateCategoryTrait; // Trait for creating categories
use App\Http\Requests\Dashboard\Categories\CreateCategoryRequest; // Form request to validate creation
use App\Http\Requests\Dashboard\Categories\UpdateCategoryRequest; // Form request to validate update
use App\Traits\Dashboard\Categories\DestroyCategoryTrait; // Trait for deleting categories
use App\Traits\Dashboard\Categories\UpdateCategoryTrait; // Trait for updating categories

class CategoriesController extends Controller
{
    // Using traits to handle create, update, and delete functionality
    use CreateCategoryTrait, UpdateCategoryTrait, DestroyCategoryTrait;

    // Display a list of categories, placing the 'other' category at the end
    public function index(){
        $categories = Category::orderByRaw("CASE WHEN name = 'other' THEN 1 ELSE 0 END")->get();
        return view('Dashboard.Pages.Categories.categories-list', compact('categories'));
    }

    // Show the page to add a new category
    public function add(){
        return view('Dashboard.Pages.Categories.create-category');
    }

    // Handle the creation of a new category using validated data
    public function create(CreateCategoryRequest $request){
        $this->createCategory($request); // Call the method from the trait
        return redirect()->route('categories'); // Redirect back to the categories list
    }

    // Show the edit page for a specific category
    public function edit(Category $category){
        return view('Dashboard.Pages.Categories.update-category', compact('category'));
    }

    // Handle updating a category with validated data
    public function update(UpdateCategoryRequest $request, Category $category){
        $this->updateCategory($request, $category); // Call the method from the trait
        return redirect()->route('categories'); // Redirect back to the categories list
    }

    // Handle deleting a category
    public function destroy(Request $request) {
        return $this->destroyCategory($request); // Call the method from the trait
    }
    
    // Handle showing a single category page with its posts
    public function category(Category $category) {
        $posts = $category->posts()->latest()->paginate(10)->onEachSide(0);
        return view('Dashboard.Pages.Categories.single-category', compact('category', 'posts'));
    }
}