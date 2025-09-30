<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Agriculture Connect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1a202c;
            transition: background-color 0.3s ease, color 0.3s ease;
            line-height: 1.6;
        }
        
        body.dark-mode {
            background-color: #1a202c;
            color: #e2e8f0;
        }
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        /* Navbar */
        .navbar {
            background-color: #059669;
            padding: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 0.5rem;
        }
        
        .user-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: white;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-primary {
            background-color: #059669;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #047857;
        }
        
        .btn-secondary {
            background-color: #3b82f6;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #2563eb;
        }
        
        .btn-danger {
            background-color: #ef4444;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #dc2626;
        }
        
        /* Cards */
        .card {
            background-color: white;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        
        .dark-mode .card {
            background-color: #2d3748;
            border-color: #4a5568;
        }
        
        .card-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .dark-mode .card-header {
            border-color: #4a5568;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        /* Profile Section */
        .profile-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem;
            text-align: center;
        }
        
        @media (min-width: 768px) {
            .profile-section {
                flex-direction: row;
                align-items: flex-start;
                text-align: left;
            }
        }
        
        .profile-photo {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        @media (min-width: 768px) {
            .profile-photo {
                margin-bottom: 0;
                margin-right: 2rem;
            }
        }
        
        .photo-container {
            width: 8rem;
            height: 8rem;
            border-radius: 50%;
            background-color: #d1fae5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #059669;
            font-size: 2.5rem;
            overflow: hidden;
        }
        
        .dark-mode .photo-container {
            background-color: #065f46;
        }
        
        .photo-upload {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 2.5rem;
            height: 2.5rem;
            background-color: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            border: 2px solid white;
        }
        
        .dark-mode .photo-upload {
            border-color: #2d3748;
        }
        
        .photo-upload input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        
        .profile-info {
            flex: 1;
        }
        
        .profile-name {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #1a202c;
        }
        
        .dark-mode .profile-name {
            color: #e2e8f0;
        }
        
        .profile-details {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #4b5563;
        }
        
        .dark-mode .detail-item {
            color: #cbd5e0;
        }
        
        /* Settings Section */
        .settings-section {
            padding: 1.5rem;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #1a202c;
        }
        
        .dark-mode .section-title {
            color: #e2e8f0;
        }
        
        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .dark-mode .setting-item {
            border-color: #4a5568;
        }
        
        .setting-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .setting-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .icon-green {
            background-color: #059669;
        }
        
        .icon-blue {
            background-color: #3b82f6;
        }
        
        .icon-yellow {
            background-color: #d97706;
        }
        
        .icon-red {
            background-color: #dc2626;
        }
        
        .setting-text h3 {
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: #1a202c;
        }
        
        .dark-mode .setting-text h3 {
            color: #e2e8f0;
        }
        
        .setting-text p {
            font-size: 0.875rem;
            color: #6b7280;
        }
        
        .dark-mode .setting-text p {
            color: #a0aec0;
        }
        
        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 3.75rem;
            height: 2rem;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e0;
            transition: .4s;
            border-radius: 2rem;
        }
        
        .dark-mode .toggle-slider {
            background-color: #4a5568;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 1.5rem;
            width: 1.5rem;
            left: 0.25rem;
            bottom: 0.25rem;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .toggle-slider {
            background-color: #059669;
        }
        
        input:checked + .toggle-slider:before {
            transform: translateX(1.75rem);
        }
        
        /* Forms */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        @media (min-width: 768px) {
            .form-row {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #374151;
        }
        
        .dark-mode .form-label {
            color: #e2e8f0;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: white;
            color: #1a202c;
        }
        
        .dark-mode .form-input {
            background-color: #4a5568;
            border-color: #718096;
            color: #e2e8f0;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.2);
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 1rem;
        }
        
        /* Utilities */
        .mt-6 {
            margin-top: 1.5rem;
        }
        
        .mb-4 {
            margin-bottom: 1rem;
        }
        
        .mb-6 {
            margin-bottom: 1.5rem;
        }
        
        .text-center {
            text-align: center;
        }
        
        .w-full {
            width: 100%;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container navbar-content">
            <div class="logo">
                <i class="fas fa-leaf"></i> Agriculture Connect
            </div>
            <div class="user-actions">
                <span>{{ $user->name }}</span>
                <a href="{{ url('/') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left mr-2"></i> Retour
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-6">
        <!-- Profile Card -->
        <div class="card">
            <div class="profile-section">
                <div class="profile-photo">
                    <div class="photo-container">
                        <i class="fas fa-user"></i>
                        <!-- Si l'utilisateur a une photo : -->
                        <!-- <img src="{{ $user->photo_url ?? '' }}" alt="Photo de profil" class="w-full h-full object-cover"> -->
                    </div>
                    <div class="photo-upload">
                        <i class="fas fa-camera"></i>
                        <input type="file" id="photo-upload" accept="image/*">
                    </div>
                </div>
                <div class="profile-info">
                    <h1 class="profile-name">{{ $user->name }}</h1>
                    <div class="profile-details">
                        <div class="detail-item">
                            <i class="fas fa-envelope"></i>
                            <span>{{ $user->email }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-tag"></i>
                            <span>{{ $user->category ?? 'Non définie' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings Card -->
        <div class="card">
            <div class="card-header">
                <h2 class="section-title">
                    <i class="fas fa-cog"></i> Paramètres
                </h2>
            </div>
            <div class="card-body">
                <!-- Dark Mode Toggle -->
                <div class="setting-item">
                    <div class="setting-info">
                        <div class="setting-icon icon-green">
                            <i class="fas fa-moon"></i>
                        </div>
                        <div class="setting-text">
                            <h3>Mode sombre</h3>
                            <p>Activer le thème sombre</p>
                        </div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="dark-mode-toggle">
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <!-- Personal Information -->
                <div class="setting-item">
                    <div class="setting-info">
                        <div class="setting-icon icon-blue">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <div class="setting-text">
                            <h3>Informations personnelles</h3>
                            <p>Modifier votre nom, email et catégorie</p>
                        </div>
                    </div>
                </div>
                
                <!-- Personal Information Form -->
                <div class="form-group">
                    <div class="form-row">
                        <div>
                            <label class="form-label">Nom complet</label>
                            <input type="text" class="form-input" value="{{ $user->name }}" id="user-name">
                        </div>
                        <div>
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" value="{{ $user->email }}" id="user-email">
                        </div>
                        <div>
                            <label class="form-label">Catégorie</label>
                            <select class="form-input" id="user-category">
                                <option value="">Sélectionner une catégorie</option>
                                <option value="acheteur" {{ $user->category == 'acheteur' ? 'selected' : '' }}>Acheteur</option>
                                <option value="vendeur" {{ $user->category == 'vendeur' ? 'selected' : '' }}>Vendeur</option>
                            </select>
                        </div>
                        <div class="form-actions">
                            <button class="btn btn-secondary" id="save-profile">
                                <i class="fas fa-save mr-2"></i> Enregistrer
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Password Change -->
                <div class="setting-item">
                    <div class="setting-info">
                        <div class="setting-icon icon-yellow">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div class="setting-text">
                            <h3>Changer le mot de passe</h3>
                            <p>Mettre à jour votre mot de passe</p>
                        </div>
                    </div>
                </div>
                
                <!-- Password Form -->
                <div class="form-group">
                    <div class="form-row">
                        <div>
                            <label class="form-label">Mot de passe actuel</label>
                            <input type="password" class="form-input" id="current-password">
                        </div>
                        <div>
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" class="form-input" id="new-password">
                        </div>
                        <div>
                            <label class="form-label">Confirmer le mot de passe</label>
                            <input type="password" class="form-input" id="confirm-password">
                        </div>
                        <div class="form-actions">
                            <button class="btn btn-secondary" id="change-password">
                                <i class="fas fa-key mr-2"></i> Mettre à jour
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Logout -->
                <div class="setting-item">
                    <div class="setting-info">
                        <div class="setting-icon icon-red">
                            <i class="fas fa-sign-out-alt"></i>
                        </div>
                        <div class="setting-text">
                            <h3>Déconnexion</h3>
                            <p>Se déconnecter de votre compte</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger">Déconnexion</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Dark Mode Toggle
        const darkModeToggle = document.getElementById('dark-mode-toggle');
        const body = document.body;
        
        // Check for saved theme preference or respect OS preference
        if (localStorage.getItem('dark-mode') === 'true' || 
            (window.matchMedia('(prefers-color-scheme: dark)').matches && !localStorage.getItem('dark-mode'))) {
            body.classList.add('dark-mode');
            darkModeToggle.checked = true;
        }
        
        darkModeToggle.addEventListener('change', function() {
            if (this.checked) {
                body.classList.add('dark-mode');
                localStorage.setItem('dark-mode', 'true');
            } else {
                body.classList.remove('dark-mode');
                localStorage.setItem('dark-mode', 'false');
            }
        });
        
        // Photo Upload
        document.getElementById('photo-upload').addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // In a real app, you would send this to your backend
                    // For now, we'll just show a success message
                    alert('Photo mise à jour avec succès!');
                    
                    // If you want to preview the image:
                    // const img = document.createElement('img');
                    // img.src = event.target.result;
                    // img.className = 'w-full h-full object-cover';
                    // document.querySelector('.photo-container').innerHTML = '';
                    // document.querySelector('.photo-container').appendChild(img);
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
        
        // Save Profile (frontend only)
        document.getElementById('save-profile').addEventListener('click', function() {
            const name = document.getElementById('user-name').value;
            const email = document.getElementById('user-email').value;
            const category = document.getElementById('user-category').value;
            
            // In a real app, you would send this data to your backend
            // For now, we'll just show a success message
            alert('Profil mis à jour avec succès!');
            
            // Update the displayed name if changed
            document.querySelector('.profile-name').textContent = name;
        });
        
        // Change Password (frontend only)
        document.getElementById('change-password').addEventListener('click', function() {
            const currentPassword = document.getElementById('current-password').value;
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            
            // Basic validation
            if (newPassword !== confirmPassword) {
                alert('Les mots de passe ne correspondent pas!');
                return;
            }
            
            if (newPassword.length < 6) {
                alert('Le mot de passe doit contenir au moins 6 caractères!');
                return;
            }
            
            // In a real app, you would send this data to your backend
            // For now, we'll just show a success message and clear the fields
            alert('Mot de passe mis à jour avec succès!');
            document.getElementById('current-password').value = '';
            document.getElementById('new-password').value = '';
            document.getElementById('confirm-password').value = '';
        });
    </script>
</body>
</html>