<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <title>Cars for Sale</title>
</head>
<body>
    <?php include('header.php'); ?>
    <div class="row">
        <div class="page-news col-md-5">
            <h1>Buy a car now!</h1>
            <a href="chestionar.php"><p class="marcel">If you don't know what car you should get, do our quiz.</p></a>
            <form action="filter-results.php" method="GET">
                <p>
                    <label for="brand">Brand</label>
                    <p></p>
                    <input type="text" name="brand"/>
                </p>
                <br>
                <p>
                    <input type="checkbox" name="cutie[]" value="hidramata">hidramata
                    <input type="checkbox" name="cutie[]" value="manuala">manuala
                </p>
                <br>
                <p>
                    <input type="checkbox" name="tip_masina[]" value="sedan">sedan
                    <input type="checkbox" name="tip_masina[]" value="SUV">SUV
                    <input type="checkbox" name="tip_masina[]" value="break">break
                </p>
                <br>
                <p>
                    <label for="year_min">Select Min Year</label>
                    <select id="year_min" name="year_min">
                        <option value="">Select Min Year</option>
                        <?php for($i = date("Y"); $i >= 2000; $i--): ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </p>
                <p>
                    <label for="year_max">Select Max Year</label>
                    <select id="year_max" name="year_max">
                        <option value="">Select Max Year</option>
                        <?php for($i = date("Y"); $i >= 2000; $i--): ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </p>
                <button type="submit">Send</button>
            </form>
        </div>
        <div class="page-news col-md-7">
            <img style="width:700px" src="range-rover.jpeg">
        </div>
    </div>
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2>Sign in or create an account</h2>
            <button class="social-btn google">Sign in with Google</button>
            <button class="social-btn facebook">Sign in with Facebook</button>
            <button class="social-btn apple">Sign in with Apple</button>
            <hr>
            <input type="email" placeholder="Email" id="email"/>
            <input type="text" placeholder="Password" />
            <button class="email-btn">Continue</button>
            <p>By signing in or creating an account, you agree to our <a href="#">Privacy Notice</a> and <a href="#">Terms of Service</a>.</p>
            <p><a href="sign-up.html">Don't have an account?</a></p>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
