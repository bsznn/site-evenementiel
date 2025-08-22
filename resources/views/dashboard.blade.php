<x-app-layout>
    <div class="relative bg-[#38513e] min-h-screen flex flex-col items-center justify-start text-white">
        
        <div class="text-center py-16 px-6">
            <h1 class="text-4xl font-bold mb-6">Bienvenue sur notre plateforme d'événements 🎉</h1>
            <p class="text-xl max-w-2xl mx-auto leading-relaxed">
                Découvrez, partagez et vivez les meilleurs moments avec nous.
            </p>
        </div>

        <div class="flex-1 w-full flex items-center justify-center pb-12">
            <div class="photo-cascade flex flex-wrap justify-center gap-6 max-w-6xl">
                <img src="https://images.unsplash.com/photo-1525211913837-7e58b5ad5adf?q=80&w=2070&auto=format&fit=crop" alt="Événement 1" class="cascade-img">
                <img src="https://plus.unsplash.com/premium_photo-1667103669242-1a0f1b284be6?fm=jpg&q=60&w=3000" alt="Événement 2" class="cascade-img">
                <img src="https://images.unsplash.com/photo-1503422673044-f82d00443ad3?q=80&w=2070&auto=format&fit=crop" alt="Événement 3" class="cascade-img">
                <img src="https://plus.unsplash.com/premium_photo-1661883313665-51aa9ea93f1c?q=80&w=2072&auto=format&fit=crop" alt="Événement 4" class="cascade-img">
                <img src="https://images.unsplash.com/photo-1491466424936-e304919aada7?q=80&w=2069&auto=format&fit=crop" alt="Événement 5" class="cascade-img">
            </div>
        </div>
    </div>

    <style>
        .photo-cascade {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem;
        }

        .cascade-img {
            width: 260px;
            height: 160px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            opacity: 0;
            transform: translateY(50px);
            animation: cascade 1s forwards;
        }

        /* Animation en cascade */
        .cascade-img:nth-child(1) { animation-delay: 0s; }
        .cascade-img:nth-child(2) { animation-delay: 0.2s; }
        .cascade-img:nth-child(3) { animation-delay: 0.4s; }
        .cascade-img:nth-child(4) { animation-delay: 0.6s; }
        .cascade-img:nth-child(5) { animation-delay: 0.8s; }

        @keyframes cascade {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</x-app-layout>
