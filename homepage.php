<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Al-Abdullatif Industrial Investment Co.</title>
    <link rel="stylesheet" href="hpcss.css">
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <span>AL-ABDULLATIF INDUSTRIAL INVESTMENT CO.</span>
        <div>
            <a href="homepage.php">Home</a>
            <a href="homepage.php#boxes">Manage Item</a>
            <a href="stockstatus.php">Stock Status</a>
            <a href="reportanalysis.php">Report Analysis</a>
            <a href="login.php">Log Out</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <img src="Images/compnybuild.jpg" alt="Al-Abdullatif Building">
        <h1>WELCOME TO AIIC</h1>
        <div class="description">
            The “Al Abdullatif” Tradition Started In 1958 With Founder Sheikh Omer Suleiman Saleh Al Abdullatif, Who Recognized The Business Potential In Trading Of Furniture & Furnishing Artistry Which Got Converted Into Full Fledged Manufacturing In 1980.
        </div>
        <a href="intropage.php" class="see-more-btn">See More</a>
    </div>

    <div class = "boxes" id="boxes">
        <h1>Manage Item</h1>
        <div class="container">
            <div class="box">
                <h2>Add / Edit Item</h2>
                <p>Add an item to inventory / Edit details of existing item(s) in inventory.</p>
                <a href="additem.php" class="btn">Add / Edit Item</a>
            </div>
            <div class="box">
                <h2>Issue Item</h2>
                <p>Issue an item from inventory</p>
                <a href="issueitem.php" class="btn">Issue Item</a>
            </div>
            <div class="box">
                <h2>Stock Status</h2>
                <p>Search for an item by P.O#, Item Code and Part to quickly locate it in the inventory.</p>
                <a href="stockstatus.php" class="btn">Show Stock Status</a>
            </div>
            <div class="box">
                <h2>Return Item</h2>
                <p>Return an item(s) from inventory</p>
                <a href="returnitem.php" class="btn">Return Item </a>
            </div>
        </div>
    </div>
    <br>
    <br>
    <h1>Report Analysis</h1>
    <br>
    <div class="stock-status-card" id="stock-status-card2">
        <img src="Images/reportana.png" alt="reportanalysis">
        <div class="stock-status-content">
            <p>Easily monitor inventory metrics and generate customized reports for effective inventory management.</p>
           <a href="reportanalysis.php">Show Report Analysis</a>
        </div>
    </div>
    <br><br>
    <footer>
        <div class="footer-section">
            <h3>Quick Links</h3>
            <ul>
               <li><a href="additem.php">Add/Edit Item</a></li> 
               <li><a href="issueitem.php">Issue Item</a></li> 
               <li><a href="returnitem.php">Return Item</a></li> 
               <li><a href="stockstatus.php">Stock Status</a></li> 
               <li><a href="reportanalysis.php">Report Analysis</a></li> 
               <li><a href="login.html">Log Out</a></li> 
            </ul>
        </div>
        <div class="footer-section">
            <h3>Social Media</h3>
            <ul>
                <li><a href="https://www.facebook.com/AIICSCF/">Facebook</a></li>
                <li><a href="https://x.com/contactaiic">Twitter</a></li>
                <li><a href="https://www.youtube.com/@alabdullatifcarpets1281">Youtube</a></li>
                <li><a href="https://www.linkedin.com/company/aiic/posts/?feedView=all">LinkedIn</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>Address</h3>
            <p class="footer-address">PO Box 859, 2nd Industrial City New Al Kharj 
                Road Riyadh – 11421 Kingdom of Saudi Arabia</p>
            <h3>Phone Number</h3>
            <p class="footer-phoneno">966-11-265 8888/0808/2200/3537</p>
            <h3>Fax Number</h3>
            <p class="footer-faxno">966-11-265 9999</p>
        </div>
    </footer>
</body>
</html>
