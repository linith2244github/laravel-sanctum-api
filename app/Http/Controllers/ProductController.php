<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy("id","desc")->get();
        if($products == null){
            return response([
                "status"=> false,
                "message"=> "Product Empty"
            ], 204);
        }
        return response()->json([
            'status' => true,
            'message' => 'select all product success from database',
            'product' => $products
        ], 200);
    }

    public function getById(string $id){
        $product = Product::find($id);
        if($product == null){
            return response([
                'status'=> false,
                'message'=> 'product not found with id '. $id
            ], 404);
        }
        return response([
            'status'=> true,
            'message'=> 'Select success from database',
            'product'=> $product
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name'=> ['required', 'string', 'min:5'],
            'price'=> ['required', 'numeric'],
            'qty' => ['required', 'numeric', 'integer'],
        ]);
        // $product = [];
        //push to products
        // array_push($product,[
        //     'name'=> $request->name,
        //     'desc'=> $request->desc,
        //     'price'=> $request->price,
        //     'qty'=> $request->qty,
        //     'image'=> $request->image,
        // ]);
        if ($validator->fails()){
            return response([
                'status'=> true,
                'message'=> $validator->errors(),
            ], 422);
        }

        //store to db
        $product = new Product();
        $product->name = $request->name;
        $product->desc = $request->desc;
        $product->price = $request->price;
        $product->qty = $request->qty;

        if($request->hasFile('image')){
            $file = $request->file('image');
            $fileName = rand(0, 99999999) . '.'. $file->getClientOriginalExtension();
            //move to the folder
            $file->move(public_path('images'), $fileName);
            //store to db
            $product->image = "http://localhost:8000/images/$fileName";
        }

        $product->save();

        return response([
            'status'=> true,
            'message'=> "product created successfully!",
            "product"=> $product
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            "name"=> ["required", "string","min:5"],
            "price"=> ["required", "numeric"],
            "qty"=> ["required", "numeric", "integer"],
        ]);

        if ($validator->fails()){
            return response([
                'status'=> true,
                'message'=> $validator->errors(),
            ], 422);
        }

        //update to db
        $product = Product::find($id);
        if($product == null){
            return response([
                'status'=> false,
                'message'=> 'product not found with id '. $id
            ], 404);
        }
        $product->name = $request->name;
        $product->desc = $request->desc;
        $product->price = $request->price;
        $product->qty = $request->qty;
        $product->save();

        return response([
            'status'=> true,
            'message'=> "product updated successfully!",
            "product"=> $product
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        if($product == null){
            return response([
                "status"=> false,
                "message"=> "Product not found  with id ". $id,
            ], 404);
        }

        $image = $product->image;
        // http://localhost:8000/images/71110486.jpg
        $imageName = basename($image); //71110486.jpg
        //["http:", "127.0.0.1:8000", "images", "71110486.jpg"]
        $imagePath = public_path("images/$imageName");
        if(File::exists($imagePath)){
            File::delete($imagePath);
        }

        $product->delete();
        return response([
            "status"=> true,
            "message"=> "Product deleted successfully",
        ], 200);
    }
}
