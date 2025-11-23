<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head><title>Products - Isaac Arch Technologies</title></head>
<body style="margin:0;font-family:Arial;background:#000;color:#fff;">

<div style="background:#007BFF;padding:26px;text-align:center;">
    <h1 style="margin:0;color:#fff;">Products</h1>
</div>

<div style="max-width:1100px;margin:24px auto;padding:12px;">
<?php
$q = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
if(mysqli_num_rows($q) == 0){
    echo "<p style='color:#aaa;text-align:center;'>Products list is empty. Import SQL.</p>";
} else {
    echo "<div style='display:flex;gap:16px;flex-wrap:wrap;justify-content:center;'>";
    while($p = mysqli_fetch_assoc($q)){
        $img = !empty($p['image']) ? "images/".htmlspecialchars($p['image']) : "";
        echo "<div style='background:#0b0b0b;padding:16px;border-radius:10px;width:300px;border:1px solid #111;text-align:left;'>
            ".($img ? "<img src='".$img."' alt='' style='width:100%;height:160px;object-fit:cover;border-radius:6px;margin-bottom:10px;'>" : "")."
            <h3 style='color:#28A745;margin:0 0 8px 0;'>".htmlspecialchars($p['name'])."</h3>
            <p style='color:#ddd;margin:0 0 10px 0;'>".htmlspecialchars(substr($p['description'],0,140))."...</p>
            <p style='color:#FFC107;font-weight:bold;margin:0 0 12px 0;'>₦".number_format($p['price'])."</p>
            <button style='padding:10px 12px;background:#007BFF;color:white;border:none;border-radius:8px;cursor:pointer;'>Enquire</button>
        </div>";
    }
    echo "</div>";
}
?>
</div>

<div style="text-align:center;padding:12px;"><a href="index.php" style="padding:10px 14px;background:#28A745;color:#fff;border-radius:8px;text-decoration:none;">Back Home</a></div>
</body>
</html>