<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function index() 
    {

        $categories = Category::withCount('projects')->get();

        # jika hanya publsihed

        // $categoriesPublish = Category::withCount(['projects' => fn ($query) => $query->where('status', 'published')])->get();

        return CategoryResource::collection($categories);
    }
}
