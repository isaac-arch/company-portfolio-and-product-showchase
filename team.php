<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head><title>Team - Isaac Arch Technologies</title></head>
<body style="margin:0;font-family:Arial;background:#000;color:#fff;">

<div style="background:#FFC107;padding:24px;text-align:center;">
    <h1 style="margin:0;color:#000;">Meet Our Team</h1>
</div>

<div style="max-width:1000px;margin:28px auto;padding:16px;display:flex;gap:16px;flex-wrap:wrap;">
<?php
$res = mysqli_query($conn, "SELECT * FROM team ORDER BY id ASC");
if(mysqli_num_rows($res) == 0){
    echo "<p style='color:#aaa;'>No team members yet. Import SQL.</p>";
} else {
    while($t = mysqli_fetch_assoc($res)){
        $img = !empty($t['photo']) ? "images/".htmlspecialchars($t['photo']) : "";
        echo "<div style='background:#111;padding:16px;border-radius:8px;width:260px;text-align:center;'>
                ".($img ? "<img src='".$img."' alt='' style='width:100%;height:140px;object-fit:cover;border-radius:6px;margin-bottom:8px;'>" : "")."
                <h4 style='color:#28A745;margin:6px 0;'>".htmlspecialchars($t['name'])."</h4>
                <p style='color:#ccc;margin:4px 0;'>".htmlspecialchars($t['role'])."</p>
              </div>";
    }
}
?>
</div>

<div style="text-align:center;padding:12px;"><a href="index.php" style="padding:10px 14px;background:#007BFF;color:#fff;border-radius:8px;text-decoration:none;">Back Home</a></div>

</body>
</html>