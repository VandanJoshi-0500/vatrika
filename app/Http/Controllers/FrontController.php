<?php

namespace App\Http\Controllers;

// use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use App\Models\Log;
use App\Models\Page;
use Carbon\Carbon;
use App\Models\RoleUser;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\Gender;
use App\Models\Banner;
use App\Models\Subscriber;
use App\Models\ContactInquiry;
use App\Models\CatalogRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Cache;
use URL;
use Nnjeim\World\World;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\Validator;
use App\Mail\CatalogRequestMail;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormSubmitted;
use App\Mail\ContactUsMail;
use Illuminate\Support\Str;
use App\Models\Subcategory;
use App\Mail\ContactFormUserMail;
use App\Mail\ContactFormAdminMail;
use Illuminate\Auth\Events\Registered;
use App\Mail\AdminNewUserNotification;
use App\Mail\CatalogRequestUserMail;
use App\Mail\CatalogRequestAdminMail;
use App\Mail\UserNewsletterMail;
use App\Mail\AdminNewsletterMail;

class FrontController extends Controller
{
    public function __construct()
    {
        $setting = Setting::first();
        if (Cache::has('Categories')) {
            $categories = Cache::get('Categories');
        } else {
            $categories = Category::where('status', 1)->where('active', 1)->orderBy('order_id', 'asc')->get();
            Cache::put('Categories', $categories, now()->addDays(2));
        }
        if (Cache::has('Collections')) {
            $collections = Cache::get('Collections');
        } else {
            $collections = Collection::where('status', 1)->where('active', 1)->orderBy('order_no', 'asc')->get();
            Cache::put('Collections', $collections, now()->addDays(2));
        }
        if (Cache::has('fine_jewelry')) {
            $fine_jewelry = Cache::get('fine_jewelry');
        } else {
            $fine_jewelry = Collection::where('parent', 3)->where('status', 1)->where('active', 1)->orderBy('order_no', 'asc')->get();
            Cache::put('fine_jewelry', $fine_jewelry, now()->addDays(2));
        }
        if (Cache::has('victorian_jewelry')) {
            $victorian_jewelry = Cache::get('victorian_jewelry');
        } else {
            $victorian_jewelry = Collection::where('parent', 4)->where('status', 1)->where('active', 1)->orderBy('order_no', 'asc')->get();
            Cache::put('victorian_jewelry', $victorian_jewelry, now()->addDays(2));
        }









        //{RINGS FINAL}
        if (Cache::has('RingsSubCategories')) {
            $ringsubcategories = Cache::get('RingsSubCategories');
        } else {
            // Fetch category
            $ringsCategory = Category::where('name', 'Rings')->first();
            $ringsubcategories = [];

            // If category exists, fetch subcategories
            if ($ringsCategory) {
                $ringsubcategories = SubCategory::where('category_id', $ringsCategory->id)
                    ->where('status', 1)
                    ->orderBy('id','asc')
                    ->get();

                // Store in cache for 2 days
                Cache::put('RingsSubCategories', $ringsubcategories, now()->addDays(2));
            }
        }





        //{EARRINGS FINAL}
        $earringsCategory = Category::where('name', 'earrings')->first();
        $earringsubcategories = SubCategory::where('category_id', $earringsCategory ->id)
                ->where('status', 1)
                ->orderBy('id','asc')
                ->get();


        // if (Cache::has('EarringsSubCategories')) {
        //     $earringsubcategories = Cache::get('EarringsSubCategories');
        // } else {
        //     // Fetch category
        //     $earringsCategory = Category::where('name', 'earrings')->first();

        //     $earringsubcategories = [];

        //     // If category exists, fetch subcategories
        //     if ($earringsCategory) {
        //         $earringsubcategories = SubCategory::where('category_id', $earringsCategory ->id)
        //             ->where('status', 1)
        //             ->orderBy('name')
        //             ->get();

        //         // Store in cache for 2 days
        //         Cache::put('EarringsSubCategories', $earringsubcategories, now()->addDays(2));
        //     }
        // }


        //{PENDANT FINAL}
        if (Cache::has('PendantSubCategories')) {
            $pendantsubcategories = Cache::get('PendantSubCategories');
        } else {
            // Fetch category
            $pendantCategory = Category::where('name', 'Pendants')->first();
            $pendantsubcategories = [];

            // If category exists, fetch subcategories
            if ($pendantCategory) {
                $pendantsubcategories = SubCategory::where('category_id', $pendantCategory->id)
                    ->where('status', 1)
                    ->orderBy('id','asc')
                    ->get();

                // Store in cache for 2 days
                Cache::put('PendantSubCategories', $pendantsubcategories, now()->addDays(2));
            }
        }



        //{BRACLETS FINAL}
        if (Cache::has('BracletsSubCategories')) {
            $bracletsubcategories = Cache::get('BracletsSubCategories');
        } else {
            // Fetch category
            $bracletsCategory = Category::where('name', 'Bracelets')->first();
            $bracletsubcategories = [];

            // If category exists, fetch subcategories
            if ($bracletsCategory) {
                $bracletsubcategories = SubCategory::where('category_id', $bracletsCategory->id)
                    ->where('status', 1)
                    ->orderBy('id','asc')
                    ->get();

                // Store in cache for 2 days
                Cache::put('BracletsSubCategories', $bracletsubcategories, now()->addDays(2));
            }
        }


        //{NECKLACE FINAL}
        if (Cache::has('NecklacesSubCategories')) {
            $necklacesubcategories = Cache::get('NecklacesSubCategories');
        } else {
            // Fetch category
            $necklacesCategory = Category::where('name', 'Necklace Set')->first();
            $necklacesubcategories = [];

            // If category exists, fetch subcategories
            if ($necklacesCategory) {
                $necklacesubcategories = SubCategory::where('category_id', $necklacesCategory->id)
                    ->where('status', 1)
                    ->orderBy('id','asc')
                    ->get();

                // Store in cache for 2 days
                Cache::put('NecklacesSubCategories', $necklacesubcategories, now()->addDays(2));
            }
        }


        //{BANGLE FINAL}
        if (Cache::has('BanglesSubCategories')) {
            $banglesubcategories = Cache::get('BanglesSubCategories');
        } else {
            // Fetch category
            $banglesCategory = Category::where('name', 'Bangles')->first();
            $banglesubcategories = [];

            // If category exists, fetch subcategories
            if ($banglesCategory) {
                $banglesubcategories = SubCategory::where('category_id', $banglesCategory->id)
                    ->where('status', 1)
                    ->orderBy('name')
                    ->get();

                // Store in cache for 2 days
                Cache::put('BanglesSubCategories', $banglesubcategories, now()->addDays(2));
            }
        }


        foreach ($categories as $key => $category) {
            $categoryData = Category::where('slug', $category->slug)->where('status', 1)->where('active', 1)->first();
            if (isset($categoryData)) {
                $products = Product::where('category_id', $categoryData->id)->where('status', 1)->where('active', 1)->whereNot('thumbnail', '')->orderBy('id', 'desc')->get();

                if (!blank($products)) {
                    $collect = [];
                    foreach ($products as $pr) {
                        if (!in_array($pr->collection, $collect)) {
                            array_push($collect, $pr->collection);
                        }
                    }
                    $cols = [];
                    if (!empty($collect)) {
                        foreach ($collect as $key => $col) {

                            $coll = Collection::where('id', $col)->first();
                            if ($coll) {
                                $cols[$key]['image'] = $coll->image;
                                $cols[$key]['name'] = $coll->name;
                                $cols[$key]['image_type'] = $coll->image_type;
                                $cols[$key]['id'] = $coll->id;
                                $cols[$key]['slug'] = $coll->slug;
                            }
                        }
                    }
                } else {
                    $cols = [];
                }
                $category[$category->slug] = $cols;
            }
        }

        view()->share('setting', $setting);
        view()->share('categories', $categories);
        view()->share('ringsubcategories', $ringsubcategories);
        view()->share('earringsubcategories', $earringsubcategories);
        view()->share('pendantsubcategories', $pendantsubcategories);
        view()->share('bracletsubcategories', $bracletsubcategories);
        view()->share('necklacesubcategories', $necklacesubcategories);
        view()->share('banglesubcategories', $banglesubcategories);
        view()->share('fine_jewelry', $fine_jewelry);
        view()->share('victorian_jewelry', $victorian_jewelry);
    }

    public function index()
    {
        $mainbanner1 = Banner::where('active', 1)->where('order_no', 1)->first();
        $mainbanner2 = Banner::where('active', 1)->where('order_no', 2)->first();
        $mainbanner3 = Banner::where('active', 1)->where('order_no', 3)->first();
        $mainbanner4 = Banner::where('active', 1)->where('order_no', 4)->first();
        $secondarybanner = Banner::where('active', 1)->where('order_no', 5)->first();
        $collections_product = Collection::where('status', 1)
            ->where('active', 1)
            ->with('productDetail')
            ->get();
        return view('frontend.pages.home', compact('banner1','banner2','banner3', 'banner4','secondarybanner','collections_product'));
    }
    public function indexnewdemo()
    {
        $banners = Banner::where('status', 1)->where('active', 1)->get();
        $collections_product = Collection::where('status', 1)
            ->where('active', 1)
            ->with('productDetail')
            ->get();
        return view('frontend.pages.home', compact('banners', 'collections_product'));
    }


    public function login()
    {
        return view('frontend.auth.login');
    }


    public function loginPost(Request $request)
    {
        $input = $request->all();
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        // Dynamically determine if we are using email or phone
        $fieldType = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        // Attempt login with the field type
        $credentials = $request->only($fieldType, 'password');

        if (Auth::attempt([$fieldType => $input['email'], 'password' => $input['password']])) {

            $user = Auth::user();
            $role = $user->role;

            // Update last login details
            $user->update([
                'last_login_at' => Carbon::now()->toDateTimeString(),
                'last_login_ip' => $request->getClientIp()
            ]);

            if ($user->status == 1) {
                // Log user login event
                $log = new Log();
                $log->user_id = Auth::user()->id; // User ID should be logged
                $log->module = 'Login';
                $log->log = $user->name . ' Logged in Successfully';
                $log->save();

                // Redirect based on role
                if ($role == 3) {
                    return redirect()->route('home')->with('loginSuccess', 'Successfully logged in!');
                } else {
                    // Logout user if not the correct role
                    Auth::logout();
                    return redirect()->route('user.login')
                        ->withErrors(['message' => 'Login details are not valid']);
                }
            } else {
                // Deactivated account
                Auth::logout();
                return redirect()->route('user.login')
                    ->withErrors(['message' => 'Your account has been deactivated. Please contact the administrator.']);
            }
        }

        // Invalid credentials
        return redirect()->route('user.login')
            ->withErrors(['message' => 'Invalid email or password'])
            ->withInput();
    }

    // register route
    public function register(Request $request)
    {
        return view('frontend.auth.register');
    }

    // register post route
    public function registerPost(Request $request)
    {
        // Validating input data
        $validated = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|numeric',
            'password' => 'required|min:6',
            'confirm_password' => 'required|same:password',
        ]);

        // Create a new User instance and save it to the database
        $user = new User();
        $user->name = $request->first_name . ' ' . $request->last_name; // Full name
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->role = 3;  // Assuming '3' is the user role id
        $user->password = Hash::make($request->password); // Hash the password
        $user->status = 1;  // Set user status (e.g., 1 = active)
        $user->save();

        // Assign a role to the user (assuming 'role_user' table exists for many-to-many relationship)
        $userrole = new RoleUser();
        $userrole->user_id = $user->id;
        $userrole->role_id = 3; // Assuming '3' is the user role id
        $userrole->save();

        // Flash a success message
        Session::flash('register', 'Registered Successfully!');

        // Redirect to the login page
        return redirect()->route('user.login');
    }

    public function userlogout(Request $request) {
        Auth::logout();
        return redirect('/login');
    }



    public function forgetPassword()
    {
        return view('frontend.auth.forgot_password');
    }

    function forgetPasswordPost(Request $request)
    {
        $request->validate([
            'email' => "required|email|exists:users",
        ]);

        $token = Str::random(64);
        $user = User::where("email", $request->email)->first();

        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        Mail::send("emails.forget-password", ['token' => $token, 'user' => $user], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject("Reset Password");
        });

        return redirect()->to(route("forget.password"))->with("success", "We have send you an email to reset password.");
    }

    function resetPassword($token)
    {

        return view('frontend.auth.new-password1', compact('token'));
    }


    function resetPasswordPost(Request $request)
    {

        $request->validate([
            "email" => 'required|email|exists:users',
            "password" => 'required|string|min:6|confirmed',
            "password_confirmation" => 'required'
        ]);

        $updatePassword = DB::table('password_reset_tokens')
            ->where([
                "email" => $request->email,
                "token" => $request->token
            ])->first();

        if (!$updatePassword) {
            return redirect()->to(route('reset.password'))->with("error", "invalid ");
        }

        User::where("email", $request->email)
            ->update(["password" => Hash::make($request->password)]);

        DB::table('password_reset_tokens')
            ->where(["email" => $request->email])->delete();

        return redirect()->to(route("user.login"))->with("success", "Password reset Successfully");
    }


    // public function error_404()
    // {
    //     return view('frontend.404');
    // }

    public function error()
    {
        return view('frontend.pages.error');
    }


    public function newsletter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('newsletter_error', 'Please enter a valid email address.');
        }

        $email = $request->email;

        if (Subscriber::where('email', $email)->exists()) {
            return redirect()->back()->with('newsletter_error', 'You are already subscribed to our newsletter!');
        }

        $subscriber = new Subscriber();
        $subscriber->email  = $email;
        $subscriber->status = 1;
        $subscriber->active = 1;
        $subscriber->save();

        Mail::to(env('ADMIN_MAIL_RECEIVE_ID'))->send(new AdminNewsletterMail($subscriber));
        // Short delay
        sleep(1); // wait 1 second

        // Send confirmation email to user
        Mail::to($subscriber->email)->send(new UserNewsletterMail($subscriber));

        return redirect()->back()->with('newsletter_success', 'Thank you for subscribing to our Newsletter!');
    }


    public function reloadCaptcha()
    {
        return response()->json(['captcha' => captcha_img('flat')]);
    }


    public function submitContactForm(Request $request)
    {
        // Validate incoming request
        $validated = $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'required|email',
            'message' => 'required',
            'number' => 'required|unique:contact_inquiries,number',
            // 'verification_code' => 'required|captcha',
        ]);

        // Save to database
        $inquiry = new ContactInquiry();
        $inquiry->firstname = $request->firstname;
        $inquiry->lastname = $request->lastname;
        $inquiry->email = $request->email;
        $inquiry->message = $request->message;
        $inquiry->number = $request->number;
        $inquiry->status = 1;
        $inquiry->active = 1;
        $inquiry->save();

        // Send confirmation email to the user
        // Mail::to($request->email)->send(new ContactUsMail($validated));

        // Send email to user
        Mail::to($inquiry->email)->send(new ContactFormUserMail($inquiry));


        // Send email to admin
        $adminEmail = env('ADMIN_MAIL_RECEIVE_ID');
        if ($adminEmail) {
            Mail::to($adminEmail)->send(new ContactFormAdminMail($inquiry));
        } else {
            Log::warning('Admin email not configured');
        }


        // Set flash message and redirect
        return redirect()->back()->with('submitted', 'Thanks for contacting us. We will get back to you soon.');
    }



    public function productDetails($category, $slug)
    {
        try {
            // Find product by slug and ensure it's active
            $product = Product::where('slug', $slug)
                ->where('status', 1)
                ->where('active', 1)
                ->first();

            if ($product) {
                // Optionally check if category matches the product's actual category
                if ($product->category && $product->category->slug !== $category) {
                    // Redirect to the correct category slug if mismatched
                    return redirect()->route('product.details', [
                        'category' => $product->category->slug,
                        'slug' => $product->slug,
                    ]);
                }

                $id = $product->id;
                return view('frontend.pages.product-detail', compact('id', 'product'));
            } else {
                return redirect()->route('error');
            }
        } catch (\Exception $e) {
            return redirect()->route('error');
        }
    }


    public function all_productDetails(Request $request)
    {
        try {
            $per_page = $request->get('per_page', 24);
            $category_ids = $request->get('chk', []);
            $gender_ids = $request->get('gender_chk', []);
            $sort = $request->get('sort', 'newest');
            $order_by = 'created_at';
            $order = $sort === 'oldest' ? 'asc' : 'desc';
            $shopbreadcrumbimage = Banner::where('active', 1)->where('order_no', 6)->first();


            $query = Product::where('status', 1)->where('active', 1);

            if (!empty($category_ids)) {
                $query->whereIn('category_id', $category_ids);
            }

            if (!empty($gender_ids)) {
                $query->whereIn('gender_id', $gender_ids);
            }

            $products = $query->orderBy($order_by, $order)->paginate($per_page)->appends([
                'per_page' => $per_page,
                'chk' => $category_ids,
                'gender_chk' => $gender_ids,
                'sort' => $sort,
            ]);

            $count = $products->total();
            $pro_collections = Collection::where('status', 1)->where('active', 1)->orderBy('name', 'asc')->get();
            $pro_categories = Category::where('status', 1)->where('active', 1)->orderBy('name', 'asc')->get();
            $genders = Gender::where('status', 1)->where('active', 1)->orderBy('id', 'asc')->get();

            if ($request->ajax()) {
                return view('frontend.pages.all-products-listing', compact('products', 'count', 'pro_categories', 'pro_collections', 'genders','shopbreadcrumbimage'))->render();
            }

            return view('frontend.pages.all-products-listing', compact('products', 'count', 'pro_categories', 'pro_collections', 'genders','shopbreadcrumbimage'));
        } catch (\Exception $e) {
            return redirect()->route('error');
        }
    }



    // public function viewcategory($slug)
    // {
    //     try {
    //         if (Category::where('slug', $slug)->exists()) {
    //             $perPage = request()->get('per_page', 24);
    //             $category = Category::where('slug', $slug)->first();
    //             $slug = $category->slug;

    //             // Start query
    //             $query = Product::where('category_id', $category->id)
    //                 ->where('status', '1')
    //                 ->where('active', '1');

    //             // Sorting logic
    //             $sort = request()->get('sort', 'newest');
    //             if ($sort === 'newest') {
    //                 $query->orderBy('created_at', 'desc');
    //             } elseif ($sort === 'oldest') {
    //                 $query->orderBy('created_at', 'asc');
    //             }

    //             $products = $query->paginate($perPage);

    //             $count = $products->total();
    //             $pro_categories = Category::where('status', 1)->where('active', 1)->orderBy('name', 'asc')->get();

    //             // You may want to pass $genders to your view as well
    //             $genders = Gender::where('status', 1)->get();

    //             return view('frontend.pages.category-products-listing', compact('count', 'category', 'products', 'pro_categories', 'slug', 'genders'));
    //         } else {
    //             return view('frontend.pages.error');
    //         }
    //     } catch (\Exception $e) {
    //         return redirect()->route('error');
    //     }
    // }


    // public function viewSubcategory($category_slug, $subcategory_slug)
    // {
    //     try {
    //         // Check if both category and subcategory exist
    //         $category = Category::where('slug', $category_slug)->first();
    //         $subcategory = SubCategory::where('slug', $subcategory_slug)->first();

    //         if (!$category || !$subcategory) {
    //             return view('frontend.pages.error');
    //         }

    //         $perPage = request()->get('per_page', 24);
    //         $sort = request()->get('sort', 'newest');

    //         // Start product query for this subcategory
    //         $query = Product::where('subcategory_id', $subcategory->id)
    //             ->where('status', 1)
    //             ->where('active', 1);

    //         // Sorting
    //         if ($sort === 'newest') {
    //             $query->orderBy('created_at', 'desc');
    //         } elseif ($sort === 'oldest') {
    //             $query->orderBy('created_at', 'asc');
    //         }

    //         $products = $query->paginate($perPage);
    //         $count = $products->total();

    //         $pro_categories = Category::where('status', 1)->where('active', 1)->orderBy('name', 'asc')->get();
    //         $genders = Gender::where('status', 1)->get();

    //         return view('frontend.pages.category-products-listing', compact(
    //             'count',
    //             'category',
    //             'subcategory',
    //             'products',
    //             'pro_categories',
    //             'genders',
    //             'category_slug',
    //             'subcategory_slug'
    //         ));

    //     } catch (\Exception $e) {
    //         return view('frontend.pages.error');
    //     }
    // }





    public function viewcategory($slug)
    {
        try {
            if (Category::where('slug', $slug)->exists()) {
                $perPage = request()->get('per_page', 24);
                $category = Category::where('slug', $slug)->first();
                $slug = $category->slug;

                $query = Product::where('category_id', $category->id)
                    ->where('status', 1)
                    ->where('active', 1);

                // 🔎 material_id filter
                $materialId = request()->get('material_id');
                if ($materialId !== null && $materialId !== '') {
                    $query->where('material_id', $materialId);
                }

                // 🔎 optional: gender filter (if your schema supports it)
                if ($genderIds = request()->get('gender_chk')) {
                    $query->whereIn('gender_id', (array) $genderIds);
                }

                // 🔎 optional: pro category filter (if your schema supports it)
                if ($catIds = request()->get('chk')) {
                    $query->whereIn('pro_category_id', (array) $catIds);
                }

                // Sort
                $sort = request()->get('sort', 'newest');
                $query->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');

                $products = $query->paginate($perPage)->appends(request()->except('page')); // ⬅ preserve query

                $count = $products->total();
                $pro_categories = Category::where('status', 1)->where('active', 1)->orderBy('name', 'asc')->get();
                $genders = Gender::where('status', 1)->get();

                return view('frontend.pages.category-products-listing', compact(
                    'count',
                    'category',
                    'products',
                    'pro_categories',
                    'slug',
                    'genders'
                ));
            }
            return view('frontend.pages.error');
        } catch (\Exception $e) {
            return redirect()->route('error');
        }
    }

    public function viewSubcategory($category_slug, $subcategory_slug)
    {
        try {
            $category = Category::where('slug', $category_slug)->first();
            $subcategory = SubCategory::where('slug', $subcategory_slug)->first();
            if (!$category || !$subcategory) {
                return view('frontend.pages.error');
            }

            $perPage = request()->get('per_page', 24);

            $query = Product::where('subcategory_id', $subcategory->id)
                ->where('status', 1)
                ->where('active', 1);

            // 🔎 material_id filter
            $materialId = request()->get('material_id');
            if ($materialId !== null && $materialId !== '') {
                $query->where('material_id', $materialId);
            }

            // 🔎 optional: gender filter
            if ($genderIds = request()->get('gender_chk')) {
                $query->whereIn('gender_id', (array) $genderIds);
            }

            // 🔎 optional: pro category filter
            if ($catIds = request()->get('chk')) {
                $query->whereIn('pro_category_id', (array) $catIds);
            }

            // Sort
            $sort = request()->get('sort', 'newest');
            $query->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');

            $products = $query->paginate($perPage)->appends(request()->except('page')); // ⬅ preserve query
            $count = $products->total();

            $pro_categories = Category::where('status', 1)->where('active', 1)->orderBy('name', 'asc')->get();
            $genders = Gender::where('status', 1)->get();

            return view('frontend.pages.category-products-listing', compact(
                'count',
                'category',
                'subcategory',
                'products',
                'pro_categories',
                'genders',
                'category_slug',
                'subcategory_slug'
            ));
        } catch (\Exception $e) {
            return view('frontend.pages.error');
        }
    }



    public function search(Request $request)
    {

        $aboutbreadcrumbimage = Banner::where('active', 1)->where('order_no', 10)->first();
        $query = $request->input('query');

        if (!$query) {
            return redirect()->back();
        }

        // ✅ Filters
        $perPage = $request->get('per_page', 24);
        $sort = $request->get('sort', 'newest');


        // ✅ Base query
        // $products = \App\Models\Product::with(['category', 'subcategory'])
        // ->where(function ($q) use ($query) {
        //     $q->where('name', 'LIKE', "%{$query}%")
        //     ->orWhereHas('category', function ($q) use ($query) {
        //         $q->where('name', 'LIKE', "%{$query}%");
        //             })
        //             ->orWhereHas('subcategory', function ($q) use ($query) {
        //                 $q->where('name', 'LIKE', "%{$query}%");
        //             });
        //         })
        //         ->where('status', 1)
        //         ->where('active', 1);
        $products = \App\Models\Product::with(['category', 'subcategory'])
        ->where(function ($q) use ($query) {
            // Partial match for product name
            $q->where('name', 'LIKE', "%{$query}%")

            // Exact match for category name
            ->orWhereHas('category', function ($q) use ($query) {
                $q->whereRaw('LOWER(name) = ?', [strtolower($query)]);
            })

            // Exact match for subcategory name
            ->orWhereHas('subcategory', function ($q) use ($query) {
                $q->whereRaw('LOWER(name) = ?', [strtolower($query)]);
            });
        })
        ->where('status', 1)
        ->where('active', 1);



        // 🔎 material_id filter
        $materialId = request()->get('material_id');
        if ($materialId !== null && $materialId !== '') {
            $products->where('material_id', $materialId);
        }


        // ✅ Sorting logic
        if ($sort === 'oldest') {
            $products->orderBy('id', 'asc');
        } else {
            $products->orderBy('id', 'desc');
        }

        // ✅ Pagination
        $products = $products->paginate($perPage)->appends([
            'query' => $query,
            'per_page' => $perPage,
            'sort' => $sort,
            'material_id' => $materialId,
        ]);

        // ✅ Total count for display
        $count = $products->total();

        return view('frontend.pages.search_results', compact('products', 'query', 'count','aboutbreadcrumbimage'));
    }








}
