<x-app-layout>
    <div class="container mx-auto px-4 py-6">
        <div class="event-form-card">
            @if ($errors->any())
                <div class="error-messages">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h2 class="form-title">🖋️ Modifier l'event 🖋️</h2>

                <div class="mb-4">
                    <label for="title">Titre</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $event->title) }}">
                </div>

                <div class="mb-4">
                    <label for="description">Description</label>
                    <textarea name="description" id="description">{{ old('description', $event->description) }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="date">Date</label>
                    <input type="date" name="date" id="date" value="{{ old('date', $event->date->format('Y-m-d')) }}">
                </div>

                <div class="mb-4">
                    <label for="location">Lieu</label>
                    <input type="text" name="location" id="location" value="{{ old('location', $event->location) }}">
                </div>

                <div class="mb-4">
                    <label for="max_participants">Nombre max de participants</label>
                    <input type="number" name="max_participants" id="max_participants" value="{{ old('max_participants', $event->max_participants) }}">
                </div>

                <div class="mb-4">
                    <label for="image">Image</label>
                    @if($event->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$event->image) }}" alt="Image de l'événement" class="w-48 h-auto rounded">
                        </div>
                    @endif
                    <input type="file" name="image" id="image">
                </div>

                <button type="submit" class="btn-submit">Sauvegarder</button>
            </form>
        </div>
    </div>

    <style>
        body {
            background: #38513e;
        }

        .event-form-card {
            background: #516079; 
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            max-width: 700px;
            margin: 10px auto;
            color: #fff; 
        }

        .form-title {
            text-align: center;
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .event-form-card label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #fff;
        }

        .event-form-card input,
        .event-form-card textarea {
            width: 100%;
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            font-size: 1rem;
            color: #516079; 
        }

        .event-form-card textarea {
            min-height: 100px;
        }

        .btn-submit {
            background: #385A6D;
            display: flex;
            margin: 0 auto;
            color: #fff;
            padding: 10px 18px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        .btn-submit:hover {
            background: #2E4554;
            transform: scale(1.05);
        }

        .error-messages {
            background: rgba(255, 0, 0, 0.1);
            color: #ff0000;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error-messages ul {
            margin: 0;
            padding-left: 20px;
        }
    </style>
</x-app-layout>
