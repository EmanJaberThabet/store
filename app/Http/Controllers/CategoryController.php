<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
       // return view ('admin.categories.index',compact('categories'));
       return view('admin.category.index', compact('categories'));

    }
     public function create(){

        return view ('admin.category.create');
    }

     public function store(Request $request){
        $categories = new Category;
        $categories->name=$request->name;

        $categories->save();
        return redirect('categories');
    }

     public function edit($id)
{
    $category = Category::findOrFail($id);
    return view('admin.category.edit', compact('category'));
}

    public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);
    $category->name = $request->name;
    $category->save();

    return redirect('categories');
}
    public function delete($id)
{
    Category::findOrFail($id)->delete(); // أو Product::findOrFail($id)->delete();
    return redirect()->back();
}

}
