<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $accounts = Account::with(['service', 'provider', 'profiles'])->latest()->get();
        return view('accounts.index', compact('accounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $services = \App\Models\Service::all();
        $providers = \App\Models\Provider::all();
        return view('accounts.create', compact('services', 'providers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'billing_date' => ['required', 'date'],
            'provider_id' => ['nullable', 'exists:providers,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $account = Account::create([
            'service_id' => $request->service_id,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'billing_date' => $request->billing_date,
            'provider_id' => $request->provider_id,
            'notes' => $request->notes,
        ]);

        // Create profiles for the account
        $service = \App\Models\Service::find($request->service_id);
        for ($i = 1; $i <= $service->profiles_count; $i++) {
            \App\Models\Profile::create([
                'account_id' => $account->id,
                'name' => 'Perfil ' . $i,
            ]);
        }

        return redirect()->route('accounts.index')->with('success', 'Cuenta y perfiles creados con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Account $account)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Account $account)
    {
        $services = \App\Models\Service::all();
        $providers = \App\Models\Provider::all();
        return view('accounts.edit', compact('account', 'services', 'providers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Account $account)
    {
        $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
            'billing_date' => ['required', 'date'],
            'provider_id' => ['nullable', 'exists:providers,id'],
            'notes' => ['nullable', 'string'],
            'is_hidden' => ['sometimes', 'boolean'],
        ]);

        $data = $request->except('password');
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $data['is_hidden'] = $request->has('is_hidden');

        // Handle service change
        if ($request->service_id != $account->service_id) {
            if ($account->profiles()->whereNotNull('client_id')->exists()) {
                return back()->withErrors(['service_id' => 'No se puede cambiar el servicio de una cuenta que tiene perfiles vendidos.']);
            }

            // Delete old profiles
            $account->profiles()->delete();

            // Create new profiles after update
            $service = \App\Models\Service::find($request->service_id);
            for ($i = 1; $i <= $service->profiles_count; $i++) {
                \App\Models\Profile::create([
                    'account_id' => $account->id,
                    'name' => 'Perfil ' . $i,
                ]);
            }
        }

        $account->update($data);

        return redirect()->route('accounts.index')->with('success', 'Cuenta actualizada con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Account $account)
    {
        if ($account->profiles()->whereNotNull('client_id')->exists()) {
            return back()->withErrors(['error' => 'No se puede eliminar una cuenta que tiene perfiles vendidos.']);
        }

        $account->delete();

        return redirect()->route('accounts.index')->with('success', 'Cuenta eliminada con éxito.');
    }
}
