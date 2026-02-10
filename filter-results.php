<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <title>Filtered Car Results</title>
</head>
<body>
    <?php include('header.php'); ?>
    <div class="page-news">
        <h1>Filtered Car Results</h1>
        <div class="content col-md-12">
            <?php
                include('mysql.php');
                $incepator = null;
                if(isset($_GET['incepator']))
                    $incepator = $_GET['incepator'];

                $brand = $_GET['brand'] ?? '';
                $cutie = $_GET['cutie'] ?? [];
                $tip_masina = $_GET['tip_masina'] ?? [];
                $year_min = $_GET['year_min'] ?? '';
                $year_max = $_GET['year_max'] ?? '';

                $conditions = [];
                $params = [];
                $param_types = '';

                if ($brand) {
                    $conditions[] = "brand LIKE ?";
                    $params[] = '%' . $brand . '%';
                    $param_types .= 's';
                }

                if(isset($_GET['city']) && $_GET['city']) $tip_masina[] = "break";
                if(isset($_GET['family']) && $_GET['family']) $tip_masina[] = "sedan";
                if(isset($_GET['offroad']) && $_GET['offroad']) $tip_masina[] = "SUV";

                if (!empty($cutie)) {
                    $placeholders = implode(',', array_fill(0, count($cutie), '?'));
                    $conditions[] = "cutie IN ($placeholders)";
                    foreach ($cutie as $c) {
                        $params[] = $c;
                        $param_types .= 's';
                    }
                }

                if (!empty($tip_masina)) {
                    $placeholders = implode(',', array_fill(0, count($tip_masina), '?'));
                    $conditions[] = "tip_masina IN ($placeholders)";
                    foreach ($tip_masina as $tm) {
                        $params[] = $tm;
                        $param_types .= 's';
                    }
                }

                if ($year_min) {
                    $conditions[] = "year >= ?";
                    $params[] = $year_min;
                    $param_types .= 'i';
                }

                if ($year_max) {
                    $conditions[] = "year <= ?";
                    $params[] = $year_max;
                    $param_types .= 'i';
                }

                if ($incepator) {
                    $conditions[] = "cp <= ?";
                    $params[] = 100;
                    $param_types .= 'i';
                }

                $sql = "SELECT * FROM masini";
                if ($conditions) {
                    $sql .= " WHERE " . implode(' AND ', $conditions);
                }

                $stmt = $conn->prepare($sql);
                if ($param_types) {
                    $stmt->bind_param($param_types, ...$params);
                }
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="row">';
                        echo '<div class="leftp col-md-6"><img src="' . $row["poza"] . '" style="width:400px;"></div>';
                        echo '<div class="middlep col-md-6"><br>' . $row["brand"] . '<br>' . $row["year"] . '<br>' . $row["cutie"] . '<br>' . $row["tip_masina"] . '<br>' . $row["pret"] . '<br>' . $row["contact"] .  '<br>' . $row["cp"] .'</div>';
                        echo '</div><br>';
                    }
                } else {
                    echo "0 results";
                }

                $stmt->close();
                $conn->close();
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
