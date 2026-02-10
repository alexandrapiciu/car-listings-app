

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <title>Sell-your-car</title>
</head>
<body>
    <div class="top">
        <div class="container">
            <div class="row">
                 <div class="col-md-2">
                        <img id="car_logo" src="car_logo1.jpeg" class="logo" alt="">
                        <a id="name_logo" href="home.html">sCARs</a>
                      <div class="clear"></div>
                  </div>
                <div class="col-md-8">
                    <ul class="navigation">
                        <li><a href="cars-for-sale.php">Cars for sale</a></li>
                        <li><a href="cars-for-beginners.php">Cars for beginners</a></li>
                        <li><a href="sell-your-car.php">Sell your car</a></li>
                        <li><a href="News-and-videos.html">News and videos</a></li>
    
                    </ul>
    
                </div>
                <div class="col-md-2">
                    <ul class="social">
                        <li><img id="profile_pic" src="profile.jpeg"></li>
                        <li><button id="signInBtn" class="sign-in-btn">Sign in</button></li>
                        <li><button id="logoutBtn" class="logout-btn" style="display:none;">Log out</button></li>

                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="page-news">
       <h1>Sell your car</h1>
       <img src="range-rover.jpeg">
            <form action="added.php" method="POST">
                <p>
                    <label for="poza">Photo</label>
                    <p></p>
                    <input type="text" name="poza"/>
                </p>
                <p>
                    <label for="brand">Brand</label>
                    <p></p>
                    <input type="text" name="brand"/>
                </p>
                <br>
                <p>
                    <select id="cutie" name="cutie">
                        <option value="">Select transmission</option>
                        <option value="hidramata">hidramata</option>
                        <option value="manuala">manuala</option>
                    </select>
                </p>
                <br>
                <p>
                    <select id="tip_masina" name="tip_masina">
                        <option value="">Select car type</option>
                        <option value="sedan">sedan</option>
                        <option value="SUV">SUV</option>
                        <option value="break">break</option>

                    </select>
                   
                </p>
                <br>
                <p>
                   
                        <label for="year">Select Year</label>
                        <select id="year" name="year">
                            <option value="">Select Year</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                            <option value="2021">2021</option>
                            <option value="2020">2020</option>
                            <option value="2019">2019</option>
                            <option value="2018">2018</option>
                            <option value="2017">2017</option>
                            <option value="2016">2016</option>
                            <option value="2015">2015</option>
                            <option value="2014">2014</option>
                            <option value="2013">2013</option>
                            <option value="2012">2012</option>
                            <option value="2011">2011</option>
                            <option value="2010">2010</option>
                            <option value="2009">2009</option>
                            <option value="2008">2008</option>
                            <option value="2007">2007</option>
                            <option value="2006">2006</option>
                            <option value="2005">2005</option>
                            <option value="2004">2004</option>
                            <option value="2003">2003</option>
                            <option value="2002">2002</option>

                        </select>
                        <br>
                        <p></p>
                        <p>
                            <label for="contact">Contact</label>
                            <p></p>
                            <input type="number" name="contact"/>
                        </p>
                        <br>
                        <p>
                            <label for="price">Price</label>
                            <p></p>
                            <input type="number" name="pret"/>
                        </p>
                        <br>
                        <button type="submit">Send</button>
                    
                </p>
                
            </form>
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
    </div>

    <script src="script.js"></script>
</body>
</html>

