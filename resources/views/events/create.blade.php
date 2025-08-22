<x-app-layout>
    <div class="container mx-auto px-4 py-6">
        <div class="event-form-card">

            @if(session('success'))
                <div id="success-alert" class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-3 relative" role="alert">
                    <strong class="font-bold">Succès ! </strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                    <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.style.display='none';">
                        &times;
                    </span>
                </div>

                <script>
                    setTimeout(function() {
                        const alert = document.getElementById('success-alert');
                        if(alert) alert.style.display = 'none';
                    }, 5000);
                </script>
            @endif

            @if ($errors->any())
                <div class="error-messages">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <h2 class="form-title">
                    🌿 Créer un event 🌿
                </h2>

                <div class="mb-4">
                    <label for="title">Titre</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}">
                </div>

                <div class="mb-4">
                    <label for="description">Description</label>
                    <textarea name="description" id="description">{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="date">Date</label>
                    <input type="date" name="date" id="date" value="{{ old('date') }}">
                </div>

                <div class="mb-4">
                    <label for="location">Lieu</label>
                    <input type="text" name="location" id="location" value="{{ old('location') }}">
                </div>

                <div class="mb-4">
                    <label for="max_participants">Nombre max de participants</label>
                    <input type="number" name="max_participants" id="max_participants" value="{{ old('max_participants') }}">
                </div>

                <div class="mb-4">
                    <label for="image">Image</label>
                    <input type="file" name="image" id="image">
                </div>

                <button type="submit" class="btn-submit">Créer l’événement</button>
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
            max-width: 600px;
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
            color: #fff;
            display: flex;
            margin: 0 auto;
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

        #success-alert {
            background: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
            border-radius: 6px;
            padding: 10px 15px;
            position: relative;
        }

        #success-alert span {
            color: #155724;
        }

        #success-alert span.cursor-pointer {
            color: #155724;
            font-weight: bold;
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

