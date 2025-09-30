<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agriculture Connect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f7fafc; }
        .navbar-gradient { background: linear-gradient(135deg, #059669 0%, #047857 100%); }
        .notification-dot { position: absolute; top: -3px; right: -3px; width: 10px; height: 10px; background-color: #ef4444; border-radius: 50%; border: 2px solid white; }
        .status-indicator { position: absolute; bottom: 2px; right: 2px; width: 12px; height: 12px; background-color: #10b981; border: 2px solid white; border-radius: 50%; }
        .post-card { transition: all 0.3s ease; border-radius: 12px; }
        .post-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); }
        .category-tag { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
        .category-acheteur { background-color: #dbeafe; color: #1e40af; }
        .category-vendeur { background-color: #dcfce7; color: #166534; }
        .application-item { transition: background-color 0.2s; }
        .application-item:hover { background-color: #f8fafc; }
    </style>
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="navbar-gradient fixed top-0 left-0 w-full text-white shadow-lg z-50">
    <div class="container mx-auto flex justify-between items-center px-4 py-3">
        <div class="font-bold text-xl flex items-center">
            <i class="fas fa-leaf mr-2"></i> Agriculture Connect
        </div>
        <div class="flex items-center space-x-4">
            <!-- Icône notification -->
            <div class="relative">
                <button class="p-2 rounded-full hover:bg-green-700 transition">
                    <i class="fas fa-bell text-lg"></i>
                    @if(auth()->user()->unreadNotifications->count())
                        <div class="notification-dot"></div>
                    @endif
                </button>
            </div>
            <!-- Déconnexion -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg transition text-sm font-medium flex items-center">
                    <i class="fas fa-sign-out-alt mr-1.5"></i> Déconnexion
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- Navbar secondaire -->
<nav class="bg-white fixed top-14 left-0 w-full text-gray-800 shadow-sm z-40 border-b border-gray-200">
    <div class="container mx-auto flex justify-between items-center px-4 py-2.5">
        <div class="flex items-center space-x-3">
            <div class="relative">
                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-700">
                    <i class="fas fa-user text-lg"></i>
                </div>
                <div class="status-indicator"></div>
            </div>
            <span class="font-medium text-gray-800">{{ auth()->user()->name }}</span>
        </div>
        <div class="flex space-x-1">
            <a href="{{ route('home') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-green-600 transition">Accueil</a>
            <a href="{{ route('profile.show') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-green-600 transition">Profil</a>
        </div>
    </div>
</nav>

<!-- Main -->
<div class="container mx-auto flex flex-col lg:flex-row mt-28 lg:space-x-6 px-4">
    <!-- Colonne principale -->
    <div class="flex-1 space-y-6">

        <!-- Formulaire de statut -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <form method="POST" action="{{ route('statuses.store') }}">
                @csrf
                <input type="text" name="title" placeholder="Titre du statut" class="w-full mb-3 p-3.5 border rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500" required>
                <textarea name="description" placeholder="Description..." class="w-full mb-3 p-3.5 border rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500" rows="3"></textarea>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between space-y-3 sm:space-y-0">
                    <select name="category" class="w-full sm:w-1/2 p-2.5 border rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white" required>
                        <option value="">Sélectionner catégorie</option>
                        <option value="acheteur">Acheteur</option>
                        <option value="vendeur">Vendeur</option>
                    </select>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg transition font-medium flex items-center justify-center">
                        <i class="fas fa-paper-plane mr-2"></i> Publier
                    </button>
                </div>
            </form>
        </div>

        <!-- Liste des statuts -->
        @foreach($statuses as $status)
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 post-card">
            <div class="flex justify-between items-start mb-3">
                <div class="flex items-center">
                    <div class="relative mr-3">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700">
                            <i class="fas fa-user text-lg"></i>
                        </div>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-800">{{ $status->user->name }}</div>
                        <div class="flex items-center mt-1 space-x-2">
                            <span class="text-xs text-gray-500">{{ $status->created_at->diffForHumans() }}</span>
                            <span class="category-tag {{ $status->category == 'acheteur' ? 'category-acheteur' : 'category-vendeur' }}">
                                <i class="fas {{ $status->category == 'acheteur' ? 'fa-shopping-cart' : 'fa-store' }} mr-1"></i>
                                {{ $status->category }}
                            </span>
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('applications.store') }}">
                    @csrf
                    <input type="hidden" name="status_id" value="{{ $status->id }}">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition flex items-center">
                        <i class="fas fa-handshake mr-2"></i> Postuler
                    </button>
                </form>
            </div>
            <h3 class="font-bold text-lg text-gray-800 mb-2">{{ $status->title }}</h3>
            <p class="text-gray-700 mb-4">{{ $status->description }}</p>

            <!-- Applications -->
            @if($status->applications->count())
            <div class="mt-4 pt-4 border-t border-gray-200">
                <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                    <i class="fas fa-users mr-2 text-green-600"></i> Candidatures ({{ $status->applications->count() }})
                </h4>
                <div class="space-y-2">
                    @foreach($status->applications as $app)
                    <div class="application-item flex items-center p-2.5 rounded-lg border border-gray-100">
                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-700 mr-3">
                            <i class="fas fa-user text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <div class="font-medium text-gray-800">{{ $app->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $app->user->email }}</div>
                        </div>
                        <div class="text-xs text-gray-500">{{ $app->created_at->diffForHumans() }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @endforeach

    </div>

    <!-- Colonne droite -->
    <div class="w-full lg:w-1/4 mt-6 lg:mt-0 space-y-6">
        <!-- Catégories -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <h4 class="font-bold mb-3 text-gray-800 flex items-center">
                <i class="fas fa-tags mr-2 text-green-600"></i> Catégories
            </h4>
            <div class="space-y-2">
                <div class="flex items-center px-3 py-2.5 bg-green-50 rounded-lg border border-green-100">
                    <i class="fas fa-shopping-cart mr-2 text-green-600"></i>
                    <span class="text-gray-700 font-medium">Acheteur</span>
                </div>
                <div class="flex items-center px-3 py-2.5 bg-green-50 rounded-lg border border-green-100">
                    <i class="fas fa-store mr-2 text-green-600"></i>
                    <span class="text-gray-700 font-medium">Vendeur</span>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <h4 class="font-bold mb-3 text-gray-800 flex items-center">
                <i class="fas fa-bell mr-2 text-yellow-500"></i> Notifications
            </h4>
            <div class="max-h-48 overflow-y-auto scrollbar-thin space-y-2">
                @auth
                    @forelse(auth()->user()->unreadNotifications as $notification)
                        <div class="px-3 py-2 bg-yellow-100 rounded-lg text-sm">
                            {{ $notification->data['message'] ?? 'Nouvelle notification' }}
                        </div>
                    @empty
                        <div class="text-center py-6 text-gray-500">
                            <i class="fas fa-bell-slash text-2xl mb-2 opacity-50"></i>
                            <p class="text-sm">Aucune notification</p>
                        </div>
                    @endforelse
                @endauth
            </div>
        </div>
    </div>
</div>

</body>
</html>
