<?php

namespace App\Http\Controllers;

use App\Models\transaction;

class LaporanController extends Controller
{
    public function index()
    {
        $transactions = transaction::with(['customer', 'service'])->get();

        return view('laporan.index', compact('transactions'));
    }
}
