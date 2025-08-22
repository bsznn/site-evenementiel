<nav x-data="{ open: false }" class="navbar">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .navbar {
            background-color: #38513e;
            font-family: 'Inter', sans-serif;
            position: relative;   
            z-index: 1000;       
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
        }

        .logo-block {
            display: flex;
            align-items: center;
            color: #F8FBF1;
            font-style: italic;
        }

        .logo-block h1 {
            z-index: 2;
        }

        .logo img {
            height: 50px;
            width: auto;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .nav-links a, .dropdown > button {
            color: #F8FBF1;
            text-decoration: none; 
            font-weight: 500;
            transition: color 0.3s, transform 0.2s;
            cursor: pointer;
        }

        .nav-links a:hover, .dropdown > button:hover {
            color: #F1895C;
            transform: scale(1.05);
        }

        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: #F8FBF1;
            border-radius: 10px;
            display: none;
            min-width: 180px;
            padding: 10px 0;
            z-index: 50;
        }

        .dropdown-menu a {
            display: block;
            padding: 10px 20px;
            color: #37463D;
            text-decoration: none;
            transition: background 0.2s;
        }

        .dropdown-menu a:hover {
            background: #F1895C;
            color: white;
        }

        /* Hamburger */
        .hamburger {
            display: none;
            cursor: pointer;
        }

        .hamburger svg {
            width: 30px;
            height: 30px;
            color: #F8FBF1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                flex-direction: column;
                width: 100%;
                background-color: #38513e;
                position: absolute;
                top: 70px;
                left: 0;
                padding: 10px 0;
                min-height: 100vh;
                position: fixed;
            }

            .nav-links.responsive {
                display: flex;
            }

            .dropdown-menu {
                position: relative;
                top: 0;
            }

            .hamburger {
                display: block;
            }

            .nav-links a,
            .nav-links a:focus,
            .nav-links a:active,
            .dropdown-menu a,
            .dropdown-menu a:focus,
            .dropdown-menu a:active,
            .dropdown > button:focus,
            .dropdown > button:active {
                text-decoration: none;   
                outline: none;           
            }

        }
    </style>

    <div class="nav-container">
        <!-- Logo -->
        <div class="logo">
            <a href="{{ route('dashboard') }}" class="logo-block">
                <h1 class="text-2xl font-bold">Evently</h1>
                <img src="https://i.pinimg.com/736x/d7/c9/c0/d7c9c08ad6050eb2a616d20cf22d84d1.jpg" alt="Logo">
            </a>
        </div>

        <!-- Navigation Links -->
        <div :class="{'responsive': open}" class="nav-links">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                {{ __('Accueil') }}
            </a>

            <a href="{{ route('events.index') }}" class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                {{ __('Nos events') }}
            </a>

            @auth
                @hasrole('admin')
                    <a href="{{ route('contacts.index') }}" 
                    class="nav-link {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
                        {{ __('Mes messages') }}
                    </a>
                @endhasrole

                @hasrole('organisateur|utilisateur')
                    <a href="{{ route('contacts.create') }}" 
                    class="nav-link {{ request()->routeIs('contacts.create') ? 'active' : '' }}">
                        {{ __('Contactez-nous') }}
                    </a>
                @endhasrole
            @endauth

            <!-- Dropdown -->
            <div class="dropdown" @mouseenter="$refs.menu.style.display='block'" @mouseleave="$refs.menu.style.display='none'">
                <button>
                    {{ Auth::user()->name }}
                </button>
                <div x-ref="menu" class="dropdown-menu">
                    <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </div>
            </div>
        </div>

        <!-- Hamburger -->
        <div class="hamburger" @click="open = !open">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path :class="{'hidden': open, 'inline-flex': !open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{'hidden': !open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>
    </div>
</nav>
