<x-app-layout>
    <div class="container mx-auto px-4 py-6">
        <div class="event-detail-card">
            <div class="event-detail-image">
                 @if(!empty($event->image))
                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}">
                @else
                    <img src="https://flowbite.com/docs/images/examples/image-1@2x.jpg" alt="Image par défaut">
                @endif
            </div>

            <h1>{{ $event->title }}</h1>

            <p><strong>Description :</strong> {{ $event->description }}</p>
            <p><strong>Date :</strong> {{ $event->date->format('d/m/Y') }}</p>
            <p><strong>Lieu :</strong> {{ $event->location }}</p>
            <p><strong>Participants :</strong> {{ $event->participants()->count() }}</p>
        </div>
    </div>

    <style>
        body {
            background: #38513e;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .event-detail-card {
            background: #F1895C;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            color: #fff;
            max-width: 700px;
            margin: 10px auto;
        }

        .event-detail-card h1 {
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .event-detail-card p {
            margin: 8px 0;
            font-size: 1rem;
        }

        .event-detail-image {
            width: 100%;
            height: 300px;
            overflow: hidden;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .event-detail-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
    </style>
</x-app-layout>
