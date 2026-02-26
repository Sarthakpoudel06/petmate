<?php
include 'includes/db.php';
include 'includes/functions.php';
include 'includes/header.php';

// --- Filtering Logic ---
$filter_type = isset($_GET['type']) ? trim($_GET['type']) : '';
$filter_breed = isset($_GET['breed']) ? trim($_GET['breed']) : '';
$filter_q = isset($_GET['q']) ? trim($_GET['q']) : '';
$min_fee = isset($_GET['min_fee']) && is_numeric($_GET['min_fee']) ? (float)$_GET['min_fee'] : null;
$max_fee = isset($_GET['max_fee']) && is_numeric($_GET['max_fee']) ? (float)$_GET['max_fee'] : null;

$where = ["status = 'approved'"];
if ($filter_type === 'Dog' || $filter_type === 'Cat' || $filter_type === 'Other') {
    $where[] = "type = '" . $conn->real_escape_string($filter_type) . "'";
}
if ($filter_breed !== '') {
    $like = "%" . $conn->real_escape_string($filter_breed) . "%";
    $where[] = "breed LIKE '".$like."'";
}
if ($filter_q !== '') {
    $q = "%" . $conn->real_escape_string($filter_q) . "%";
    $where[] = "(name LIKE '".$q."' OR description LIKE '".$q."' OR location LIKE '".$q."')";
}
if ($min_fee !== null) {
    $where[] = "adoption_fee >= ".$min_fee;
}
if ($max_fee !== null) {
    $where[] = "adoption_fee <= ".$max_fee;
}
$where_clause = ' WHERE ' . implode(' AND ', $where);

// --- Pagination Logic ---
$results_per_page = 12; // How many pets to show per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$pagination_start = ($page - 1) * $results_per_page;

// Get total number of pets for pagination buttons
$total_pets_result = $conn->query("SELECT COUNT(*) as total FROM pets" . $where_clause);
$total_pets = $total_pets_result->fetch_assoc()['total'];
$total_pages = ceil($total_pets / $results_per_page);

// Fetch the pets for the current page
$query = "SELECT * FROM pets" . $where_clause . " ORDER BY created_at DESC LIMIT $pagination_start, $results_per_page";
$pets_result = $conn->query($query);
?>
<!-- Set the page-specific title -->
<title>Adopt a Pet - Petmate</title>

<main class="container mx-auto flex-1 px-4 py-8">
<div class="flex flex-col gap-8 lg:flex-row">
    <!-- Filtering Sidebar -->
    <aside class="w-full lg:w-72 xl:w-80 flex-shrink-0">
        <form class="sticky top-24 space-y-6 rounded-xl border border-border-light dark:border-border-dark p-6 bg-surface-light dark:bg-surface-dark" method="GET" action="pets.php">
            <h3 class="text-lg font-bold">Filters</h3>
            <div>
                <label class="mb-2 block text-sm font-semibold">Search</label>
                <input type="text" name="q" value="<?php echo htmlspecialchars($filter_q); ?>" placeholder="Search name, location..." class="w-full rounded-md border-gray-300" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Pet Type</label>
                <select name="type" class="w-full rounded-md border-gray-300">
                    <option value="">All</option>
                    <option value="Dog" <?php echo $filter_type==='Dog'?'selected':''; ?>>Dog</option>
                    <option value="Cat" <?php echo $filter_type==='Cat'?'selected':''; ?>>Cat</option>
                    <option value="Other" <?php echo $filter_type==='Other'?'selected':''; ?>>Other</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Breed</label>
                <input type="text" name="breed" value="<?php echo htmlspecialchars($filter_breed); ?>" placeholder="e.g., Labrador" class="w-full rounded-md border-gray-300" />
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-2 block text-sm font-semibold">Min Fee</label>
                    <input type="number" step="0.01" name="min_fee" value="<?php echo $min_fee!==null?htmlspecialchars($min_fee):''; ?>" class="w-full rounded-md border-gray-300" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold">Max Fee</label>
                    <input type="number" step="0.01" name="max_fee" value="<?php echo $max_fee!==null?htmlspecialchars($max_fee):''; ?>" class="w-full rounded-md border-gray-300" />
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 h-10 rounded-lg border hover:bg-primary text-black font-semibold">Apply</button>
                <a href="pets.php" class="flex-1 h-10 rounded-lg border hover:bg-primary flex items-center justify-center font-semibold">Reset</a>
            </div>
        </form>
    </aside>
    
    <!-- Main Content Area -->
    <div class="w-full">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3">
            <div>
                <h1 class="text-4xl font-black leading-tight tracking-tighter">Find Your New Best Friend</h1>
                <p class="mt-2 text-sm text-text-light/80">Showing <?php echo $pets_result->num_rows; ?> of <?php echo $total_pets; ?> pets</p>
            </div>
        </div>
        
        <!-- Card Grid -->
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php if ($pets_result->num_rows > 0): ?>
                <?php while($pet = $pets_result->fetch_assoc()): ?>
                    <div class="group flex flex-col overflow-hidden rounded-xl bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark shadow-sm transition-all hover:shadow-lg hover:-translate-y-1">
                        <a href="pet_details.php?id=<?php echo $pet['id']; ?>" class="relative">
                            <div class="w-full bg-center bg-no-repeat aspect-[4/3] bg-cover" style='background-image: url("<?php echo htmlspecialchars(get_primary_image($pet['id'], $conn)); ?>");'></div>
                        </a>
                        <div class="p-4 flex flex-col gap-2">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-base font-bold leading-normal"><?php echo htmlspecialchars($pet['name']); ?></p>
                                    <p class="text-xs text-text-light/70 dark:text-text-dark/70 leading-normal"><?php echo htmlspecialchars($pet['breed']); ?> • <?php echo htmlspecialchars($pet['age']); ?></p>
                                </div>
                                <div class="text-right text-muted-light font-bold text-sm"><?php echo format_currency($pet['adoption_fee']); ?></div>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="inline-block px-2 py-0.5 rounded-full bg-primary-alt/20 text-primary-alt text-xs font-semibold"><?php echo htmlspecialchars($pet['type']); ?></span>
                                    <span class="text-xs text-text-light/70 dark:text-text-dark/70 leading-normal material-symbols-outlined">location_on</span>
                                    <span class="text-xs text-text-light/70 dark:text-text-dark/70 leading-normal"><?php echo htmlspecialchars($pet['location']); ?></span>
                                </div>
                                <a href="pet_details.php?id=<?php echo $pet['id']; ?>" class="text-sm font-semibold text-primary hover:underline">View</a>
                                <?php
                                        $fsql = "select * from favorites where pet_id = ".$pet['id']." and user_id =".$_SESSION['user_id'];
                                        $fquery = mysqli_query($conn,$fsql);

                                        $count = mysqli_num_rows($fquery);
                                    if($count == 0){
                                ?>
                                <a href="pet_fav.php?status=1&id=<?php echo $pet['id']; ?>"><span class="material-symbols-outlined text-primary text-3xl cursor-pointer">favorite </span></a>
                                <?php } 
                                    else { 
                                ?>
                                <a href="pet_fav.php?status=0&id=<?php echo $pet['id']; ?>"><span class="material-symbols-outlined text-danger text-3xl cursor-pointer">
    favorite
</span>
 </a>
                                <?php  
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="col-span-full text-center py-10 text-text-muted-light">No pets found matching your criteria.</p>
            <?php endif; ?>
        </div>
        
        <!-- Pagination Controls -->
        <div class="mt-10 flex justify-center">
            <nav class="flex items-center gap-2">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="pets.php?page=<?php echo $i; ?>&type=<?php echo urlencode($filter_type); ?>&breed=<?php echo urlencode($filter_breed); ?>&q=<?php echo urlencode($filter_q); ?>&min_fee=<?php echo $min_fee!==null?urlencode($min_fee):''; ?>&max_fee=<?php echo $max_fee!==null?urlencode($max_fee):''; ?>" 
                       class="flex h-10 px-3 items-center justify-center rounded-lg border <?php echo ($page == $i ? 'bg-primary-alt text-white border-primary-alt' : 'bg-surface-light border-border-light'); ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </nav>
        </div>
    </div>
</div>
</main>

<?php 
include 'includes/footer.php'; 
?>