<x-app-layout>
    <div class="container mx-auto py-6">

        <div class="bg-white shadow rounded p-6">
            <h5 class="text-xl font-semibold mb-2">{{ $contact->subject ?? 'Sans sujet' }}</h5>
            <h6 class="text-gray-600 mb-4">
                De : {{ $contact->name }} ({{ $contact->email }}) <br>
                Reçu le : {{ $contact->created_at?->format('d/m/Y H:i') ?? 'Date non définie' }}
            </h6>
            <p class="text-gray-800">{{ $contact->message }}</p>

            <a href="{{ route('contacts.index') }}"class="btn-back">
                ⬅ Retour
            </a>
        </div>


    </div>

    <style>
        body {
            background-color: #38513e; 
            color: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 10px auto;
            padding: 20px;
        }

        .bg-white {
            background-color: #516079; 
            color: #f8f8f8;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }

        .bg-white h5 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #f1895c; 
        }

        .bg-white h6 {
            font-size: 0.95rem;
            color: #c5c6c6; 
            margin-bottom: 15px;
        }

        .bg-white p {
            font-size: 1rem;
            line-height: 1.6;
            color: #f8f8f8;
        }

        .btn-back {
            display: flex;
            margin: 10px auto;
            width: 110px;
            background-color: #385A6D;
            color: #fff;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.3s, transform 0.2s;
        }

        .btn-back:hover {
            background-color: #2E4554;
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .bg-white {
                padding: 20px;
            }

            h1 {
                font-size: 1.8rem;
            }

            .bg-white h5 {
                font-size: 1.3rem;
            }
        }

    </style>
</x-app-layout>
