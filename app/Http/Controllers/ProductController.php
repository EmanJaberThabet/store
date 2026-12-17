<?php


namespace App\Http\Controllers;
use App\Models\Admin\Product;
use App\Models\Admin\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        $products=Product::all();
        return view ('admin.products.index',compact('products'));
    }

    public function create(){
        $categories=Category::all();
        return view ('admin.products.create',compact('categories'));
    }

    public function store(Request $request){
        $product = new Product;
        $product->name=$request->name;
        $product->quantity=$request->quantity;
        $product->price=$request->price;
        $product->category_id=$request->category;
        $product->description=$request->description;
        $product->save();
        return redirect('products');
    }
    public function show (Product $product){

    }
    public function edit($id){

      $product=Product::find($id);
      $categories=Category::all();
      $category_name=Category::find($product->category_id);
      return view ('admin.products.edit',compact('product','categories','category_name'));

    }

    public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);
    $product->name = $request->name;
    $product->quantity = $request->quantity;
    $product->price = $request->price;
    $product->description = $request->description;
    $product->category_id = $request->category;
    $product->save();

    return redirect('products');
}
    public function delete($id)
{
    Product::findOrFail($id)->delete(); // أو Product::findOrFail($id)->delete();
    return redirect()->back();
}

}

