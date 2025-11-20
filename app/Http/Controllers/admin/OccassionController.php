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
use Illuminate\Support\Str;

class OccassionController extends Controller
{

    public function __construct() {
        $setting=Setting::first();
        $user = User::first();
        view()->share('setting', $setting);
    }


    public function occassion(){
        $occassions = Occassion::orderBy('id','Desc')->get();
        $page  = 'Occassion';
        $icon  = 'occassion.png';
        if(Auth::user()->role == 1){
            return view('admin.occassion.occassion',compact('page','icon','occassions'));
        }else{
            return redirect()->route('admin');
        }
    }


    public function addOccassion(Request $req){
        return view('admin.occassion.add_occassion');

    }


    public function addOccassionData(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:occassions,name',
            'slug' => 'required|string|max:255|unique:occassions,slug', // Make sure slug is unique
        ]);

        $occassion          = new Occassion();
        $occassion->name    = $request['name'];
        $occassion->slug    = $request['slug'];
        $occassion->status  = 1;
        $occassion->active  = 1;
        $occassion->save();

        return redirect()->route('admin.occassion')->with('success', 'Occasion added successfully!');
    }

    // edit occassion
    public function editOccassion($id)
    {
        $occassion = Occassion::findOrFail($id);
        return view('admin.occassion.edit_occassion', compact('occassion'));
    }


    // Update the occasion in the database
    public function updateOccassion(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:occassions,slug,' . $request->id,
        ]);

        $occassion = Occassion::findOrFail($request->id);
        $occassion->name = $request->name;
        $occassion->slug = $request->slug;
        $occassion->status = $request->has('status') ? 1 : 0;
        $occassion->save();

        return redirect()->route('admin.occassion')->with('success', 'Occassion updated successfully.');
    }


    public function deleteOccassion($id)
    {
        // $occassion = Occassion::find($id);

        // if ($occassion) {
        //     $occassion->delete();
        //     return response()->json(['success' => true]);
        // }

        // return response()->json(['success' => false, 'message' => 'Occasion not found']);

        $occassion = Occassion::find($id);

            // Check if the Occassion exists
            if ($occassion) {
                try {
                    // Attempt to delete the Occassion
                    $occassion->delete();
                    return response()->json(['success' => true, 'message' => 'Occassion deleted successfully.']);
                } catch (\Exception $e) {
                    // In case of any error (e.g., foreign key constraint issue)
                    return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
                }
            }

            // If Occassion with the provided ID doesn't exist
            return response()->json(['success' => false, 'message' => 'Occassion not found']);
    }


    // public function deleteProduct($id){
    //     $product = Product::where('id',$id)->first();
    //     $product->active = 0;
    //     $user1 = User::where('id',Auth::user()->id)->first();
    //     $log = new Log();
    //     $log->user_id   = Auth::user()->name;
    //     $log->module    = 'Products';
    //     $log->log       = 'Product ('.$product->name .') Deleted by '.$user1->name;
    //     $log->save();
    //     $product->save();
    //     return 1;
    // }



}
