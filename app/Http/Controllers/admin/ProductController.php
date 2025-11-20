<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use App\Models\Log;
use Carbon\Carbon;
use App\Models\RoleUser;
use App\Models\Setting;
use App\Models\Product;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Purity;
use App\Models\Occassion;
use App\Models\Gender;
use App\Models\Material;
use App\Models\Subcategory;
use App\Models\Subcollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Contracts\Cache\Factory;
use Illuminate\Contracts\Cache\Repository;
use Cache;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;


class ProductController extends Controller
{
    public function __construct()
    {
        $setting = Setting::first();
        $user = User::first();
        view()->share('setting', $setting);
    }


    public function products(Request $request)
    {
        $products = Product::orderBy('id', 'Desc')->where('active', 1)->get();
        $categories = Category::where('status', 1)->where('active', 1)->get();
        // $purities = Purity::table('purities')->orderBy('id', 'desc')->get();
        // $occassions = Occassion::table('occassions')->orderBy('id', 'desc')->get();
        $genders = Gender::where('status', 1)->where('active', 1)->get();
        // $materials = Material::table('materials')->orderBy('id', 'desc')->get();

        $page = 'Products';
        $icon = 'product.png';
        return view('admin.products.products', compact('icon', 'page', 'products', 'categories', 'genders'));
    }

    public function addProduct()
    {
        // $categories = Category::all();
        // $parent_categories = Category::where('parent', '==', 0)->get();
        $parent_categories = Category::where('parent', 0)->get();
        $subcategories = SubCategory::where('category_id', '!=', 0)->get(); // all subcategories
        $collections = Collection::where('status', 1)->where('active', 1)->get();
        $purities = Purity::where('status', 1)->where('active', 1)->get();
        $occassions = Occassion::where('status', 1)->where('active', 1)->get();
        $genders = Gender::where('status', 1)->where('active', 1)->get();
        $materials = Material::where('status', 1)->where('active', 1)->get();

        $page = 'Products';
        $icon = 'products.png';

        if (Auth::user()->role == 1) {
            return view('admin.products.add_product', compact('parent_categories', 'subcategories', 'collections', 'occassions', 'genders', 'materials', 'purities', 'page', 'icon'));
        } else {
            return redirect()->route('admin');
        }
    }


    public function addProductData(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255|unique:products,name',
            'sku'               => 'required|string|max:255|unique:products,sku',
            'slug'              => 'required|string|max:255|unique:products,slug',
            'order_no'          => 'nullable|string',
            'price'             => 'string|required',
            'special_price'     => 'nullable|string',
            'gross_weight'      => 'nullable|numeric',
            'net_weight'        => 'nullable|numeric',
            'gold_weight'       => 'nullable|numeric',
            'no_of_diamond'     => 'nullable|numeric',
            'diamond_weight'    => 'nullable|numeric',
            'no_of_stone'       => 'nullable|numeric',
            'stone_weight'      => 'nullable|numeric',
            'pendant_weight'    => 'nullable|numeric',
            'earring_weight'    => 'nullable|numeric',
            'diamond_cut'       => 'nullable|string|max:255',
            'diamond_clarity'   => 'nullable|string|max:255',
            'color'             => 'nullable|string|max:255',
            'gallery_images.*'  => 'required|file|max:81200',
            'thumbnail_index'   => 'nullable|integer',
            'image_order'       => 'nullable|string', // <- new hidden field from SortableJS
            'long_description'  => 'required|string',
            'meta_title'        => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string|max:255',
            'keyword'           => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
        ]);

        $product = new Product();
        $product->name              = $request->name;
        $product->sku               = $request->sku;
        $product->slug              = $request->slug;
        $product->order_no          = $request->order_no;
        $product->price             = $request->price;
        $product->special_price     = $request->special_price;
        $product->category_id       = $request->category;
        $product->subcategory_id    = $request->subcategory;
        $product->collection_id     = $request->collection;
        $product->occassion_id      = $request->occassion;
        $product->gender_id         = $request->gender;
        $product->material_id       = $request->material;
        $product->purity_id         = $request->purity;
        $product->gross_weight      = $request->gross_weight;
        $product->net_weight        = $request->net_weight;
        $product->gold_weight       = $request->gold_weight;
        $product->no_of_diamond     = $request->no_of_diamond;
        $product->diamond_weight    = $request->diamond_weight;
        $product->no_of_stone       = $request->no_of_stone;
        $product->stone_weight      = $request->stone_weight;
        $product->earring_weight    = $request->earring_weight;
        $product->pendant_weight    = $request->pendant_weight;
        $product->diamond_cut       = $request->diamond_cut;
        $product->diamond_clarity   = $request->diamond_clarity;
        $product->color             = $request->color;
        $product->meta_title        = $request->meta_title;
        $product->meta_description  = $request->meta_description;
        $product->keyword           = $request->keyword;
        $product->long_description  = $request->long_description;
        $product->short_description = $request->short_description;
        $product->image_type        = $request->image_type;
        $product->status            = $request->has('status') ? 1 : 0;
        $product->active            = 1;

        /* -----------------  Gallery / Thumbnail Handling with Drag Order ----------------- */

        $gallery       = [];
        $thumbnailPath = null;

        $galleryDir   = public_path('products/gallery');
        $thumbnailDir = public_path('products/thumbnails');

        if (!File::exists($galleryDir))   File::makeDirectory($galleryDir, 0755, true);
        if (!File::exists($thumbnailDir)) File::makeDirectory($thumbnailDir, 0755, true);

        if ($request->hasFile('gallery_images')) {

            // order received as "1,0,3,2" etc.
            $orderedIndexes = [];
            if ($request->filled('image_order')) {
                $orderedIndexes = explode(',', $request->input('image_order'));
            }

            // if for some reason image_order is missing, fall back to natural order
            $files = $request->file('gallery_images');
            if (empty($orderedIndexes)) {
                $orderedIndexes = array_keys($files);
            }

            foreach ($orderedIndexes as $sortedIndex => $originalIndex) {
                if (!isset($files[$originalIndex])) continue;

                $image    = $files[$originalIndex];
                $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                $image->move($galleryDir, $filename);

                $relativePath = 'products/gallery/' . $filename;
                $gallery[]    = $relativePath;

                // create thumbnail if this file was chosen as thumbnail
                if ((int)$request->thumbnail_index === (int)$originalIndex) {
                    $thumbName = 'thumb_' . $filename;
                    File::copy(
                        $galleryDir . '/' . $filename,
                        $thumbnailDir . '/' . $thumbName
                    );
                    $thumbnailPath = 'products/thumbnails/' . $thumbName;
                }
            }
        }

        // fallback to first image as thumbnail if none selected
        if (!$thumbnailPath && !empty($gallery)) {
            $first = basename($gallery[0]);
            File::copy($galleryDir . '/' . $first, $thumbnailDir . '/thumb_' . $first);
            $thumbnailPath = 'products/thumbnails/thumb_' . $first;
        }

        $product->gallery_images = json_encode($gallery);
        $product->thumbnail      = $thumbnailPath;

        /* ------------------------------------------------------------------------------- */

        $product->save();

        return redirect()
            ->route('admin.products')
            ->with('success', 'Product added successfully.');
    }


    public function editProduct(Request $request, $id = NULL)
    {
        $categories = Category::all();
        $subcategories = SubCategory::where('category_id', '!=', 0)->get(); // all subcategories

        $collections = Collection::where('status', 1)->where('active', 1)->get();
        $purities = Purity::orderBy('id', 'asc')->where('status', 1)->where('active', 1)->get();
        $occassions = Occassion::orderBy('name', 'asc')->where('status', 1)->where('active', 1)->get();
        $genders = Gender::orderBy('id', 'asc')->where('status', 1)->where('active', 1)->get();
        $materials = Material::orderBy('name', 'asc')->where('status', 1)->where('active', 1)->get();
        $product = Product::where('id', $id)->first();

        // ✅ Convert gallery_images JSON to array
        $product->gallery_images = $product->gallery_images
            ? json_decode($product->gallery_images, true)
            : [];

        $page = 'Products';
        $icon = 'products.png';

        if (Auth::user()->role == 1) {
            return view('admin.products.edit_product', compact('product', 'categories', 'subcategories', 'collections', 'purities', 'occassions', 'genders', 'materials', 'page', 'icon'));
        } else {
            return redirect()->route('admin');
        }
    }


    public function updateProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:products,name,' . $request->id,
            'sku'  => 'required|unique:products,sku,' . $request->id,
            'price'  => 'required',
        ]);

        $product = Product::find($request->id);
        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        /* ---------------- Basic Fields ---------------- */
        $product->name             = $request->name;
        $product->sku              = $request->sku;
        $product->slug             = $request->slug;
        $product->order_no         = $request->order_no;
        $product->price            = $request->price;
        $product->special_price    = $request->special_price;
        $product->category_id      = $request->category;
        $product->subcategory_id    = $request->subcategory;
        $product->collection_id    = $request->collection;
        $product->occassion_id     = $request->occassion;
        $product->gender_id        = $request->gender;
        $product->material_id      = $request->material;
        $product->purity_id        = $request->purity;
        $product->gross_weight     = $request->gross_weight;
        $product->net_weight       = $request->net_weight;
        $product->gold_weight      = $request->gold_weight;
        $product->no_of_diamond    = $request->no_of_diamond;
        $product->diamond_weight   = $request->diamond_weight;
        $product->no_of_stone      = $request->no_of_stone;
        $product->stone_weight     = $request->stone_weight;
        $product->earring_weight   = $request->earring_weight;
        $product->pendant_weight   = $request->pendant_weight;
        $product->diamond_cut      = $request->diamond_cut;
        $product->diamond_clarity  = $request->diamond_clarity;
        $product->color            = $request->color;
        $product->meta_title       = $request->meta_title ?? null;
        $product->meta_description = $request->meta_description ?? null;
        $product->keyword          = $request->keyword ?? null;
        $product->long_description = $request->long_description;
        $product->short_description = $request->short_description ?? null;
        $product->image_type       = $request->image_type;
        $product->status           = $request->has('status') ? 1 : 0;

        /* ---------------- Image Handling ---------------- */
        if ($request->image_type == '1') {
            $gallery       = [];
            $thumbnailPath = null;

            $galleryDir   = public_path('products/gallery');
            $thumbnailDir = public_path('products/thumbnails');
            if (!File::exists($galleryDir))   File::makeDirectory($galleryDir, 0755, true);
            if (!File::exists($thumbnailDir)) File::makeDirectory($thumbnailDir, 0755, true);

            // Current images already on the product
            $currentImages = json_decode($product->gallery_images ?? '[]', true);

            /* ----- Handle Deleted Images ----- */
            $deletedIndexes = $request->input('delete_images', []);
            foreach ($currentImages as $index => $path) {
                if (in_array($index, $deletedIndexes)) {
                    if (File::exists(public_path($path))) {
                        File::delete(public_path($path));
                    }
                    $thumbPath = public_path('products/thumbnails/thumb_' . basename($path));
                    if (File::exists($thumbPath)) {
                        File::delete($thumbPath);
                    }
                    unset($currentImages[$index]);
                }
            }

            /* ----- Determine Final Order from Drag & Drop ----- */
            // Start with the list of images the form says still exist
            $existingImages = $request->input('existing_images', []);

            // If the hidden drag-drop order is present, use that order
            if ($request->filled('image_order')) {
                $newOrder = json_decode($request->image_order, true);
                // keep only those still present after deletions
                $existingImages = array_values(array_intersect($newOrder, $existingImages));
            }

            // Add back the retained images in chosen order
            foreach ($existingImages as $img) {
                $gallery[] = $img;
            }

            /* ----- Handle New Uploads ----- */
            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $index => $image) {
                    // $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                    // $galleryPath = $image->move($galleryDir, $filename);
                    // $relativeGalleryPath = 'products/gallery/' . $filename;
                    // $gallery[] = $relativeGalleryPath;
                    $extension = strtolower($image->getClientOriginalExtension());
                    $allowedImageTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    $allowedVideoTypes = ['mp4', 'webm', 'ogg'];

                    $filename = time() . '_' . Str::random(10) . '.' . $extension;
                    $relativeGalleryPath = 'products/gallery/' . $filename;
                    $fullPath = $galleryDir . '/' . $filename;

                    $image->move($galleryDir, $filename);
                    $gallery[] = $relativeGalleryPath;

                    // Save thumbnail only for images
                    if ((int)$request->thumbnail_index === (count($gallery) - 1) && in_array($extension, $allowedImageTypes)) {
                        $thumbName = 'thumb_' . $filename;
                        File::copy($fullPath, $thumbnailDir . '/' . $thumbName);
                        $thumbnailPath = 'products/thumbnails/' . $thumbName;
                    }
                }
            }

            /* ----- Ensure a Thumbnail Exists ----- */
            if (!$thumbnailPath && isset($gallery[$request->thumbnail_index])) {
                $selected = $gallery[$request->thumbnail_index];
                $srcPath  = public_path($selected);
                $thumbName = 'thumb_' . basename($selected);
                $destPath = public_path('products/thumbnails/' . $thumbName);
                if (file_exists($srcPath)) {
                    File::copy($srcPath, $destPath);
                    $thumbnailPath = 'products/thumbnails/' . $thumbName;
                }
            }

            // Final assignment
            $product->gallery_images = json_encode($gallery);
            $product->thumbnail      = $thumbnailPath ?? null;
        } else {
            // Not using uploaded images
            $product->gallery_images = null;
            $product->thumbnail      = null;
        }

        $product->save();

        return redirect()
            ->route('admin.products')
            ->with('success', 'Product updated successfully.');
    }


    public function deleteProduct($id)
    {
        $product = Product::find($id);

        if ($product) {
            $user1 = Auth::user();

            $log = new Log();
            $log->user_id = $user1->id;
            $log->module = 'Products';
            $log->log = 'Product (' . $product->name . ') Deleted by ' . $user1->name;
            $log->save();

            $product->delete();

            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error'], 404);
    }

    public function importExcel(Request $request)
    {
        if ($request->hasFile('import_file')) {
            $import = Excel::import(new ProductsImport, $request->import_file->getRealPath(), null, \Maatwebsite\Excel\Excel::XLSX);
            if (isset($import)) {
                return redirect()->route('admin.products')->with('success', 'Products Imported Successfully.');
            }
            return redirect()->back()->with('error', 'Something Went to Wrong.');
        }
    }







    public function deleteImage(Request $request)
    {
        $request->validate([
            'type' => 'required|in:thumbnail,gallery',
            'image' => 'required|string',
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::find($request->product_id);

        if ($request->type === 'thumbnail') {
            $imagePath = public_path('products/' . $product->thumbnail);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
            $product->thumbnail = null;
            $product->save();
            return response()->json(['status' => true, 'message' => 'Thumbnail deleted']);
        }

        if ($request->type === 'gallery') {
            $gallery = json_decode($product->gallery_images, true);
            if (($key = array_search($request->image, $gallery)) !== false) {
                $imagePath = public_path('products/gallery/' . $request->image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
                unset($gallery[$key]);
                $product->gallery_images = json_encode(array_values($gallery)); // reindex
                $product->save();
            }
            return response()->json(['status' => true, 'message' => 'Gallery image deleted']);
        }

        return response()->json(['status' => false, 'message' => 'Invalid request']);
    }
}
