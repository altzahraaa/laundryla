<?php

namespace App\Http\Controllers;

use App\Models\transaction; // Pastikan nama model sesuai (huruf kecil/besar)
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;

class transactionController extends Controller
{
    // =====================
    // INDEX
    // =====================
    public function index()
    {
        $transactions = transaction::with(['customer', 'service'])
            ->latest()
            ->paginate(10);

        return view('transaction.index', compact('transactions'));
    }

    // =====================
    // CREATE
    // =====================
    public function create()
    {
        $user = auth()->user();
        $services = Service::all();

        if ($user->role === 'customer') {
            return view('transaction.create_customer', compact('services'));
        }

        $customers = Customer::all();

        return view('transaction.create', compact('customers', 'services'));
    }

    // =====================
    // STORE
    // =====================
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'qty'        => 'required|numeric|min:1',
        ]);

        $user = auth()->user();

        if ($user->role === 'customer') {
            $customer = Customer::where('user_id', $user->id)->first();

            if (!$customer) {
                $customer = Customer::create([
                    'user_id' => $user->id,
                    'nama_customer' => $user->name ?? 'Customer',
                    'no_hp' => '08' . rand(1000000000, 9999999999),
                    'alamat' => '-'
                ]);
            }
        } else {
            if ($request->filled('customer_id')) {
                $customer = Customer::find($request->customer_id);
                if (!$customer) {
                    return back()->with('error', 'Customer tidak ditemukan.');
                }
            } else {
                $request->validate([
                    'nama_customer' => 'required|string|max:255',
                    'no_hp'         => 'required|string|max:20',
                    'alamat'        => 'required|string',
                ]);

                $customer = Customer::create([
                    'nama_customer' => $request->nama_customer,
                    'no_hp'         => $request->no_hp,
                    'alamat'        => $request->alamat,
                ]);
            }
        }

        $service = Service::findOrFail($request->service_id);
        $total = $service->harga * $request->qty;

        transaction::create([
            'customer_id' => $customer->id,
            'service_id'  => $service->id,
            'qty'         => $request->qty,
            'harga'       => $service->harga,
            'total'       => $total,
            'status'      => 'proses',
        ]);

        return $user->role === 'customer'
            ? redirect()->route('dashboard')->with('success', 'Pesanan berhasil dibuat')
            : redirect()->route('transaction.index')->with('success', 'Transaksi berhasil dibuat');
    }

    // =====================
    // SHOW (Solusi Error 2)
    // =====================
    public function show($id)
    {
        $transaction = transaction::with(['customer', 'service'])->findOrFail($id);
        return view('transaction.show', compact('transaction'));
    }

    // =====================
    // EDIT (Solusi Error 1)
    // =====================
    public function edit($id)
    {
        $transaction = transaction::findOrFail($id);
        $customers = Customer::all();
        $services = Service::all();

        return view('transaction.edit', compact('transaction', 'customers', 'services'));
    }

    // =====================
    // UPDATE
    // =====================
    public function update(Request $request, $id)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'qty'        => 'required|numeric|min:1',
            'status'     => 'required|in:proses,diambil,selesai', // Sesuaikan status Anda
        ]);

        $transaction = transaction::findOrFail($id);
        $service = Service::findOrFail($request->service_id);

        $transaction->update([
            'customer_id' => $request->customer_id ?? $transaction->customer_id,
            'service_id'  => $request->service_id,
            'qty'         => $request->qty,
            'harga'       => $service->harga,
            'total'       => $service->harga * $request->qty,
            'status'      => $request->status,
        ]);

        return redirect()->route('transaction.index')->with('success', 'Transaksi berhasil diperbarui');
    }

    // =====================
    // DESTROY
    // =====================
    public function destroy($id)
    {
        $transaction = transaction::findOrFail($id);
        $transaction->delete();

        return redirect()->route('transaction.index')->with('success', 'Transaksi berhasil dihapus');
    }
}
