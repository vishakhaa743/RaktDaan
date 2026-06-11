<?php
// 1. Database connection file को शामिल करना
require_once 'db_config.php';

$message = "";

// 2. when user submits reviews(POST Request)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $rating = intval($_POST['rating']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    if (!empty($name) && !empty($contact) && $rating >= 1 && $rating <= 5 && !empty($comment)) {
        $sql = "INSERT INTO reviews (name, email_or_phone, rating, comment) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssis", $name, $contact, $rating, $comment);
            if (mysqli_stmt_execute($stmt)) {
                $message = "<p style='color: #2e7d32; font-weight: bold; background: #e8f5e9; padding: 10px; border-radius: 5px; text-align: center;'>Thank you for your feedback!</p>";
            } else {
                $message = "<p style='color: #c62828; font-weight: bold; background: #ffebee; padding: 10px; border-radius: 5px; text-align: center;'>Error saving feedback. Please try again.</p>";
            }
        }
    } else {
        $message = "<p style='color: #c62828; font-weight: bold; background: #ffebee; padding: 10px; border-radius: 5px; text-align: center;'>Please fill all fields and select a rating.</p>";
    }
}

// 3. displaying other users reviews(without Contact info)
$fetch_sql = "SELECT name, rating, comment, created_at FROM reviews ORDER BY created_at DESC";
$reviews_result = mysqli_query($conn, $fetch_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raktdaan - Ratings & Reviews</title>

    <style>
    /* INDEX PAGE CSS MATCHING */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', sans-serif;
    }

    /* FEEDBACK SPECIFIC BACKGROUND IMAGE (DIFFERENT FROM INDEX) */
    body {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                    url('https://images.unsplash.com/photo-1615461066870-6b11536d50f4?auto=format&fit=crop&w=1200&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* HEADER (SAME AS INDEX) */
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 40px;
        background: linear-gradient(135deg, #e53935, #ff9933);
        color: white;
        width: 100%;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .logo img {
        width: 55px;
        border-radius: 50%;
    }

    .logo h1 {
        font-size: 26px;
    }

    .logo p {
        font-size: 12px;
    }

    /* NAVBAR (SAME AS INDEX) */
    nav a {
        color: white;
        text-decoration: none;
        margin-left: 25px;
        font-weight: bold;
        transition: 0.3s;
    }

    nav a:hover {
        color: #ffe0b2;
    }

    /* MAIN CONTENT AREA */
    .main-content {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
    }

    /* FEEDBACK CONTAINER */
    .feedback-container {
        max-width: 650px;
        width: 100%;
        background: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }

    .feedback-container h2, .feedback-container h3 {
        color: #e53935;
        margin-bottom: 20px;
        text-align: center;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }

    .form-group input, .form-group textarea, .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
    }

    /* SUBMIT BUTTON (THEME MATCHED) */
    .btn-submit {
        background: linear-gradient(135deg, #e53935, #ff7043);
        color: white;
        padding: 12px;
        border: none;
        border-radius: 30px;
        font-weight: bold;
        font-size: 16px;
        width: 100%;
        cursor: pointer;
        transition: 0.3s;
        text-transform: uppercase;
        margin-top: 10px;
    }

    .btn-submit:hover {
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(229,57,53,0.4);
    }

    /* REVIEWS SECTION */
    .review-card {
        background: white;
        padding: 15px;
        border-left: 5px solid #e53935;
        margin-bottom: 15px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .stars {
        color: #ff9933;
        font-weight: bold;
        margin-left: 10px;
    }

    .review-date {
        font-size: 12px;
        color: #777;
        display: block;
        margin-top: 5px;
    }

    /* FOOTER (SAME AS INDEX) */
    footer {
        background: #b71c1c;
        color: white;
        text-align: center;
        padding: 15px;
        width: 100%;
    }
    </style>
</head>
<body>

<!-- HEADER (SAME AS INDEX) -->
<header>
    <div class="logo">
        <img src="logo.png" alt="Logo">
        <div>
            <h1>Raktdaan</h1>
            <p>Sabse bada daan</p>
        </div>
    </div>

    <nav>
        <a href="index.html">Home</a>
        <a href="register.html">Donate</a>
        <a href="search.php">Find Blood</a>
        <a href="feedback.php">Ratings & Reviews</a>
    </nav>
</header>

<!-- MAIN CONTENT BLOCK -->
<div class="main-content">
    <div class="feedback-container">
        <h2>Rate Our Platform ❤️</h2>
        <?php echo $message; ?>
        
        <!-- Feedback Form -->
        <form action="feedback.php" method="POST">
            <div class="form-group">
                <label>Your Name:</label>
                <input type="text" name="name" required placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label>Email or Phone Number (Kept Hidden):</label>
                <input type="text" name="contact" required placeholder="Enter email or mobile number">
            </div>
            
            <div class="form-group">
                <label>Rating:</label>
                <select name="rating" required>
                    <option value="">-- Select Rating --</option>
                    <option value="5">⭐⭐⭐⭐⭐ (5 - Excellent)</option>
                    <option value="4">⭐⭐⭐⭐ (4 - Very Good)</option>
                    <option value="3">⭐⭐⭐ (3 - Good)</option>
                    <option value="2">⭐⭐ (2 - Fair)</option>
                    <option value="1">⭐ (1 - Poor)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Review / Comment:</label>
                <textarea name="comment" rows="4" required placeholder="Write your thoughts about our website..."></textarea>
            </div>
            
            <button type="submit" class="btn-submit">Submit Feedback</button>
        </form>

        <hr style="margin: 30px 0; border: 0; border-top: 1px solid #ddd;">

        <h3>Recent User Reviews</h3>
        
        <div class="reviews-list">
            <?php if (mysqli_num_rows($reviews_result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($reviews_result)): ?>
                    <div class="review-card">
                        <strong><?php echo htmlspecialchars($row['name']); ?></strong> 
                        <span class="stars">
                            <?php echo str_repeat("⭐", $row['rating']); ?>
                        </span>
                        <p style="margin: 5px 0; color: #444; font-size: 15px;"><?php echo nl2br(htmlspecialchars($row['comment'])); ?></p>
                        <span class="review-date">Posted on: <?php echo date('d M Y', strtotime($row['created_at'])); ?></span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; color: #777;">No reviews yet. Be the first to rate us!</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- FOOTER (SAME AS INDEX) -->
<footer>
    <p>© 2026 Raktdaan | Made with ❤️ in India</p>
</footer>

</body>
</html>