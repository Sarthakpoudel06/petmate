<?php
session_start();
// Prevent admin accounts from accessing user interface
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { header('Location: ../admin/index.php'); exit; }
include '../includes/db.php';
include '../includes/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (empty($_POST['pet_id']) || !is_numeric($_POST['pet_id'])) { die('Invalid Request.'); }
    $pet_id = (int)$_POST['pet_id'];

    // Verify ownership
    $stmt = $conn->prepare("SELECT id FROM pets WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $pet_id, $user_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) { die('Unauthorized.'); }
    $stmt->close();

    // Sanitize
    $name = $conn->real_escape_string($_POST['name']);
    $type = $conn->real_escape_string($_POST['type']);
    $breed = $conn->real_escape_string($_POST['breed']);
    $age = $conn->real_escape_string($_POST['age']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $size = $conn->real_escape_string($_POST['size']);
    $location = $conn->real_escape_string($_POST['location']);
    $vaccination_status = $conn->real_escape_string($_POST['vaccination_status']);
    $description = $conn->real_escape_string($_POST['description']);
    $adoption_fee = (float)$_POST['adoption_fee'];

    // Update pet (reset to pending)
    $update_stmt = $conn->prepare("UPDATE pets SET name = ?, type = ?, breed = ?, age = ?, gender = ?, size = ?, location = ?, vaccination_status = ?, description = ?, adoption_fee = ?, status = 'pending' WHERE id = ?");
    $update_stmt->bind_param("sssssssssdi", $name, $type, $breed, $age, $gender, $size, $location, $vaccination_status, $description, $adoption_fee, $pet_id);
    if(!$update_stmt->execute()) { die('Error updating record: ' . $update_stmt->error); }
    $update_stmt->close();

    // Optional image upload
    if (isset($_FILES['primary_image']) && $_FILES['primary_image']['error'] == 0) {
        $old_img_stmt = $conn->prepare("SELECT image_path FROM pet_images WHERE pet_id = ? AND is_primary = 1");
        $old_img_stmt->bind_param("i", $pet_id);
        $old_img_stmt->execute();
        $old_img_path = ($res = $old_img_stmt->get_result()) && $res->num_rows ? $res->fetch_assoc()['image_path'] : null;
        $old_img_stmt->close();

        $target_dir_fs = realpath(__DIR__ . '/../') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'pets' . DIRECTORY_SEPARATOR;
        if (!is_dir($target_dir_fs)) { mkdir($target_dir_fs, 0755, true); }
        $ext = pathinfo($_FILES['primary_image']['name'], PATHINFO_EXTENSION);
        $safe = uniqid('pet_', true) . '.' . $ext;
        $target_fs = $target_dir_fs . $safe;
        $target_rel = 'uploads/pets/' . $safe; // stored in DB

        if (move_uploaded_file($_FILES['primary_image']['tmp_name'], $target_fs)) {
            // Ensure a primary row exists; if not, insert, else update
            $check_stmt = $conn->prepare("SELECT id FROM pet_images WHERE pet_id = ? AND is_primary = 1");
            $check_stmt->bind_param("i", $pet_id);
            $check_stmt->execute();
            $has_primary = $check_stmt->get_result()->num_rows > 0;
            $check_stmt->close();

            if ($has_primary) {
                $update_img_stmt = $conn->prepare("UPDATE pet_images SET image_path = ? WHERE pet_id = ? AND is_primary = 1");
                $update_img_stmt->bind_param("si", $target_rel, $pet_id);
                $update_img_stmt->execute();
                $update_img_stmt->close();
            } else {
                $insert_img = $conn->prepare("INSERT INTO pet_images (pet_id, image_path, is_primary) VALUES (?, ?, 1)");
                $insert_img->bind_param("is", $pet_id, $target_rel);
                $insert_img->execute();
                $insert_img->close();
            }

            if ($old_img_path) {
                $old_fs = realpath(__DIR__ . '/../') . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $old_img_path);
                if ($old_fs && file_exists($old_fs)) { @unlink($old_fs); }
            }
        }
    }

    header('Location: listings.php?status=updated');
    exit;
}

// GET: show form
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { die('Invalid pet ID.'); }
$pet_id = (int)$_GET['id'];

// Verify ownership and fetch
$stmt = $conn->prepare("SELECT * FROM pets WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $pet_id, $user_id);
$stmt->execute();
$pet = $stmt->get_result()->fetch_assoc();
if (!$pet) { die('Pet not found or access denied.'); }
$stmt->close();

$img = get_primary_image($pet_id, $conn);
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Edit Pet - Petmate</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script id="tailwind-config"> tailwind.config = { darkMode: "class" } </script>
</head>
<body class="font-display bg-background-light">
<div class="relative flex min-h-screen w-full">


    <aside class="sticky top-0 h-screen w-72 flex-shrink-0 bg-surface-light p-6 border-r flex flex-col justify-between">
        <div>
            <a href="../index.php" class="flex items-center gap-2 mb-8"> <span class="material-symbols-outlined text-primary text-4xl" style="color: #a556f4ff;">pets</span><h1 class="text-2xl font-bold">Petmate</h1></a>
            <nav class="flex flex-col gap-2">
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="dashboard.php"><span class="material-symbols-outlined text-2xl">dashboard</span><p>Dashboard</p></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg  hover:bg-black/5 bg-primary/10 text-primary" href="profile.php"><span class="material-symbols-outlined text-2xl">account_circle</span><p>My Profile</p></a>

                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="listings.php"><span class="material-symbols-outlined text-2xl">pets</span><p>My Listings</p></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="wallet.php"><span class="material-symbols-outlined text-2xl">account_balance_wallet</span><p>My Wallet</p></a>
            </nav>
        </div>
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-colors" href="../logout.php"><span class="material-symbols-outlined">logout</span><p>Logout</p></a>
    </aside>


    <main class="flex-1 p-8 overflow-y-auto">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">Edit Pet</h1>

            <div class="mb-6 flex items-center gap-4">
                <div class="w-24 h-24 rounded-md bg-center bg-cover border" style='background-image: url("<?php echo htmlspecialchars($img); ?>");'></div>
                <div class="text-sm text-text-muted-light">Current Primary Image</div>
            </div>

            <form method="POST" enctype="multipart/form-data" class="space-y-4 bg-surface-light p-6 rounded-xl border">
                <input type="hidden" name="pet_id" value="<?php echo $pet_id; ?>" />
                <div>
                    <label class="block text-sm font-medium">Name</label>
                    <input class="mt-1 w-full rounded-md border-gray-300" type="text" name="name" required value="<?php echo htmlspecialchars($pet['name']); ?>" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Type</label>
                        <select class="mt-1 w-full rounded-md border-gray-300" name="type" required>
                            <option value="Dog" <?php echo ($pet['type']==='Dog')?'selected':''; ?>>Dog</option>
                            <option value="Cat" <?php echo ($pet['type']==='Cat')?'selected':''; ?>>Cat</option>
                            <option value="Other" <?php echo ($pet['type']!=='Dog' && $pet['type']!=='Cat')?'selected':''; ?>>Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Breed</label>
                        <input class="mt-1 w-full rounded-md border-gray-300" type="text" name="breed" required value="<?php echo htmlspecialchars($pet['breed']); ?>" />
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Age</label>
                        <input class="mt-1 w-full rounded-md border-gray-300" type="number" name="age" step="0.1" min="0" value="<?php echo htmlspecialchars($pet['age']); ?>" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Gender</label>
                        <select class="mt-1 w-full rounded-md border-gray-300" name="gender">
                            <option value="Male" <?php echo ($pet['gender']==='Male')?'selected':''; ?>>Male</option>
                            <option value="Female" <?php echo ($pet['gender']==='Female')?'selected':''; ?>>Female</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Size</label>
                        <input class="mt-1 w-full rounded-md border-gray-300" type="text" name="size" value="<?php echo htmlspecialchars($pet['size']); ?>" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Location (City, State)</label>
                        <input class="mt-1 w-full rounded-md border-gray-300" type="text" name="location" value="<?php echo htmlspecialchars($pet['location']); ?>" />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium">Vaccination Status</label>
                    <select class="mt-1 w-full rounded-md border-gray-300" name="vaccination_status">
                        <option value="Up to date" <?php echo ($pet['vaccination_status']==='Up to date')?'selected':''; ?>>Up to date</option>
                        <option value="Partial" <?php echo ($pet['vaccination_status']==='Partial')?'selected':''; ?>>Partial</option>
                        <option value="Not vaccinated" <?php echo ($pet['vaccination_status']==='Not vaccinated')?'selected':''; ?>>Not vaccinated</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Description</label>
                    <textarea class="mt-1 w-full rounded-md border-gray-300" name="description" rows="5" required><?php echo htmlspecialchars($pet['description']); ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium">Adoption Fee (रु)</label>
                    <input class="mt-1 w-full rounded-md border-gray-300" type="number" name="adoption_fee" step="0.01" min="0" required value="<?php echo htmlspecialchars($pet['adoption_fee']); ?>" />
                </div>
                <div>
                    <label class="block text-sm font-medium">Replace Primary Image (optional)</label>
                    <input class="mt-1 w-full rounded-md border-gray-300" type="file" name="primary_image" accept="image/jpeg,image/png,image/webp" />
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 rounded-lg border text-black-500 font-semibold hover:bg-purple-500 transition-colors duration-200 ease-in-out">Save Changes</button>
                    <a href="listings.php" class="px-4 py-2 rounded-lg border text-red-500 hover:bg-red-500 hover:text-white transition-colors duration-200 ease-in-out hover:border-red-500">Cancel</a>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>