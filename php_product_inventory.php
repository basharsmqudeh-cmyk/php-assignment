<?php
session_start();

// Part 1: Data Structure & Initialization
$products = [
    [
        'id' => 1,
        'name' => 'Samsung Galaxy S24',
        'description' => 'Latest Samsung smartphone with advanced camera features',
        'price' => 999.99,
        'category' => 'Electronics'
    ],
    [
        'id' => 2,
        'name' => 'Nike Air Max 270',
        'description' => 'Comfortable running shoes with excellent cushioning',
        'price' => 150.00,
        'category' => 'Sports'
    ]
];

// Available categories for dropdown
$categories = ['Electronics', 'Clothing', 'Sports', 'Books', 'Home & Garden', 'Other'];

// Initialize variables
$errors = [];
$submittedData = [];
$successMessage = '';

// Part 2: Form Handling & Validation Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Store submitted data for form persistence
    $submittedData = $_POST;
    
    // Sanitize inputs
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category = trim($_POST['category'] ?? '');
    
    // Validation
    if (empty($name)) {
        $errors['name'] = 'Product name is required';
    } elseif (strlen($name) < 2) {
        $errors['name'] = 'Product name must be at least 2 characters';
    }
    
    if (empty($description)) {
        $errors['description'] = 'Product description is required';
    } elseif (strlen($description) < 10) {
        $errors['description'] = 'Description must be at least 10 characters';
    }
    
    if (empty($price)) {
        $errors['price'] = 'Price is required';
    } elseif (!is_numeric($price)) {
        $errors['price'] = 'Price must be a valid number';
    } elseif ($price <= 0) {
        $errors['price'] = 'Price must be greater than 0';
    }
    
    if (empty($category)) {
        $errors['category'] = 'Please select a category';
    } elseif (!in_array($category, $categories)) {
        $errors['category'] = 'Please select a valid category';
    }
    
    // Process valid data
    if (empty($errors)) {
        // Generate new unique ID
        $newId = max(array_column($products, 'id')) + 1;
        
        // Add new product to array
        $products[] = [
            'id' => $newId,
            'name' => htmlspecialchars($name),
            'description' => htmlspecialchars($description),
            'price' => (float)$price,
            'category' => htmlspecialchars($category)
        ];
        
        // Set success message
        $successMessage = 'Product added successfully!';
        
        // Clear form data
        $submittedData = [];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory Management</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">
                    <i class="bi bi-box-seam"></i> Product Inventory Management
                </h1>
            </div>
        </div>

        <!-- Success Message -->
        <?php if (!empty($successMessage)): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill"></i> <?php echo $successMessage; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Error Messages -->
        <?php if (!empty($errors)): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> 
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row">
            <!-- Add Product Form -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-plus-circle"></i> Add New Product
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Product Name *</label>
                                <input 
                                    type="text" 
                                    class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                                    id="name" 
                                    name="name" 
                                    value="<?php echo htmlspecialchars($submittedData['name'] ?? ''); ?>"
                                    placeholder="Enter product name">
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['name']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea 
                                    class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>" 
                                    id="description" 
                                    name="description" 
                                    rows="3" 
                                    placeholder="Enter product description"><?php echo htmlspecialchars($submittedData['description'] ?? ''); ?></textarea>
                                <?php if (isset($errors['description'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['description']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">Price ($) *</label>
                                <input 
                                    type="number" 
                                    step="0.01" 
                                    class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>" 
                                    id="price" 
                                    name="price" 
                                    value="<?php echo htmlspecialchars($submittedData['price'] ?? ''); ?>"
                                    placeholder="0.00">
                                <?php if (isset($errors['price'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['price']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label">Category *</label>
                                <select class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>" id="category" name="category">
                                    <option value="">Select a category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat; ?>" 
                                            <?php echo (isset($submittedData['category']) && $submittedData['category'] === $cat) ? 'selected' : ''; ?>>
                                            <?php echo $cat; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($errors['category'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['category']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-plus-lg"></i> Add Product
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Product List -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-list-ul"></i> Product List (<?php echo count($products); ?> items)
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($products)): ?>
                            <div class="text-center p-4">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                                <p class="text-muted mt-2">No products found. Add your first product!</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Description</th>
                                            <th scope="col">Price</th>
                                            <th scope="col">Category</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($products as $product): ?>
                                            <tr>
                                                <td>
                                                    <span class="badge bg-secondary"><?php echo $product['id']; ?></span>
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?php echo htmlspecialchars(strlen($product['description']) > 50 ? substr($product['description'], 0, 50) . '...' : $product['description']); ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <span class="text-success fw-bold">
                                                        $<?php echo number_format($product['price'], 2); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info text-dark">
                                                        <?php echo htmlspecialchars($product['category']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="row mt-4">
            <div class="col-12">
                <footer class="text-center text-muted">
                    <hr>
                    <p>&copy; 2024 Product Inventory Management System | Built with PHP & Bootstrap</p>
                </footer>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>