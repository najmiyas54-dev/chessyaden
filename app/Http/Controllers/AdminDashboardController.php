<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Outlet;
use App\Model\Paket;
use App\Models\Member;
use App\Models\Transaksi;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $dataCounts = [
            'users' => User::count(),
            'outlets' =? Outlet::count(),
            'members' => Member::count(),
            'pakets' => Paket::count();
        ];

        return view('dashboard-admin', compact('datacount'));
    }
}