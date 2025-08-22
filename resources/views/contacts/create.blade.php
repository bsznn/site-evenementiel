<x-app-layout>
    <div class="container mx-auto py-6 contact-form-wrapper">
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
            <div class="bg-red-100 text-red-800 p-3 rounded mb-3">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('contacts.store') }}" method="POST" class="space-y-4">
            @csrf

            <h1 class="text-2xl font-bold mb-4">💬 Contact 💬</h1>

            <div>
                <label for="name" class="block font-semibold">Nom *</label>
                <input type="text" class="w-full border rounded px-3 py-2" id="name" name="name" required value="{{ old('name') }}">
            </div>

            <div>
                <label for="email" class="block font-semibold">Email *</label>
                <input type="email" class="w-full border rounded px-3 py-2" id="email" name="email" required value="{{ old('email') }}">
            </div>

            <div>
                <label for="subject" class="block font-semibold">Sujet</label>
                <input type="text" class="w-full border rounded px-3 py-2" id="subject" name="subject" value="{{ old('subject') }}">
            </div>

            <div>
                <label for="message" class="block font-semibold">Message *</label>
                <textarea class="w-full border rounded px-3 py-2" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Envoyer</button>
        </form>
    </div>
        <style>
        body {
            background: #38513e; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .contact-form-wrapper form {
            background: #516079;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            max-width: 600px;
            margin: 10px auto;
            color: #fff;
        }

        .contact-form-wrapper h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 2rem;
        }

        .contact-form-wrapper label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #fff;
        }

        .contact-form-wrapper input,
        .contact-form-wrapper textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            font-size: 1rem;
            outline: none;
            color: #516079; 
        }

        .contact-form-wrapper button {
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

        .contact-form-wrapper button:hover {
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

        .bg-red-100 {
            background: #f8d7da;
            color: #721c24;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .bg-red-100 ul {
            margin: 0;
            padding-left: 20px;
        }

        textarea {
            resize: vertical;
        }
    </style>
</x-app-layout>
