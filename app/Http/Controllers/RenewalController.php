<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Profile;
use Illuminate\Http\Request;

use App\Models\Profile;
use App\Models\Renewal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RenewalController extends Controller
{
    public function create(Request $request)
    {
        $profiles = collect();
        $selectedProfile = null;

        if ($request->has('profile_id')) {
            $selectedProfile = Profile::with('client', 'account.service')->findOrFail($request->profile_id);
        } elseif ($request->has('search')) {
            $searchTerm = $request->search;
            $profiles = Profile::whereNotNull('client_id')
                ->where(function ($query) use ($searchTerm) {
                    $query->where('name', 'like', "%{$searchTerm}%")
                        ->orWhereHas('client', function ($q) use ($searchTerm) {
                            $q->where('name', 'like', "%{$searchTerm}%")
                              ->orWhere('whatsapp_number', 'like', "%{$searchTerm}%");
                        })
                        ->orWhereHas('account', function ($q) use ($searchTerm) {
                            $q->where('email', 'like', "%{$searchTerm}%");
                        });
                })
                ->with('client', 'account.service')
                ->get();
        }

        return view('renewals.create', compact('profiles', 'selectedProfile'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'profile_id' => ['required', 'exists:profiles,id'],
            'due_at_after' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        try {
            DB::beginTransaction();

            $profile = Profile::findOrFail($request->profile_id);
            $dueAtBefore = $profile->due_at;

            $profile->update([
                'due_at' => $request->due_at_after,
            ]);

            $renewal = Renewal::create([
                'profile_id' => $profile->id,
                'client_id' => $profile->client_id,
                'user_id' => auth()->id(),
                'amount' => $request->amount,
                'due_at_before' => $dueAtBefore,
                'due_at_after' => $request->due_at_after,
            ]);

            $renewal->transactions()->create([
                'description' => "Renovación de perfil {$profile->name} para {$profile->client->name}",
                'amount' => $request->amount,
                'type' => 'income',
            ]);

            DB::commit();

            return redirect()->route('dashboard')->with('success', 'Perfil renovado con éxito.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Ocurrió un error al procesar la renovación.']);
        }
    }
}
