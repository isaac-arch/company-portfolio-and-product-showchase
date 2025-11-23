<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head><title>Gallery - Isaac Arch Technologies</title></head>
<body style="margin:0;font-family:Arial;background:#000;color:#fff;">
<div style="background:#28A745;padding:24px;text-align:center;">
    <h1 style="margin:0;color:#000;">Gallery</h1>
</div>

<div style="max-width:1000px;margin:24px auto;padding:12px;display:flex;gap:12px;flex-wrap:wrap;justify-content:center;">
<?php
$res = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
if(mysqli_num_rows($res) == 0){
    echo "<p style='color:#aaa;'>No images. Add images to /images and import SQL sample entries.</p>";
} else {
    while($g = mysqli_fetch_assoc($res)){
        $img = !empty($g['filename']) ? "images/".htmlspecialchars($g['filename']) : "";
        echo "<div style='width:260px;background:#0b0b0b;padding:10px;border-radius:8px;'>
                ".($img ? "<img src='".$img."' style='width:100%;height:160px;object-fit:cover;border-radius:6px;'>" : "<div style='height:160px;background:#222;border-radius:6px;'></div>")."
                <h4 style='color:#FFC107;margin:8px 0 0 0;'>".htmlspecialchars($g['title'])."</h4>
              </div>";
    }
}
?>
</div>

<div style="text-align:center;padding:12px;"><a href="index.php" style="padding:10px 14px;background:#007BFF;color:#fff;border-radius:8px;text-decoration:none;">Back Home</a></div>
</body>
</html>