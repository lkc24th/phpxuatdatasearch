<?php require_once './db/pdo.php'; ?>
<?php
$sql = "SELECT * FROM CATEGORIES LIMIT 5";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$categories = $stmt->fetchAll();
?>
<header id="header">
    <a href="index.html"><img src="./assets/img/logo.png" class="logo" alt="Logo"></a>
    <ul id="navbar">

        <li>
            <form action="search.php" method="get" class="form-search">
                <input class="form-control" type="text" name="key" placeholder="Enter Search">
                <button class="btn btn-primary" type="submit">Apply</button>
            </form>
        </li>
        <li><a class="active" href="index.html">Home</a></li>

        <!-- Dropdown Shop -->
        <li class="dropdown">
            <a href="shop.html">Shop</a>
            <ul class="dropdown-menu">
                <?php foreach ($categories as $category) { ?>
                    <li><a href="category.php?id=<?php echo $category['id']; ?>"><?php echo $category['name']; ?></a></li>
                <?php } ?>
            </ul>
        </li>

        <li><a href="blog.html">Blog</a></li>

        <!-- Dropdown About -->
        <li class="dropdown">
            <a href="about.html">About</a>
            <ul class="dropdown-menu">
                <li><a href="about-team.html">Our Team</a></li>
                <li><a href="about-story.html">Our Story</a></li>
                <li><a href="about-careers.html">Careers</a></li>
            </ul>
        </li>

        <li><a href="contact.html">Contact</a></li>
        <li><a href="cart.html"><i class="fa-solid fa-bag-shopping"></i></a></li>
        <li><a href="user.html"><i class="fa-solid fa-user"></i></a></li>
    </ul>
</header>