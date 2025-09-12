<?php
session_start();

// session_destroy();

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        ['id' => 1, 'name' => 'Smart TV', 'description' => 'A 55-inch 4K Smart TV.', 'price' => 499.99, 'category' => 'Electronics'],
        ['id' => 2, 'name' => 'Coffee Maker', 'description' => 'Drip coffee machine with a glass carafe.', 'price' => 39.50, 'category' => 'Home Appliances']
    ];
}

$categories = ['Electronics', 'Home Appliances', 'Books', 'Clothing', 'Groceries'];
$errors = [];
$submittedData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedData = $_POST;

    $name = trim($submittedData['name'] ?? '');
    $description = trim($submittedData['description'] ?? '');
    $price = trim($submittedData['price'] ?? '');
    $category = trim($submittedData['category'] ?? '');

    if (empty($name)) {
        $errors['name'] = 'Product name is required.';
    }
    if (empty($description)) {
        $errors['description'] = 'Description is required.';
    }
    if (empty($price)) {
        $errors['price'] = 'Price is required.';
    } elseif (!is_numeric($price) || $price <= 0) {
        $errors['price'] = 'Price must be a positive number.';
    }
    if (empty($category)) {
        $errors['category'] = 'Category is required.';
    }

    if (empty($errors)) {
        $new_id = count($_SESSION['products']) > 0 ? max(array_column($_SESSION['products'], 'id')) + 1 : 1;
        
        $new_product = [
            'id' => $new_id,
            'name' => $name,
            'description' => $description,
            'price' => (float)$price,
            'category' => $category
        ];

        $_SESSION['products'][] = $new_product;

        $_SESSION['success_message'] = "Product '{$name}' was added successfully!";
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

$success_message = '';
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4">Product Management System</h1>

    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success">
            <?php echo $success_message; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <p class="mb-0">Please fix the following errors:</p>
        </div>
    <?php endif; ?>

    <div class="card mb-5">
        <div class="card-header"><h2>Product List</h2></div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Category</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['products'] as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['id']); ?></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['description']); ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($product['category']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2>Add New Product</h2></div>
        <div class="card-body">
            <form action="index.php" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" id="name" name="name" value="<?php echo htmlspecialchars($submittedData['name'] ?? ''); ?>">
                        <div class="invalid-feedback"><?php echo $errors['name'] ?? ''; ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="text" class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>" id="price" name="price" value="<?php echo htmlspecialchars($submittedData['price'] ?? ''); ?>">
                        <div class="invalid-feedback"><?php echo $errors['price'] ?? ''; ?></div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>" id="description" name="description" rows="3"><?php echo htmlspecialchars($submittedData['description'] ?? ''); ?></textarea>
                    <div class="invalid-feedback"><?php echo $errors['description'] ?? ''; ?></div>
                </div>
                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>" id="category" name="category">
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo (isset($submittedData['category']) && $submittedData['category'] == $cat) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?php echo $errors['category'] ?? ''; ?></div>
                </div>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>