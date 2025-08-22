<x-guest-layout>
    <style>
        .container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
            margin: 50px auto;
            text-align: center;
        }

        h1 {
            margin-bottom: 15px;
            font-size: 2rem;
            color: #2E3244;
        }

        p.info-text {
            margin-bottom: 25px;
            font-size: 0.95rem;
            color: #555;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #2E3244;
        }

        input[type="password"] {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
            transition: border 0.3s, box-shadow 0.3s;
            width: 100%;
        }

        input:focus {
            outline: none;
            border-color: #F1895C;
            box-shadow: 0 0 5px rgba(241, 137, 92, 0.5);
        }

        .error {
            color: #F1895C;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        button {
            padding: 12px;
            background-color: #F1895C;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s, transform 0.2s;
        }

        button:hover {
            background-color: #d97c50;
            transform: scale(1.03);
        }
    </style>

    <div class="container">
        <h1>{{ __('Confirm Password') }}</h1>
        <p class="info-text">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="error" />
            </div>

            <button type="submit">
                {{ __('Confirm') }}
            </button>
        </form>
    </div>
</x-guest-layout>
