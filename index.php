<?php
require 'includes/db_connect.php';
$page_title = "Home";
$active = "index.php";

// Featured meals: the first three items from the database.
$featured = $conn->query("SELECT * FROM menu_items ORDER BY id LIMIT 3");
require 'includes/header.php';
?>
<section class="hero">
    <div class="hero-text">
        <span class="hero-kicker">A taste of Rwanda</span>
        <h1>Welcome to EASY AND DELICIOUS</h1>
        <p>Fresh, honest Rwandan food made from local ingredients. Come hungry, leave happy.</p>
        <a class="btn" href="reservation.php">Book a table</a>
        <a class="btn btn-outline" href="menu.php">See the menu</a>
    </div>
</section>

<section class="section narrow">
    <div class="section-heading">
        <h2>A kitchen with a story</h2>
    <p>EASY AND DELICIOUS serves the dishes we grew up with: charcoal brochettes, slow-cooked isombe and
    fresh juices pressed to order. Our team buys vegetables and fish from nearby farmers and
    markets every morning, so what reaches your plate is as fresh as we can make it.</p>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <h2>Popular from our kitchen</h2>
        <p>Freshly prepared favourites, made with local ingredients and plenty of care.</p>
    </div>
    <div class="grid">
        <?php while ($row = $featured->fetch_assoc()): ?>
            <article class="card">
                <img src="images/<?= e($row['image']) ?>" alt="<?= e($row['item_name']) ?>">
                <div class="card-body">
                    <h3><?= e($row['item_name']) ?></h3>
                    <p><?= e($row['description']) ?></p>
                    <p class="price"><?= number_format($row['price'], 0) ?> RWF</p>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
