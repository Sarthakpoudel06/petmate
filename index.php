<?php 
// Include the database connection and helper functions
include 'includes/db.php'; 
include 'includes/functions.php'; 

// Start session before checking role
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Prevent admin accounts from accessing public site
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { 
    header('Location: admin/index.php'); 
    exit; 
}

// Include the universal header
include 'includes/header.php'; 

// Fetch the 4 most recent, approved pets to feature on the homepage
$query = "SELECT * FROM pets WHERE status = 'approved' ORDER BY created_at DESC LIMIT 4";
$result = $conn->query($query);
?>

<!-- Set the page-specific title -->
<title>Petmate - Find Your Perfect Pets</title>

<main>
    <!-- Hero Section -->
    <section class="w-full py-12 md:py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative w-full min-h-[480px] rounded-lg overflow-hidden">

    <!-- Background Carousel -->
    <div class="swiper bgSwiper absolute inset-0 -z-10">
        <div class="swiper-wrapper">
            <div class="swiper-slide bg-cover bg-center" style='background-image: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRqC8wvz4gS3CIvkKZ-DBq0PbSeV2xn1Nhzo_6Jl5ZHbsQ-EZludTh0kQXbTjsReBzh6H0mKraNUXi4ArEW1DlzMEtFokzNc5RaKuUukno&s=10");'></div>
            <div class="swiper-slide bg-cover bg-center" style='background-image: url("https://cdn.britannica.com/92/212692-050-D53981F5/labradoodle-dog-stick-running-grass.jpg");'></div>
            <div class="swiper-slide bg-cover bg-center" style='background-image: url("https://picsum.photos/seed/pet3/1200/700");'></div>
        </div>
    </div>

    <!-- Gradient Overlay -->
   <div class="relative flex items-center justify-center w-full min-h-[480px] p-6 z-10">

    <div class="flex flex-col items-center text-center gap-6 max-w-2xl mx-auto">

        <!-- Title -->
        <h1 class="text-white text-4xl @[480px]:text-5xl font-extrabold leading-tight tracking-tight drop-shadow-lg">
            Find Your Perfect Pets
        </h1>

        <!-- Subtitle -->
        <p class="text-white text-lg @[480px]:text-xl font-medium leading-relaxed drop-shadow">
            Connecting loving homes with pets in need of a family.
        </p>

        <!-- Button -->
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
            <a href="pets.php"
               class="bg-white/20 backdrop-blur-sm hover:bg-primary transition-all duration-300
                      text-white font-semibold text-base @[480px]:text-lg
                      px-6 py-3 rounded-xl shadow-lg">
                Browse All Pets
            </a>
        <?php else: ?>
            <a href="login.php"
               class="bg-white/20  hover:bg-primary transition-all duration-300
                      text-white font-semibold text-base @[480px]:text-lg
                      px-6 py-3 rounded-xl shadow-lg">
                Browse All Pets
            </a>
        <?php endif; ?>

    </div>

</div>


</div>

<script>
    var swiper = new Swiper(".bgSwiper", {
        effect: "fade",
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        speed: 1000,
    });
</script>










<!-- 
            <div class="@container">
                <div class="@[480px]:p-4">
                    <div class="flex min-h-[480px] flex-col gap-6 bg-cover bg-center bg-no-repeat @[480px]:gap-8 rounded-lg items-center justify-center p-4" 
                         style='background-image: linear-gradient(rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.5) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuDZjyd32Y9SxAYuQNpnHTgwdrnpESwyDU9mMFSTY6cu6WKRnLNZQ-IZXv1RIXW7UjL8zPju-cwdXgU28hLPzramspqIEXWcB86TRu4iYlufJab9rhumAfZdjaj1AyKz8_ihZmzls2meZP9o25FzrRcXgsHDN7RE6f2Plbgech5d4ZCo_d4l5620OLEs0oBJhIrRdMmKDeAP7WixOnQiewFy77p2RHNwv7X8zj_0gCvbhzL8HTk6mAVtRCpJtCRmb-stRQblMvIqRBsV");'>
                        
                        <div class="flex flex-col gap-4 text-center max-w-2xl">
                            <h1 class="text-white text-4xl font-black leading-tight tracking-[-0.033em] @[480px]:text-5xl">
                                Find Your Perfect Petmate
                            </h1>
                            <p class="text-white text-base font-normal leading-normal @[480px]:text-lg">
                                Connecting loving homes with pets in need of a family.
                            </p>
                        </div>

                         Browse All Pets Button (Login Protected) -->
                       

                    </div>
                </div>
            </div>
        </div>
    </section> 

    <!-- Featured Pets Section -->
    <section class="w-full py-12 md:py-20 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold leading-tight tracking-[-0.015em] px-4 pb-8 text-center">
                Pets Waiting for You
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <?php if ($result->num_rows > 0): ?>
                    <?php while($pet = $result->fetch_assoc()): ?>
                        <div class="flex flex-col gap-3 pb-3 group">
                            <a href="pet_details.php?id=<?php echo $pet['id']; ?>" 
                               class="w-full bg-center bg-no-repeat aspect-[3/4] bg-cover rounded-lg overflow-hidden">
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" 
                                     src="<?php echo htmlspecialchars(get_primary_image($pet['id'], $conn)); ?>" 
                                     alt="Photo of <?php echo htmlspecialchars($pet['name']); ?>">
                            </a>
                            <div>
                                <p class="text-lg font-semibold leading-normal">
                                    <?php echo htmlspecialchars($pet['name']); ?>
                                </p>
                                <p class="text-sm font-normal text-text-muted-light dark:text-text-muted-dark">
                                    <?php echo htmlspecialchars($pet['breed']); ?>, <?php echo htmlspecialchars($pet['age']); ?>
                                </p>
                                <a class="text-sm font-medium text-primary mt-1 inline-block hover:underline" 
                                   href="pet_details.php?id=<?php echo $pet['id']; ?>">
                                    View Profile
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>

                <?php else: ?>
                    <p class="col-span-4 text-center text-gray-500">
                        No pets are available at the moment. Please check back later!
                    </p>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="w-full py-12 md:py-20 lg:py-24 bg-surface-light dark:bg-surface-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold leading-tight tracking-[-0.015em]">
                    Your Adoption Journey is Simple
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">

                <div class="flex flex-col items-center gap-4 p-6">
                    <div class="flex items-center justify-center size-16 bg-primary/20 rounded-full text-primary">
                        <span class="material-symbols-outlined text-4xl">search</span>
                    </div>
                    <h3 class="text-xl font-bold">1. Search & Discover</h3>
                </div>

                <div class="flex flex-col items-center gap-4 p-6">
                    <div class="flex items-center justify-center size-16 bg-primary/20 rounded-full text-primary">
                        <span class="material-symbols-outlined text-4xl">favorite</span>
                    </div>
                    <h3 class="text-xl font-bold">2. Meet & Greet</h3>
                </div>

                <div class="flex flex-col items-center gap-4 p-6">
                    <div class="flex items-center justify-center size-16 bg-primary/20 rounded-full text-primary">
                        <span class="material-symbols-outlined text-4xl">home</span>
                    </div>
                    <h3 class="text-xl font-bold">3. Welcome Home</h3>
                </div>

            </div>
        </div>
    </section>
</main>

<?php 
// Include the universal footer
include 'includes/footer.php'; 
?>
