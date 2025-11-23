<!DOCTYPE html>
<html>
<head><title>Contact - Isaac Arch Technologies</title></head>
<body style="margin:0;font-family:Arial;background:#000;color:#fff;">

<div style="background:#007BFF;padding:24px;text-align:center;">
    <h1 style="margin:0;color:#fff;">Contact Us</h1>
</div>

<div style="max-width:700px;margin:28px auto;padding:18px;background:#0b0b0b;border-radius:8px;">
    <p style="color:#ccc;">Have a project? Send us a message and we'll respond soon.</p>
    <form action="save_message.php" method="POST" style="text-align:center;">
        <input name="name" required placeholder="Your name" style="width:90%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #222;"><br>
        <input name="email" type="email" required placeholder="Email" style="width:90%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #222;"><br>
        <textarea name="message" required placeholder="Message" style="width:90%;height:140px;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #222;"></textarea><br>
        <button type="submit" style="padding:12px 18px;background:#FFC107;color:#000;border:none;border-radius:10px;cursor:pointer;">Send Message</button>
    </form>
</div>

<div style="text-align:center;padding:12px;"><a href="index.php" style="padding:10px 14px;background:#28A745;color:#fff;border-radius:8px;text-decoration:none;">Back Home</a></div>
</body>
</html>