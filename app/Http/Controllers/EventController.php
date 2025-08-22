<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    protected function authorizeEvent(Event $event)
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return;
        }

        if ($user->hasRole('organisateur') && $event->user_id === $user->id) {
            return;
        }
        
        abort(403, 'Vous n’êtes pas autorisé à effectuer cette action.');
    }

    public function index()
    {
        $events = Event::all();
        return view('events.index', ['events' => $events]);
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'location' => 'nullable|string|max:255',
            'max_participants' => 'nullable|integer',
            'image' => 'nullable|image|max:2048', 
        ]);

        $validated['user_id'] = Auth::id();

        if($request->hasFile('image')) {
            $path = $request->file('image')->store('images','public');
            $validated['image'] = $path;
        }

        Event::create($validated);

        return redirect()->route('events.index')->with('success', 'Événement créé avec succès.');
    }

    public function show(Event $event)
    {
        return view('events.show', ['event' => $event]);
    }

    public function edit(Event $event)
    {
        $this->authorizeEvent($event);

        return view('events.edit', ['event' => $event]);
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeEvent($event);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'location' => 'nullable|string|max:255',
            'max_participants' => 'nullable|integer',
            'image' => 'nullable|image|max:2048',
        ]);

        if($request->hasFile('image')) {
            $path = $request->file('image')->store('images','public');
            $validated['image'] = $path;
        }

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Événement mis à jour.');
    }

    public function destroy(Event $event)
    {
        $this->authorizeEvent($event);

        $event->delete();
        return redirect()->route('events.index')->with('success', 'Événement supprimé.');
    }

    public function register(Event $event)
    {
        $user = Auth::user();
        if (!$event->participants->contains($user->id)) {
            $event->participants()->attach($user->id);
        }

        return back()->with('success', 'Inscription réussie !');
    }
}
