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

        input[type="email"] {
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

        .info-text {
            margin-bottom: 20px;
            font-size: 0.95rem;
            color: #555;
        }
    </style>

    <div class="container">
        <h1>{{ __('Reset Password') }}</h1>
        <p class="info-text">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="error" />
            </div>

            <button type="submit">
                {{ __('Email Password Reset Link') }}
            </button>
        </form>
    </div>
</x-guest-layout>
