

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <title>Cars-for-sale</title>
</head>
<body>
    <?php
        include('header.php');
    ?>
    <div class="">
        <div class="page-news">
        <h1>Buy a car now!</h1>

        <?php
            include('mysql.php');
            
            $sql = "SELECT * FROM masini WHERE cp < 100";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
            // output data of each row
            while($row = $result->fetch_assoc()) {
                echo '<div class="row">';
                echo '<div class="leftp col-md-6"><img src="' . $row["poza"] . '" style="width:400px;"></div>';
                echo '<div class="middlep col-md-6"><br>' . $row["brand"] . '<br>' . $row["year"] . '<br>' . $row["cutie"] . '<br>' . $row["tip_masina"] . '<br>' . $row["pret"] . '<br>' . $row["contact"] . '<br>cp: '.$row["cp"].'</div>';
                echo '</div><br>';            }
            }
             else {
               echo "0 results";
            }
        ?>

                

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

