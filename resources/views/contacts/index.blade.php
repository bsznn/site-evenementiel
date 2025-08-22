<x-app-layout>
    <div class="container mx-auto py-6">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-3">
                {{ session('success') }}
            </div>
        @endif

        @if(auth()->user()->hasRole('admin') && !$contacts->isEmpty())
            <form action="{{ route('contacts.clear') }}" method="POST" class="mb-4">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-[#f1895c] hover:bg-[#e07a50] text-white px-4 py-2 rounded font-semibold">
                    Vider la corbeille
                </button>
            </form>
        @endif

        @if($contacts->isEmpty())
            <p>Aucun message pour le moment.</p>
        @else
            <table class="table-auto w-full border-collapse border border-gray-300 mt-3">
                <thead>
                    <tr>
                        <th class="border px-3 py-2">Nom</th>
                        <th class="border px-3 py-2">Email</th>
                        <th class="border px-3 py-2">Sujet</th>
                        <th class="border px-3 py-2">Message</th>
                        <th class="border px-3 py-2">Date</th>
                        <th class="border px-3 py-2">Action</th>

                    </tr>
                </thead>
                <tbody>
                @foreach($contacts as $contact)
                    <tr>
                        <td class="border px-3 py-2">{{ $contact->name }}</td>
                        <td class="border px-3 py-2">{{ $contact->email }}</td>
                        <td class="border px-3 py-2">{{ $contact->subject }}</td>
                        <td class="border px-3 py-2">{{ Str::limit($contact->message, 50) }}</td>
                        <td class="border px-3 py-2">{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                        <td class="border px-3 py-2">
                            <a href="{{ route('contacts.show', $contact) }}" class="btn px-2 py-1 rounded">Voir</a>
                            @if(auth()->user()->hasRole('admin'))
                                <form action="{{ route('contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce message ?');">
                                    @csrf
                                    @method('DELETE')
                                   <button type="submit" class="bg-[#e63946] hover:bg-[#c5303f] text-white px-2 py-1 rounded font-semibold">
                                        Supprimer
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <style>
        body {
            background-color: #38513e; 
            color: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1000px;
            margin: 10px auto;
            padding: 20px;
        }

        .bg-green-100 {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #516079; 
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        thead {
            background-color: #f1895c; 
            color: #fff;
        }

        th, td {
            padding: 12px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            text-align: left;
            font-size: 0.95rem;
        }

        tbody tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.05); 
        }

        tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        p {
            text-align: center;
            font-size: 1.1rem;
            color: #f8f8f8;
            margin-top: 20px;
        }

        .btn {
            background-color: #C5C6C6;
            color: #516079;
        }

        .btn:hover {
            background: #fff;
        }

        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead tr {
                display: none;
            }

            tbody tr {
                margin-bottom: 15px;
                background-color: #516079;
                border-radius: 8px;
                padding: 10px;
            }

            tbody td {
                display: flex;
                justify-content: space-between;
                padding: 8px 10px;
                border-bottom: none;
            }

            tbody td::before {
                content: attr(data-label);
                font-weight: bold;
                color: #f8f8f8;
            }
        }

    </style>
</x-app-layout>
