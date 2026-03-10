<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    // bach nprotéger les routes dyal clients, bach ghir les utilisateurs authentifiés ykhdmo bihom
    public function __construct()
    {
        $this->middleware('auth');
    }

    // bach n'affichi liste dyal clients f dashboard
    public function index()
    {
        $clients = Client::all();
        return view('clients.index', compact('clients'));
    }

    // bach n'affichi formulaire dyal création client
    public function create()
    {
        return view('clients.create');
    }

    // bach n'affichi les détails dyal client
    public function store(Request $request)
    {
        // validation  dyal data
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'cin' => 'required|string|max:20',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'adresse' => 'required|string|max:255',
        ]);

        Client::create($request->all());

        return redirect('/dashboard')->with('success', 'Client ajouté avec succès');
    }

    //bach n'affichi formulaire dyal modification client
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('clients.edit', compact('client'));
    }

    // modifier client
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'cin' => 'required|string|max:20',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'adresse' => 'required|string|max:255',
        ]);

        $client = Client::findOrFail($id);
        $client->update($request->all());

        return redirect('/dashboard')->with('success', 'Client modifié avec succès');
    }

    // destroy client
    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return redirect('/dashboard')->with('success', 'Client supprimé avec succès');
    }
}