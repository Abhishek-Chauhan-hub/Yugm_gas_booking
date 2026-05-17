<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Yugm Gas Booking</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <!-- Blog Content -->
    <div class="blog-content">
        <h1>Yugm Gas Blog</h1>
        <p>Explore insightful articles and tips related to gas booking, safety, and much more.</p>
        
        <div class="blog-listings">
            <h2>Recent Blog Posts</h2>

            <div class="blog-item">
                <h3>5 Tips for Safe Gas Cylinder Handling</h3>
                <p>Learn how to safely handle gas cylinders at home with our top 5 tips. Proper handling ensures safety for you and your family...</p>
                <a href="post1.php" class="read-more">Read More</a>
                <span class="blog-date">Posted on: September 28, 2024</span>
            </div>

            <div class="blog-item">
                <h3>How to Choose the Right Gas Service Provider</h3>
                <p>Choosing the right gas service provider can be a difficult decision. Here's a guide to help you select the best provider based on your needs...</p>
                <a href="post2.php" class="read-more">Read More</a>
                <span class="blog-date">Posted on: September 18, 2024</span>
            </div>

            <div class="blog-item">
                <h3>Understanding the Gas Booking Process</h3>
                <p>In this article, we break down the gas booking process, making it easier for you to manage your gas supply...</p>
                <a href="post3.php" class="read-more">Read More</a>
                <span class="blog-date">Posted on: September 5, 2024</span>
            </div>
        </div>

        <!-- Back Button -->
        <a href="index.php" class="back-button">Back to Home</a>
    </div>

</body>
</html>
<style type="text/css">
    /* Blog Page Content */
body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.blog-content {
    background-color: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
    max-width: 600px;
    width: 100%;
}

.blog-content h1 {
    color: #333;
}

.blog-content p {
    font-size: 16px;
    color: #666;
    margin: 20px 0;
}

.blog-listings {
    margin-top: 20px;
}

.blog-listings h2 {
    color: #555;
}

.blog-item {
    margin: 20px 0;
}

.blog-item h3 {
    color: #333;
}

.blog-item p {
    font-size: 14px;
    color: #666;
}

.read-more {
    color: red;
    text-decoration: none;
    font-weight: bold;
}

.read-more:hover {
    text-decoration: underline;
}

.blog-date {
    display: block;
    font-size: 12px;
    color: #999;
    margin-top: 5px;
}

/* Back Button */
.back-button {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 15px;
    background-color: red;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.back-button:hover {
    background-color: darkred;
}

</style>