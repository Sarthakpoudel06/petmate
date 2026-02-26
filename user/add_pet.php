<?php
session_start();
// Redirect if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ../login.php');
    exit;
}
// Prevent admin accounts from accessing user interface
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header('Location: ../admin/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>List a New Pet - Petmate</title>
    <!-- We will use the same header/CSS as the user dashboard for consistency -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <script
        id="tailwind-config"> tailwind.config = { darkMode: "class", theme: { extend: { colors: { "primary": "#a556f4ff", "primary-alt": "#FF7F50", "background-light": "#f6f8f6", "background-dark": "#102213", "surface-light": "#FFFFFF", "surface-dark": "#1a3821", "text-light": "#0d1b10", "text-dark": "#e7f3e9", "text-muted-light": "#4c9a59", "text-muted-dark": "#a3d9af", "border-light": "#e7f3e9", "border-dark": "#2d5436" }, fontFamily: { "display": ["Spline Sans", "sans-serif"] }, borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" }, }, }, } </script>
</head>

<body class="bg-background-light dark:bg-background-dark font-display">
    <div class="relative flex min-h-screen w-full">
        <!-- Sidebar (Same as dashboard.php) -->
        <aside
            class="sticky top-0 h-screen w-72 flex-shrink-0 bg-surface-light dark:bg-surface-dark p-6 flex flex-col justify-between border-r border-border-light dark:border-border-dark">
            <div>
                <a href="../index.php" class="flex items-center gap-2 mb-8">
                    <span class="material-symbols-outlined text-primary text-3xl">pets</span>
                    <h1 class="text-2xl font-bold">Petmate</h1>
                </a>
                <nav class="flex flex-col gap-2">
                    <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="dashboard.php">
                        <span class="material-symbols-outlined text-2xl">dashboard</span>
                        <p>Dashboard</p>
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="listings.php">
                        <span class="material-symbols-outlined text-2xl">pets</span>
                        <p>My Listings</p>
                    </a>
                </nav>
            </div>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-colors" href="../logout.php">
                <span class="material-symbols-outlined">logout</span>
                <p>Logout</p>
            </a>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            <div class="max-w-3xl mx-auto">
                <h1 class="text-3xl font-bold mb-6 text-text-light">List a New Pet for Adoption</h1>
                <form action="../process_add_pet.php" method="POST" enctype="multipart/form-data"
                    class="space-y-6 bg-surface-light p-8 rounded-lg shadow-md">

                    <div>
                        <label for="name" class="block text-sm font-medium text-text-light">Pet Name</label>
                        <input type="text" id="name" name="name" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="type" class="block text-sm font-medium">Pet Type</label>
                            <select id="type" name="type" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option>Dog</option>
                                <option>Cat</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div>
                            <label for="breed" class="block text-sm font-medium">Breed</label>
                            <input type="text" id="breed" name="breed" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="age" class="block text-sm font-medium">Age</label>
                            <input type="text" id="age" name="age" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                placeholder="e.g., 2 years">
                        </div>
                        <div>
                            <label for="gender" class="block text-sm font-medium">Gender</label>
                            <select id="gender" name="gender" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option>Male</option>
                                <option>Female</option>
                            </select>
                        </div>
                        <div>
                            <label for="size" class="block text-sm font-medium">Size</label>
                            <input type="text" id="size" name="size" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                placeholder="e.g., Medium (25 lbs)">
                        </div>
                    </div>

                    <div>
                        <label for="location" class="block text-sm font-medium">Location (City, State)</label>
                        <input type="text" id="location" name="location" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            placeholder="e.g., Austin, TX">
                    </div>

                    <div>
                        <label for="vaccination_status" class="block text-sm font-medium">Vaccination Status</label>
                        <input type="text" id="vaccination_status" name="vaccination_status" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            placeholder="e.g., Up to date on all shots">
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium">Description</label>
                        <textarea id="description" name="description" rows="4" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            placeholder="Tell us about the pet's personality, habits, and needs."></textarea>
                    </div>

                    <div>
                        <label for="primary_image" class="block text-sm font-medium">Primary Image (Required)</label>
                        <input type="file" id="primary_image" name="primary_image" required
                            accept="image/jpeg, image/png, image/webp"
                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-semibold file:bg-primary/20 file:text-primary hover:file:bg-primary/30">
                    </div>

                    <div>
                        <label for="adoption_fee" class="block text-sm font-medium">Adoption Fee (रु)</label>
                        <input type="number" id="adoption_fee" name="adoption_fee" step="0.01" required min="0"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-text-light bg-primary hover:bg-primary/70">Submit
                            for Approval</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>

</html>