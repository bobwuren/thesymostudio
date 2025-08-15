<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
class DashboardController extends Controller
{
    public function index()
    {
             $userCount = User::count();
    $latestUsers = User::latest()->take(5)->get();
           // dd($userCount, $latestUsers);
                $userCount = User::count();
                $latestUsers = User::latest()->take(5)->get();

        return view('admin.admindashboard',[
            'userCount' => $userCount,
            'latestUsers' => $latestUsers,
            'projectCount' => Project::count(),
        ]);
    }
}
