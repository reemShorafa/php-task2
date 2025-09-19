<?php
session_start();

// مصفوفة المنتجات الأساسية
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            "id" => 1,
            "name" => "Laptop",
            "description" => "Core i7, 16GB RAM",
            "price" => 1200,
            "category" => "Electronics"
        ],
        [
            "id" => 2,
            "name" => "T-Shirt",
            "description" => "100% Cotton",
            "price" => 25,
            "category" => "Clothes"
        ]
    ];
}
$products = $_SESSION['products'];
$categories = ["Clothes", "Shoes", "Books", "Accessories", "Electronics"];
$errors = [];
$submittedData = [];
$successMsg = "";

function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// التحقق من إرسال الفورم
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // التحقق من الاسم
    if (empty($_POST["name"])) {
        $errors["nameErr"] = "Name is required";
    } else {
        $submittedData["name"] = test_input($_POST["name"]);
        if (!preg_match("/^\p{L}+$/u", $submittedData["name"])) {
            $errors["nameErr"] = "Just Characters are allowed!";
        }
    }

    // التحقق من الوصف
    if (empty($_POST["description"])) {
        $errors["descErr"] = "Description is required";
    } else {
        $submittedData["description"] = test_input($_POST["description"]);
    }

    // التحقق من السعر
    if (empty($_POST["price"])) {
        $errors["priceErr"] = "Price is required";
    } else {
        $submittedData["price"] = test_input($_POST["price"]);
        if (!is_numeric($submittedData["price"]) || $submittedData["price"] > 2000) {
            $errors["priceErr"] = "Price must be a number less than or equal to 2000";
        }
    }

    // التحقق من الفئة
    if (empty($_POST["category"])) {
        $errors["catErr"] = "Category is required";
    } else {
        $submittedData["category"] = test_input($_POST["category"]);
    }

    // إذا لا يوجد أخطاء
    if (empty($errors)) {
        // البحث عن المعرف (ID) المتاح التالي
        $nextId = 1;
        if (!empty($_SESSION['products'])) {
            $lastProduct = end($_SESSION['products']);
            $nextId = $lastProduct['id'] + 1;
        }

        $_SESSION['products'][] = [
            "id" => $nextId,
            "name" => $submittedData["name"],
            "description" => $submittedData["description"],
            "price" => $submittedData["price"],
            "category" => $submittedData["category"]
        ];

        $_SESSION["success_message"] = "تمت إضافة المنتج بنجاح!";
        $submittedData = []; // إعادة تعيين الفورم
        header("Location: " . $_SERVER['PHP_SELF']); // إعادة توجيه لمنع تكرار الإرسال
        exit();
    } else {
        $_SESSION['error_message'] = "Please fix the errors";
    }
}

// حذف منتج
if (isset($_POST['delete_id'])) {
    $newProducts = [];
    foreach ($_SESSION['products'] as $p) {
        if ($p['id'] != $_POST['delete_id']) {
            $newProducts[] = $p;
        }
    }
    $_SESSION['products'] = $newProducts;
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$products = $_SESSION['products'];
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .btn-primary { border-radius: 5px; }
        .form-control.is-invalid, .form-select.is-invalid { border-color: #dc3545; }
        .invalid-feedback { display: block; }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <h2 class="text-center mb-4">My Product Inventory</h2>

        <?php if (!empty($_SESSION["success_message"])): ?>
            <div class="alert alert-success"><?php echo $_SESSION["success_message"];
                unset($_SESSION["success_message"]); ?></div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error_message'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error_message'];
                unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>

        <div class="card mb-4 p-3">
            <form method="post" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control <?= isset($errors['nameErr']) ? 'is-invalid' : '' ?>" value="<?= $submittedData['name'] ?? '' ?>">
                    <div class="invalid-feedback"><?= $errors['nameErr'] ?? '' ?></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Price</label>
                    <input type="text" name="price" class="form-control <?= isset($errors['priceErr']) ? 'is-invalid' : '' ?>" value="<?= $submittedData['price'] ?? '' ?>">
                    <div class="invalid-feedback"><?= $errors['priceErr'] ?? '' ?></div>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control <?= isset($errors['descErr']) ? 'is-invalid' : '' ?>"><?= $submittedData['description'] ?? '' ?></textarea>
                    <div class="invalid-feedback"><?= $errors['descErr'] ?? '' ?></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select <?= isset($errors['catErr']) ? 'is-invalid' : '' ?>">
                        <option value="">-- Choose --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= (isset($submittedData['category']) && $submittedData['category'] == $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= $errors['catErr'] ?? '' ?></div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Add Product</button>
                </div>
            </form>
        </div>
        <div class="card p-3">
            <h5>Product List</h5>
            <table class="table table-striped" border="1px">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No products yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><?= $p['name'] ?></td>
                                <td><?= $p['description'] ?></td>
                                <td><?= $p['price'] ?></td>
                                <td><?= $p['category'] ?></td>
                                <td>
                                    <form method="post" style="display:inline">
                                        <input type="hidden" name="delete_id" value="<?= $p['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>