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
    <div class="added">

        <?php
            $servername = "localhost";  // Ensure this matches your actual server settings
            $username = "root";
            $password = "";
            $dbname = "diana";
            
            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);
            
            // Check connection
            if ($conn->connect_error) {
              die("Connection failed: " . $conn->connect_error);
            }

            
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $brand = $_POST['brand'];
                $year = $_POST['year'];
                $cutie = $_POST['cutie'];
                $tip_masina = $_POST['tip_masina'];
                $poza = $_POST['poza'];
                $pret = $_POST['pret'];
                $contact = $_POST['contact'];

                

                $stmt = $conn->prepare("INSERT INTO masini (brand, year, cutie, tip_masina, poza, pret, contact) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssss", $brand, $year, $cutie, $tip_masina, $poza, $pret, $contact);

                if ($stmt->execute()) {
                    echo "<h2>Successfully added.</h2>";
                } else {
                    echo "Error: " . $stmt->error;
                }

                $stmt->close();
            } else {
                echo "Invalid request method.";
            }

            $conn->close();
        ?>


           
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

