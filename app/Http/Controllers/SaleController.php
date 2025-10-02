<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Service;
use App\Models\Account;
use App\Models\Client;
use App\Models\Profile;
use Illuminate\Http\Request;

use App\Models\Service;
use App\Models\Account;
use App\Models\Client;
use App\Models\Profile;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function create(Request $request)
    {
        $services = Service::all();
        $selectedService = null;
        $accounts = collect();
        $clients = Client::all();
        $selectedProfile = null;

        if ($request->has('profile_id')) {
            $selectedProfile = Profile::with('account.service')->findOrFail($request->profile_id);
            $selectedService = $selectedProfile->account->service;
        } elseif ($request->has('service_id')) {
            $selectedService = Service::findOrFail($request->service_id);
            $accounts = Account::where('service_id', $selectedService->id)
                ->whereHas('profiles', function ($query) {
                    $query->whereNull('client_id');
                })
                ->with(['profiles' => function ($query) {
                    $query->whereNull('client_id');
                }])
                ->get();
        }

        return view('sales.create', compact('services', 'selectedService', 'accounts', 'clients', 'selectedProfile'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'profile_id' => ['required', 'exists:profiles,id'],
            'client_id' => ['required', 'exists:clients,id'],
            'profile_name' => ['required', 'string', 'max:255'],
            'pin' => ['nullable', 'string', 'max:255'],
            'due_at' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        try {
            DB::beginTransaction();

            $profile = Profile::findOrFail($request->profile_id);

            if ($profile->client_id) {
                return back()->withErrors(['profile_id' => 'Este perfil ya ha sido vendido.']);
            }

            $profile->update([
                'client_id' => $request->client_id,
                'name' => $request->profile_name,
                'pin' => $request->pin,
                'due_at' => $request->due_at,
            ]);

            $sale = Sale::create([
                'profile_id' => $profile->id,
                'client_id' => $request->client_id,
                'user_id' => auth()->id(),
                'amount' => $request->amount,
                'due_at' => $request->due_at,
            ]);

            $sale->transactions()->create([
                'description' => "Venta de perfil {$profile->name} a {$profile->client->name}",
                'amount' => $request->amount,
                'type' => 'income',
            ]);

            DB::commit();

            return redirect()->route('dashboard')->with('success', 'Venta realizada con éxito.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Ocurrió un error al procesar la venta.']);
        }
    }
}
