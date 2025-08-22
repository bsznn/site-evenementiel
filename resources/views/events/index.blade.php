<x-app-layout>
    <div class="header mb-3 mt-6">
        @role('admin|organisateur')
            <a href="{{ route('events.create') }}" class="btn-create">
                ➕ Créer un événement
            </a>
        @endrole
    </div>

    <div class="events-container">
        @foreach($events as $event)
            <div class="event-card">
                <div class="event-image">
                    @if(!empty($event->image))
                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}">
                    @else
                        <img src="https://flowbite.com/docs/images/examples/image-1@2x.jpg" alt="Image par défaut">
                    @endif
                </div>

                <h3>{{ $event->title }}</h3>
                <p><strong>Date :</strong> {{ $event->date->format('d/m/Y') }}</p>
                <p><strong>Lieu :</strong> {{ $event->location }}</p>

                <div class="actions">
                    <a href="{{ route('events.show', $event) }}" class="btn btn-view">👁 Voir</a>

                    @if(auth()->user()->hasRole('admin') || (auth()->user()->hasRole('organisateur') && auth()->id() === $event->user_id))
                        <a href="{{ route('events.edit', $event) }}" class="btn btn-edit">✏️ Modifier</a>

                        <form action="{{ route('events.destroy', $event) }}" method="POST" class="form-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">🗑 Supprimer</button>
                        </form>
                    @endif

                    @role('utilisateur')
                        <form action="{{ route('events.register', $event) }}" method="POST" class="form-inline">
                            @csrf
                            <button type="submit" class="btn btn-register">✅ S'inscrire</button>
                        </form>
                    @endrole
                </div>
            </div>
        @endforeach
    </div>

    <style>
        body {
            background: #38513e;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            padding: 15px 20px;
            max-width: 1200px;
            margin: 10px auto;
        }

        .btn-create {
            background: #516079;
            color: #fff;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background 0.3s;
        }

        .btn-create:hover {
            background: #2E3244;
        }

        .events-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;

        }

        .event-card {
            background: #F1895C;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transition: transform 0.2s, box-shadow 0.2s;
            color: #fff;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.3);
        }

        .event-image {
            width: 100%;
            height: 200px;
            margin-bottom: 15px;
            overflow: hidden;
            border-radius: 8px;
        }

        .event-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .event-card h3 {
            margin-top: 0;
            font-size: 1.3rem;
            color: #fff;
        }

        .event-card p {
            margin: 5px 0;
        }

        .actions {
            margin-top: 15px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .btn {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            color: #fff;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .btn-view {
            background: #516079;
        }
        .btn-view:hover {
            background: #2E3244;
        }

        .btn-edit {
            background: #C5C6C6;
            color: #333;
        }
        .btn-edit:hover {
            background: #FFFFFF;
            color: #000;
        }

        .btn-delete {
            background: #2E3244;
        }
        .btn-delete:hover {
            background: #000;
        }

        .btn-register {
            background: #FFFFFF;
            color: #2E3244;
        }
        .btn-register:hover {
            background: #C5C6C6;
            color: #000;
        }

        .form-inline {
            display: inline;
        }
    </style>
</x-app-layout>
