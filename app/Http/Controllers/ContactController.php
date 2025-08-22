<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contacts.index', ['contacts' => Contact::all()]);
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($validated);

        return redirect()->back()->with('success', 'Message envoyé avec succès !');
    }

    public function show(Contact $contact)
    {
        return view('contacts.show', ['contact' => $contact]);
    }

    public function destroy(Contact $contact)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Accès refusé');
        }

        $contact->delete();

        return redirect()->route('contacts.index')
                        ->with('success', 'Message supprimé avec succès !');
    }

    public function clear()
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Accès refusé');
        }

        Contact::truncate(); 

        return redirect()->route('contacts.index')
                        ->with('success', 'Tous les messages ont été supprimés !');
    }

}
