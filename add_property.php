<?php
require_once 'includes/config.php';

// Authentication Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_id = $_SESSION['user_id'];
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $price = sanitize($_POST['price']);
    $location = sanitize($_POST['location']);
    $latitude = sanitize($_POST['latitude']);
    $longitude = sanitize($_POST['longitude']);
    $bhk_type = sanitize($_POST['bhk_type']);
    $amenities = isset($_POST['amenities']) ? implode(', ', $_POST['amenities']) : '';

    // Validate coordinates
    if (empty($latitude) || empty($longitude)) {
        $latitude = NULL;
        $longitude = NULL;
    }

    // Insert Property First to get ID
    $stmt = $conn->prepare("INSERT INTO properties (owner_id, title, description, price, location, latitude, longitude, bhk_type, amenities, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("issdsddss", $owner_id, $title, $description, $price, $location, $latitude, $longitude, $bhk_type, $amenities);
    
    if ($stmt->execute()) {
        $property_id = $stmt->insert_id;
        
        // Handle Multiple Image Uploads
        if (!empty($_FILES['images']['name'][0])) {
            $upload_dir = 'uploads/';
            
            foreach ($_FILES['images']['name'] as $key => $filename) {
                // Ensure unique name
                $tmp_name = $_FILES['images']['tmp_name'][$key];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $new_filename = uniqid('prop_') . '_' . time() . '.' . $ext;
                $target_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($tmp_name, $target_path)) {
                    // Update Database
                    $img_stmt = $conn->prepare("INSERT INTO property_images (property_id, image_path) VALUES (?, ?)");
                    $img_stmt->bind_param("is", $property_id, $target_path);
                    $img_stmt->execute();
                }
            }
        }
        $success = "Property submitted successfully! It is pending admin approval before it goes live.";
    } else {
        $error = "Failed to submit property. Please check your inputs.";
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<style>
    /* Add Property Specific Styles */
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
    
    .amenity-checkbox {
        display: none;
    }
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
                    <i class="bi bi-building-add fs-2"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">List Your Property</h2>
                    <p class="text-muted mb-0">Fill in the details to add your flat to FlatBooks.</p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger rounded-4 border-0 shadow-sm"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success rounded-4 border-0 shadow-sm d-flex align-items-center flex-column text-center py-5">
                    <i class="bi bi-clock-history text-success mb-3" style="font-size: 4rem;"></i>
                    <h4 class="fw-bold">Property Pending Approval</h4>
                    <p class="mb-4 text-muted w-75 mx-auto">Your property has been successfully submitted! Our team will review your listing shortly. It will be visible to tenants once approved.</p>
                    <a href="my_properties.php" class="btn btn-primary-custom px-4 rounded-pill">View My Properties</a>
                </div>
            <?php else: ?>

            <div class="glass-panel p-4 p-md-5">
                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <!-- Section 1: Basic Info -->
                    <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">1. Basic Information</h5>
                    <div class="row g-4 mb-5">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Property Title *</label>
                            <input type="text" name="title" class="form-control form-control-custom" required placeholder="e.g. Luxury 2BHK with Sea View">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Property Type *</label>
                            <select name="bhk_type" class="form-select form-control-custom" required>
                                <option value="" disabled selected>Select Type</option>
                                <option value="1BHK">1 BHK</option>
                                <option value="2BHK">2 BHK</option>
                                <option value="3BHK">3 BHK</option>
                                <option value="4+BHK">4+ BHK</option>
                                <option value="Studio">Studio Apartment</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Property Description *</label>
                            <textarea name="description" class="form-control form-control-custom" rows="4" required placeholder="Describe your property fully..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Monthly Rent (₹) *</label>
                            <div class="input-group drop-shadow">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-currency-rupee fw-bold"></i></span>
                                <input type="number" name="price" class="form-control form-control-custom border-start-0" required placeholder="15000" min="1000">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Full Address / Location *</label>
                            <input type="text" name="location" class="form-control form-control-custom" required placeholder="E.g. Tower 3, Cyber City, Pune">
                        </div>
                    </div>

                    <!-- Section 2: Google Maps Integration -->
                    <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">2. Map Coordinates (Optional but Recommended)</h5>
                    <p class="text-muted small mb-3">Provide the exact latitude and longitude to show a Google Map on your property page. You can right click on Google Maps to get these coordinates.</p>
                    <div class="row g-4 mb-5 p-4 bg-light rounded-4">
                        <div class="col-md-6 position-relative">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Latitude</label>
                            <input type="text" name="latitude" id="lat" class="form-control form-control-custom bg-white" placeholder="e.g. 18.520430">
                        </div>
                        <div class="col-md-6 position-relative">
                            <label class="form-label fw-semibold text-muted small ms-1 text-uppercase tracking-wider">Longitude</label>
                            <input type="text" name="longitude" id="lng" class="form-control form-control-custom bg-white" placeholder="e.g. 73.856743">
                        </div>
                    </div>

                    <!-- Section 3: Amenities -->
                    <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">3. Amenities</h5>
                    <div class="row g-3 mb-5">
                        <?php 
                        $all_amenities = ['WiFi', 'AC', 'Washing Machine', 'Refrigerator', 'TV', 'Geyser', 'Parking', 'Gym', 'Swimming Pool', 'Security', 'Lift', 'Balcony'];
                        foreach ($all_amenities as $index => $am):
                        ?>
                        <div class="col-auto">
                            <input type="checkbox" name="amenities[]" value="<?= $am ?>" id="amenity_<?= $index ?>" class="amenity-checkbox">
                            <label for="amenity_<?= $index ?>" class="amenity-label"><i class="bi bi-plus-circle me-1"></i> <?= $am ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Section 4: Property Images (Multi-upload) -->
                    <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">4. Property Gallery (Multiple Images) *</h5>
                    <div class="mb-5 p-4 border border-2 border-dashed rounded-4 bg-light text-center" id="upload-zone" style="border-color: #CBD5E1 !important;">
                        <i class="bi bi-cloud-arrow-up text-primary" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold mt-3 mb-1">Select Property Images</h5>
                        <p class="text-muted small">Upload multiple high-quality photos to make your listing stand out.</p>
                        
                        <input type="file" name="images[]" id="images" class="form-control d-none" multiple accept="image/jpeg, image/png, image/webp" required onchange="previewImages()">
                        <button type="button" class="btn btn-outline-primary rounded-pill px-4 mt-2" onclick="document.getElementById('images').click()">
                            Browse Files
                        </button>

                        <div id="image-preview" class="image-preview-container justify-content-center"></div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-pill fs-5 fw-bold shadow-lg">Submit Property for Review</button>
                </form>
            </div>
            
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Image Preview Script for Multiple Uploads
function previewImages() {
    const previewContainer = document.getElementById("image-preview");
    const fileInput = document.getElementById("images");
    
    // Clear previous previews
    previewContainer.innerHTML = "";
    
    if (fileInput.files) {
        [].forEach.call(fileInput.files, readAndPreview);
    }
    
    function readAndPreview(file) {
        // Ensure it's an image
        if (!/\.(jpe?g|png|gif|webp)$/i.test(file.name)) return;
        
        const reader = new FileReader();
        reader.addEventListener("load", function() {
            const image = new Image();
            image.src = this.result;
            image.className = "preview-img shadow-sm";
            previewContainer.appendChild(image);
        });
        reader.readAsDataURL(file);
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
