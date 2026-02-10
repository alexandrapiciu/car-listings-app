<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <title>News-and-videos</title>
</head>
<body>
    <?php
        include('header.php');

    ?>

    <div class="page-news">
    <form action="filter-results.php">
                
                <p>
                    <h3>Do you want your car specificaly for the city?</h3>
                   <input type="radio" name="city" value="1">yes</input>
                   <input type="radio" name="city" value="0">no</input>
                </p>
                <br>
                <p>
                    <h3>Do you want your car specificaly for offroad?</h3>
                   <input type="radio" name="offroad" value="1">yes</input>
                   <input type="radio" name="offroad" value="0">no</input>
                </p>
                <br>

                <p>
                    <h3>Would you use you car for family trips?</h3>
                   <input type="radio" name="family" value="1">yes</input>
                   <input type="radio" name="family" value="0">no</input>
                </p>
                <br>
                <p>
                    <h3>Is this your first car?</h3>
                   <input type="radio" name="incepator" value="1">yes</input>
                   <input type="radio" name="incepator" value="0">no</input>
                </p>
                
                <br>
                
                <button type="submit">Send</button>
                
            </form>
    </div>  
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2>Sign in or create an account</h2>
            <button class="social-btn google">Sign in with Google</button>
            <button class="social-btn facebook">Sign in with Facebook</button>
            <button class="social-btn apple">Sign in with Apple</button>
            <hr>
            <input type="email" placeholder="Email" />
            <button class="email-btn">Continue</button>
            <p>By signing in or creating an account, you agree to our <a href="#">Privacy Notice</a> and <a href="#">Terms of Service</a>.</p>
            <p><a href="sign-up.html">Don't have an account?</a></p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>

