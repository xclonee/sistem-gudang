<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::latest()->paginate(10);
        return view('customer.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required|string|max:255',
            'telepon'=>'nullable|string|max:20',
            'email'=>'nullable|email|unique:customers,email|max:255',
            'alamat'=>'nullable|string',
        ]);

        Customer::create($request->all());
        return redirect()->route('customers.index')->with('success','Customer berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit',compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'nama'=>'required|string|max:255',
            'telepon'=>'nullable|string|max:20',
            'email'=>'nullable|email|max:255',
            'alamat'=>'nullable|string',
        ]);

        $customer->update($request->all());
        return redirect()->route('customers.index')->with('success','customer berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect() ->route('customers.index')->with('success','Customer berhasil dihapus!');
    }
}
