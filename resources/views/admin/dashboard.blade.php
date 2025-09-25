<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AZIR - Admin Dashboard</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans">

    <!-- Sidebar -->
    <div class="flex">
        <aside class="w-64 bg-blue-700 text-white h-screen p-4">
            <h2 class="text-2xl font-bold mb-6">AZIR Admin</h2>
            <nav class="space-y-4">
                <a href="#" class="block hover:bg-blue-600 px-3 py-2 rounded">Dashboard</a>
                <a href="#" class="block hover:bg-blue-600 px-3 py-2 rounded">Catégories</a>
                <a href="#" class="block hover:bg-blue-600 px-3 py-2 rounded">Annonces</a>
                <a href="#" class="block hover:bg-blue-600 px-3 py-2 rounded">Utilisateurs</a>
                <a href="#" class="block hover:bg-blue-600 px-3 py-2 rounded">Paramètres</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <h1 class="text-3xl font-bold mb-6">Tableau de bord</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-xl font-semibold">Catégories</h2>
                    <p class="text-gray-600">Gérer vos catégories</p>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-xl font-semibold">Annonces</h2>
                    <p class="text-gray-600">Ajouter, modifier ou supprimer des annonces</p>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-xl font-semibold">Utilisateurs</h2>
                    <p class="text-gray-600">Liste et gestion des utilisateurs</p>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Admin</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-blue-600 to-red-600 min-h-screen text-white">
    <header class="p-6 shadow-lg flex justify-between items-center bg-opacity-80 bg-black">
        <h1 class="text-2xl font-bold">Tableau de Bord Admin</h1>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="px-4 hover:underline">Dashboard</a>
            <a href="{{ route('admin.users') }}" class="px-4 hover:underline">Utilisateurs</a>
            <a href="{{ route('admin.annonces') }}" class="px-4 hover:underline">Annonces</a>
        </nav>
    </header>

    <main class="p-10">
        <h2 class="text-xl font-semibold mb-6">Bienvenue dans le tableau de bord</h2>
        <p>Ici, vous pourrez gérer tout le site AZIR.</p>
    </main>
</body>
</html>
