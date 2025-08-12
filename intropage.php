<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Al-Abdullatif Industrial Investment Co.</title>
    <link rel="stylesheet" href="hpcss.css">
    <style>
        /* Slideshow Styling */
        .slideshow-container {
            max-width: 100%;
            position: relative;
            margin: auto;
        }

        .mySlides {
            display: none;
            width: 100%;
        }

        .slideshow-container img {
            width: 100%;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <span>AL-ABDULLATIF INDUSTRIAL INVESTMENT CO.</span>
        <div>
            <a href="homepage.php">Home</a>
            <a href="homepage.php#boxes">Manage Item</a>
            <a href="homepage.php#boxes">Stock Status</a>
            <a href="homepage.php#stock-status-card2">Report Analysis</a>
            <a href="login.php" target="_blank">Log Out</a>
        </div>
    </div>
    <!-- Main Content -->
    <div class="content">
        <!-- Slideshow -->
        <div class="slideshow-container">
            <!-- Slide 1 -->
            <div class="mySlides fade">
                <img src="images/compnybuild.jpg" alt="Al-Abdullatif Company Building">
            </div>
            <!-- Slide 2 -->
            <div class="mySlides fade">
                <img src="images/home.png" alt="Al-Abdullatif Home Image">
            </div>
        </div>

        <h1>WELCOME TO AIIC</h1>
        <div class="description">
            The "Al Abdullatif" tradition started in 1958 with founder Sheikh Omer Suleiman 
            Saleh Al Abdullatif, who recognized the business potential in trading of furniture & 
            furnishing artistry, which got converted into full-fledged manufacturing in 1980. 
            After making modest progress in the field, he moved into carpet manufacturing business 
            in establishing the "Saudi Carpet Factory" in the year 1981 at the 2nd New Industrial City, 
            Riyadh, producing Tufted & Woven Carpets. With his next generation joining hands, the family introduced modern techniques and 
            creative approaches to carpet manufacturing. The group started to expand vertically backward into Spinning, BCF Yarns, 
            Master Batches, Paper Tubes, Backing & Non-wovens to ensure cost & quality. Over the years, the company evolved itself as 
            a diversified manufacturer of world-class Carpets, Rugs & Non-Wovens selling directly to manufacturers, exporters, importers, retailers.
            The Al Abdullatif family played a very significant role in creating downstream business in 
            the petrochemical sector in the Kingdom. The promoters also have stakes in Furniture, 
            Home interiors, Cement, Real Estate, Ceramics & Power cables businesses.
        </div>
    </div>
    <script>
        // JavaScript for the Slideshow with only 2 images
        let slideIndex = 0;
        showSlides();

        function showSlides() {
            let slides = document.getElementsByClassName("mySlides");
            // Hide all slides
            for (let i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";  
            }
            // Move to the next slide
            slideIndex++;
            if (slideIndex > slides.length) { slideIndex = 1 }  // Reset after last slide
            slides[slideIndex-1].style.display = "block";  // Show the current slide

            // Change slide every 3 seconds
            setTimeout(showSlides, 3000); 
        }
    </script>
</body>
</html>
