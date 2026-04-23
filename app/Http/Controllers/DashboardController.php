<?php

namespace App\Http\Controllers;

use App\Models\transaction;
use App\Models\Customer;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // =====================
        // DASHBOARD CUSTOMER
        // =====================
        if ($user->role === 'customer') {

            $customer = Customer::where('user_id', $user->id)->first();

            $transactions = collect();

            if ($customer) {
                $transactions = transaction::with('service')
                    ->where('customer_id', $customer->id)
                    ->latest()
                    ->get();
            }

            return view('dashboard_customer', compact('transactions'));
        }

        // =====================
        // DASHBOARD ADMIN
        // =====================
        $totaltransaction  = transaction::count();
        $totalProses     = transaction::where('status', 'proses')->count();
        $totalSelesai    = transaction::where('status', 'selesai')->count();
        $totalPendapatan = transaction::where('status', 'selesai')->sum('total');

        return view('dashboard', compact(
            'totaltransaction',
            'totalProses',
            'totalSelesai',
            'totalPendapatan'
        ));
    }
}
