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
use App\Models\Purity;
use App\Models\Collection;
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

class MaterialController extends Controller
{
    public function __construct() {
        $setting=Setting::first();
        $user = User::first();
        view()->share('setting', $setting);
    }

    public function materials(Request $request){
        $material = DB::table('materials')->orderBy('id', 'desc')->get();
        return view('admin.material.material', compact('material'));
    }
}
