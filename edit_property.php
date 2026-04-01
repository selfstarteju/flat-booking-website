<?php
require_once 'includes/config.php';

// Authentication Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['user_id'];
$property_id = isset($_GET['id']) ? sanitize($_GET['id']) : null;

if (!$property_id) {
    header("Location: my_properties.php");
    exit();
}

// Check ownership
$check = $conn->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
$check->bind_param("ii", $property_id, $owner_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows === 0) {
    echo "Property not found or unauthorized.";
    exit();
}

$property = $res->fetch_assoc();
$error = '';
$success = '';

// Handle Delete Image
if (isset($_POST['delete_image_id'])) {
    $img_id = sanitize($_POST['delete_image_id']);
    // Verify image belongs to this property
    $img_check = $conn->prepare("SELECT image_path FROM property_images WHERE id = ? AND property_id = ?");
    $img_check->bind_param("ii", $img_id, $property_id);
    $img_check->execute();
    $img_res = $img_check->get_result();
    
    if ($img_res->num_rows > 0) {
        $img_data = $img_res->fetch_assoc();
        if (unlink($img_data['image_path'])) {
            $conn->query("DELETE FROM property_images WHERE id = $img_id");
            $success = "Image deleted successfully.";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['delete_image_id'])) {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $price = sanitize($_POST['price']);
    $location = sanitize($_POST['location']);
    $latitude = sanitize($_POST['latitude']);
    $longitude = sanitize($_POST['longitude']);
    $bhk_type = sanitize($_POST['bhk_type']);
    $amenities = isset($_POST['amenities']) ? implode(', ', $_POST['amenities']) : '';

    if (empty($latitude) || empty($longitude)) {
        $latitude = NULL;
        $longitude = NULL;
    }

    $stmt = $conn->prepare("UPDATE properties SET title = ?, description = ?, price = ?, location = ?, latitude = ?, longitude = ?, bhk_type = ?, amenities = ?, status = 'pending' WHERE id = ? AND owner_id = ?");
    $stmt->bind_param("ssdsddssii", $title, $description, $price, $location, $latitude, $longitude, $bhk_type, $amenities, $property_id, $owner_id);
    
    if ($stmt->execute()) {
        // Handle New Image Uploads
        if (!empty($_FILES['images']['name'][0])) {
            $upload_dir = 'uploads/';
            foreach ($_FILES['images']['name'] as $key => $filename) {
                $tmp_name = $_FILES['images']['tmp_name'][$key];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $new_filename = uniqid('prop_') . '_' . time() . '.' . $ext;
                $target_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($tmp_name, $target_path)) {
                    $img_stmt = $conn->prepare("INSERT INTO property_images (property_id, image_path) VALUES (?, ?)");
                    $img_stmt->bind_param("is", $property_id, $target_path);
                    $img_stmt->execute();
                }
            }
        }
        $success = "Property updated successfully! It is pending re-approval.";
        // Refresh data
        $check->execute();
        $property = $check->get_result()->fetch_assoc();
    } else {
        $error = "Failed to update property.";
    }
}

// Fetch Current Images
$img_query = $conn->query("SELECT * FROM property_images WHERE property_id = $property_id");

require_once 'includes/header.php';
?>

<style>
    .image-preview-container {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 15px;
    }
    .preview-img {
        width: 120px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #E2E8F0;
    }
    .existing-img-card {
        position: relative;
        width: 120px;
        height: 100px;
    }
    .delete-img-btn {
        position: absolute;
        top: -10px;
        right: -10px;
        background: red;
        color: white;
        border: none;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 5;
    }
    .amenity-checkbox { display: none; }
    .amenity-label {
        display: inline-block;
        padding: 8px 16px;
        border: 2px solid #E2E8F0;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.9rem;
        color: var(--text-muted);
    }
    .amenity-checkbox:checked + .amenity-label {
        background: rgba(79, 70, 229, 0.1);
        border-color: var(--primary-color);
        color: var(--primary-color);
        font-weight: 600;
    }
</style>

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                    <i class="bi bi-pencil-square fs-2"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">Edit Property</h2>
                    <p class="text-muted mb-0">Modify your listing details.</p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger rounded-4 border-0 shadow-sm"><?= $error ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success rounded-4 border-0 shadow-sm"><i class="bi bi-check-circle-fill me-2"></i><?= $success ?></div>
            <?php endif; ?>

            <div class="glass-panel p-4 p-md-5">
                <form action="" method="POST" enctype="multipart/form-data">
                    <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">1. Basic Information</h5>
                    <div class="row g-4 mb-5">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Property Title *</label>
                            <input type="text" name="title" class="form-control form-control-custom" required value="<?= htmlspecialchars($property['title']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Property Type *</label>
                            <select name="bhk_type" class="form-select form-control-custom" required>
                                <?php $types = ['1BHK', '2BHK', '3BHK', '4+BHK', 'Studio']; ?>
                                <?php foreach($types as $t): ?>
                                    <option value="<?= $t ?>" <?= ($property['bhk_type'] == $t) ? 'selected' : '' ?>><?= $t ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Property Description *</label>
                            <textarea name="description" class="form-control form-control-custom" rows="4" required><?= htmlspecialchars($property['description']) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Monthly Rent (₹) *</label>
                            <input type="number" name="price" class="form-control form-control-custom" required value="<?= $property['price'] ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Full Address / Location *</label>
                            <input type="text" name="location" class="form-control form-control-custom" required value="<?= htmlspecialchars($property['location']) ?>">
                        </div>
                    </div>

                    <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">2. Map Coordinates</h5>
                    <div class="row g-4 mb-5 p-4 bg-light rounded-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Latitude</label>
                            <input type="text" name="latitude" class="form-control form-control-custom bg-white" value="<?= $property['latitude'] ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Longitude</label>
                            <input type="text" name="longitude" class="form-control form-control-custom bg-white" value="<?= $property['longitude'] ?>">
                        </div>
                    </div>

                    <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">3. Amenities</h5>
                    <div class="row g-3 mb-5">
                        <?php 
                        $all_amenities = ['WiFi', 'AC', 'Washing Machine', 'Refrigerator', 'TV', 'Geyser', 'Parking', 'Gym', 'Swimming Pool', 'Security', 'Lift', 'Balcony'];
                        $current_amenities = array_map('trim', explode(',', $property['amenities']));
                        foreach ($all_amenities as $index => $am):
                        ?>
                        <div class="col-auto">
                            <input type="checkbox" name="amenities[]" value="<?= $am ?>" id="amenity_<?= $index ?>" class="amenity-checkbox" <?= in_array($am, $current_amenities) ? 'checked' : '' ?>>
                            <label for="amenity_<?= $index ?>" class="amenity-label"><?= $am ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">4. Property Gallery</h5>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-muted mb-3">Existing Images</label>
                        <div class="d-flex flex-wrap gap-4">
                            <?php while($img = $img_query->fetch_assoc()): ?>
                                <div class="existing-img-card">
                                    <form action="" method="POST" class="d-inline">
                                        <input type="hidden" name="delete_image_id" value="<?= $img['id'] ?>">
                                        <button type="submit" class="delete-img-btn" onclick="return confirm('Delete this image?')"><i class="bi bi-x"></i></button>
                                    </form>
                                    <img src="<?= htmlspecialchars($img['image_path']) ?>" class="preview-img">
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <div class="mb-5 p-4 border border-2 border-dashed rounded-4 bg-light text-center">
                        <i class="bi bi-cloud-arrow-up text-primary fs-1"></i>
                        <h5 class="fw-bold mt-2">Add New Images</h5>
                        <input type="file" name="images[]" id="images" class="form-control d-none" multiple accept="image/*" onchange="previewImages()">
                        <button type="button" class="btn btn-outline-primary rounded-pill px-4 mt-2" onclick="document.getElementById('images').click()">Browse New</button>
                        <div id="image-preview" class="image-preview-container justify-content-center"></div>
                    </div>

                    <div class="d-flex gap-3 mt-5">
                        <button type="submit" class="btn btn-primary-custom flex-grow-1 py-3 rounded-pill fs-5 shadow">Update Listing</button>
                        <a href="my_properties.php" class="btn btn-outline-secondary px-5 py-3 rounded-pill">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImages() {
    const previewContainer = document.getElementById("image-preview");
    const fileInput = document.getElementById("images");
    previewContainer.innerHTML = "";
    if (fileInput.files) {
        [].forEach.call(fileInput.files, function(file) {
            const reader = new FileReader();
            reader.addEventListener("load", function() {
                const image = new Image();
                image.src = this.result;
                image.className = "preview-img shadow-sm";
                previewContainer.appendChild(image);
            });
            reader.readAsDataURL(file);
        });
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
