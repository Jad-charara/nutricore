<?php
session_start();

if (!isset($_SESSION['is_admin'])) {
    die("Access denied");
}

require "db.php";

$catSql = "SELECT * FROM categories";
$catResult = mysqli_query($conn, $catSql);

if (!$catResult) {
    die("Category query failed: " . mysqli_error($conn));
}

$sql = "SELECT orders.*, users.first_name, users.last_name, users.email
        FROM orders
        JOIN users ON orders.user_id = users.id
        ORDER BY orders.order_date DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

function status_class(string $status): string {
    $key = strtolower(trim($status));

    $map = [
        'pending' => 'status-pending',
        'processing' => 'status-processing',
        'shipped' => 'status-shipped',
        'delivered' => 'status-delivered',
        'completed' => 'status-completed',
        'cancelled' => 'status-cancelled',
    ];

    return $map[$key] ?? 'status-processing';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — NutriCore</title>

    <link rel="icon" href="nutriCoreLogo.jpg">
    <link rel="stylesheet" href="style.css">
</head>

<body class="admin-page">

    <?php require "partials/nav.php"; ?>

    <main class="admin-wrap">

        <header class="admin-header">
            <h1>Admin Panel</h1>
            <p>Add products and review customer orders.</p>

            <?php if (isset($_GET['product']) && $_GET['product'] === 'added'): ?>
                <p style="color: #4CAF50; font-weight: bold;">Product added successfully ✅</p>
            <?php endif; ?>
        </header>

        <div class="admin-grid">

            <section class="admin-card">

                <h2>Add Product</h2>

                <p class="card-hint">
                    Upload a product image and save the product into database.
                </p>

                <form method="POST"
                      action="admin_add_product_process.php"
                      enctype="multipart/form-data">

                    <label for="name">Product name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="e.g. Whey Protein Isolate"
                        required
                    >

                    <label for="description">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Short product description"
                        required
                    ></textarea>

                    <label for="price">Price ($)</label>
                    <input
                        type="number"
                        step="0.01"
                        id="price"
                        name="price"
                        placeholder="29.99"
                        required
                    >

                    <label for="image">Product Image</label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/*"
                        required
                    >

                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Choose category</option>

                        <?php while ($cat = mysqli_fetch_assoc($catResult)): ?>
                            <option value="<?= (int) $cat['id'] ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <button type="submit">Add Product</button>

                </form>

            </section>

            <section class="orders-section">

                <h2>Recent Orders</h2>

                <div class="orders-table-wrap">

                    <?php if (mysqli_num_rows($result) === 0): ?>

                        <p class="orders-empty">No orders yet.</p>

                    <?php else: ?>

                        <table class="orders-table">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php while ($order = mysqli_fetch_assoc($result)): ?>

                                    <tr>
                                        <td class="col-id">
                                            #<?= (int) $order['id'] ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($order['email']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($order['phone']) ?>
                                        </td>

                                        <td class="col-address" title="<?= htmlspecialchars($order['address']) ?>">
                                            <?= htmlspecialchars($order['address']) ?>
                                        </td>

                                        <td class="col-total">
                                            $<?= number_format((float) $order['total'], 2) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars(date('M j, Y', strtotime($order['order_date']))) ?>
                                        </td>

                                        <td>
                                            <span class="status <?= status_class($order['status']) ?>">
                                                <?= htmlspecialchars($order['status']) ?>
                                            </span>
                                        </td>
                                    </tr>

                                <?php endwhile; ?>

                            </tbody>

                        </table>

                    <?php endif; ?>

                </div>

            </section>

        </div>

    </main>

</body>
</html>