<x-guest-layout>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background-color: #f5f5f5;
        }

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

        p.description {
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

        input[type="text"],
        input[type="email"],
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

        .links {
            margin-top: 15px;
            font-size: 0.9rem;
        }

        .links a {
            color: #516079;
            text-decoration: none;
            margin: 0 5px;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: #2E3244;
        }
    </style>

    <div class="container">
        <h1>Connexion</h1>
        <p class="description">Connectez-vous pour accéder à votre compte.</p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="error" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="error" />
            </div>

            <!-- Remember Me -->
            <div class="checkbox-label">
                <input id="remember_me" type="checkbox" name="remember" />
                <label for="remember_me">{{ __('Remember me') }}</label>
            </div>

            <button type="submit">{{ __('Log in') }}</button>
        </form>

        <div class="links">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
            @endif
            <span> | </span>
            <a href="{{ route('register') }}">{{ __('Créer un compte') }}</a>
        </div>
    </div>
</x-guest-layout>
