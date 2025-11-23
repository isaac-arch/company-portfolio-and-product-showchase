<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head><title>Isaac Arch Technologies - Home</title></head>
<body style="margin:0;font-family:Arial, sans-serif;background:#000;color:#fff;">

<!-- Header -->
<div style="background:#007BFF;padding:36px 20px;text-align:center;">
    <h1 style="margin:0;color:white;font-size:34px;">Isaac Arch Technologies</h1>
    <p style="margin:6px 0 0 0;color:#fffb; font-size:16px;">Innovating the Future — Abuja, Nigeria</p>
</div>

<!-- Nav -->
<div style="text-align:center;padding:16px;background:#070707;">
    <a href="index.php" style="margin:6px;padding:10px 18px;border-radius:8px;background:#28A745;color:white;text-decoration:none;">Home</a>
    <a href="about.html" style="margin:6px;padding:10px 18px;border-radius:8px;background:#FFC107;color:black;text-decoration:none;">About</a>
    <a href="products.php" style="margin:6px;padding:10px 18px;border-radius:8px;background:#007BFF;color:white;text-decoration:none;">Products</a>
    <a href="services.html" style="margin:6px;padding:10px 18px;border-radius:8px;background:#28A745;color:white;text-decoration:none;">Services</a>
    <a href="gallery.php" style="margin:6px;padding:10px 18px;border-radius:8px;background:#FFC107;color:black;text-decoration:none;">Gallery</a>
    <a href="faqs.html" style="margin:6px;padding:10px 18px;border-radius:8px;background:#007BFF;color:white;text-decoration:none;">FAQs</a>
    <a href="team.php" style="margin:6px;padding:10px 18px;border-radius:8px;background:#28A745;color:white;text-decoration:none;">Team</a>
    <a href="contact.php" style="margin:6px;padding:10px 18px;border-radius:8px;background:#FFC107;color:black;text-decoration:none;">Contact</a>
</div>

<!-- Hero -->
<div style="background: linear-gradient(90deg, #071b2e 0%, #00121a 100%); padding:60px 20px; text-align:center;">
    <h2 style="color:#FFC107; margin:0 0 12px 0;">We build software that solves real problems</h2>
    <p style="color:#ddd; max-width:820px; margin:auto; font-size:18px;">
        Isaac Arch Technologies delivers reliable software, ICT consultancy, and product development.
        Explore our products, services and portfolio below.
    </p>

    <div style="margin-top:24px;">
        <a href="products.php" style="display:inline-block;margin:6px;padding:12px 20px;border-radius:12px;background:#28A745;color:#fff;text-decoration:none;">See Products</a>
        <a href="contact.php" style="display:inline-block;margin:6px;padding:12px 20px;border-radius:12px;background:#FFC107;color:#000;text-decoration:none;">Contact Us</a>
    </div>
</div>

<!-- Features -->
<div style="max-width:1000px;margin:36px auto;padding:0 16px; display:flex; gap:18px; flex-wrap:wrap;">
    <div style="flex:1;min-width:260px;background:#0b0b0b;padding:18px;border-radius:8px;border:1px solid #111;">
        <h3 style="color:#28A745;margin:0 0 8px 0;">Software Solutions</h3>
        <p style="color:#ccc;">Custom web and mobile apps tailored for businesses.</p>
    </div>

    <div style="flex:1;min-width:260px;background:#0b0b0b;padding:18px;border-radius:8px;border:1px solid #111;">
        <h3 style="color:#007BFF;margin:0 0 8px 0;">ICT Consultancy</h3>
        <p style="color:#ccc;">Strategy, deployment and technical training for your team.</p>
    </div>

    <div style="flex:1;min-width:260px;background:#0b0b0b;padding:18px;border-radius:8px;border:1px solid #111;">
        <h3 style="color:#FFC107;margin:0 0 8px 0;">Product Development</h3>
        <p style="color:#ccc;">Prototype to production — we ship working products.</p>
    </div>
</div>

<!-- Latest products (few) -->
<div style="max-width:1000px;margin:20px auto;padding:0 16px;">
    <h3 style="color:#FFC107;">Featured Products</h3>
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
    <?php
    $q = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 3");
    if(mysqli_num_rows($q) == 0){
        echo "<p style='color:#aaa;'>No products yet. Import SQL.</p>";
    } else {
        while($r = mysqli_fetch_assoc($q)){
            echo "<div style='background:#111;padding:16px;border-radius:8px;width:300px;'>
                <h4 style='color:#28A745;margin:0;'>".htmlspecialchars($r['name'])."</h4>
                <p style='color:#ddd;'>".htmlspecialchars(substr($r['description'],0,120))."...</p>
                <p style='color:#FFC107;font-weight:bold;'>₦".number_format($r['price'])."</p>
                <a href='products.php' style='display:inline-block;margin-top:8px;padding:8px 12px;background:#007BFF;color:white;border-radius:8px;text-decoration:none;'>View Products</a>
            </div>";
        }
    }
    ?>
    </div>
</div>

<!-- Footer -->
<div style="text-align:center;padding:20px;color:#888;margin-top:30px;">
    &copy; <?php echo date("Y"); ?> Isaac Arch Technologies, Abuja Nigeria
</div>

</body>
</html>