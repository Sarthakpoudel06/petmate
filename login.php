<?php 
include 'includes/header.php'; 
?>
<title>Login - Petmate</title>

<div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
<div class="flex flex-1 w-full">
<main class="flex-grow">
<div class="w-full grid grid-cols-1 lg:grid-cols-2 min-h-screen">
    <!-- Image Section -->
    <div class="hidden lg:flex w-full h-full bg-center bg-no-repeat bg-cover" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD16rP-6kICQLnl-wzNuL6ISYTcU5rL5ozTMi7z81RH2j0ex-Rmj85ryQSdVU43Qr3eMth1aEygJxGIgL8u-jiCLZErNWG7VLlJm04d9ev85mU40yRHeA8JTJjrs3hT8P-9KnMQclxXimJJN1iwqeoIFOQT18ODev-XoZDe62-vRyiqUBxLbXpo4o_lFeatVmZDsWbYksUN7o9bTt7I0UW-ccCPf3Dg68IUev_XYw7tIWEUx6VZ6pBjofELE8TprOTp6zwKCx-bWkyt");'></div>
    
    <!-- Form Section -->
    <div class="flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-surface-light dark:bg-surface-dark">
        <div class="w-full max-w-md space-y-8">
            <div class="flex flex-col items-center text-center">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="material-symbols-outlined text-primary-alt text-4xl" style="color: #a556f4ff;">pets</span>
                    <h1 class="text-3xl font-bold text-text-light dark:text-text-dark">Petmate</h1>
                </div>
                <h2 class="text-3xl font-bold tracking-tight text-text-light dark:text-text-dark">Log In to Petmate</h2>
                <p class="mt-2 text-base text-text-muted-light dark:text-text-muted-dark">Welcome back! Please enter your details.</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <p class="text-red-500 text-center bg-red-100 p-3 rounded-lg">Invalid email or password.</p>
            <?php endif; ?>
            <?php if(isset($_GET['signup']) && $_GET['signup'] == 'success'): ?>
                <p class="text-green-600 text-center bg-green-100 p-3 rounded-lg">Registration successful! Please log in.</p>
            <?php endif; ?>

            <form action="process_login.php" class="mt-8 space-y-6" method="POST">
                <div class="space-y-4 rounded-md">
                    <div class="flex flex-col">
                        <label class="text-sm font-medium pb-2 text-text-light dark:text-text-dark" for="email-address">Email Address</label>
                        <input id="email-address" name="email" type="email" autocomplete="email" required class="form-input flex w-full h-12 rounded-lg px-4 border-gray-300 dark:bg-gray-700 dark:border-gray-600">
                    </div>
                    <div class="flex flex-col">
                        <label class="text-sm font-medium pb-2 text-text-light dark:text-text-dark" for="password">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="form-input flex w-full h-12 rounded-lg px-4 border-gray-300 dark:bg-gray-700 dark:border-gray-600">
                    </div>
                </div>
                <div>
                    <button type="submit" class="group relative flex w-full justify-center rounded-lg border border-transparent bg-primary-alt px-4 py-3 text-base font-semibold text-white hover:bg-primary-alt/90">
                        Login
                    </button>
                </div>
            </form>
            
            <div class="text-center text-sm text-text-muted-light dark:text-text-muted-dark">
                <p>Don't have an account? <a class="font-bold text-primary-alt hover:underline" href="signup.php">Sign Up</a></p>
            </div>
        </div>
    </div>
</div>
</main>
</div>
</div>