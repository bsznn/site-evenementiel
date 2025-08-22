<x-guest-layout>
    <style>
        .container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
            margin: 50px auto;
            text-align: center;
        }

        p.info {
            color: #2E3244;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        .success {
            color: #4BB543;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        button, .btn-link {
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        button {
            background-color: #F1895C;
            color: white;
            border: none;
        }

        button:hover {
            background-color: #d97c50;
            transform: scale(1.03);
        }

        .btn-link {
            background: none;
            border: none;
            color: #2E3244;
            text-decoration: underline;
        }

        .btn-link:hover {
            color: #F1895C;
        }
    </style>

    <div class="container">
        <p class="info">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </p>

        @if (session('status') == 'verification-link-sent')
            <p class="success">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </p>
        @endif

        <div class="actions">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-link">
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
