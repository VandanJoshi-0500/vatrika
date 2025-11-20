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
use App\Models\UserGroup;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;

class AppointmentInquiryController extends Controller
{
    public function __construct() {
        $setting=Setting::first();
        $user = User::first();
        view()->share('setting', $setting);
    }
    
    public function appointment(Request $request){
        $page = 'Appointment';
        $icon = 'user.png';
        $appointments = Appointment::all();
        return view('admin.appointment.appointment',compact('icon','page','appointments'));
    }

    public function appointmentView(Request $request, $id = NULL){
        $page = 'Appointment Inquiries';
        $icon = 'user.png';
        $appointment_details = Appointment::findOrFail($id);
        return view('admin.appointment.appointment_view',compact('icon','page','appointment_details'));
    }
}
