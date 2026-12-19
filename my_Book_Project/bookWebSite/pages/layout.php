<?php
session_start();
/*if(!isset($_COOKIE["user"])){
    header("location:../../loginSignup/login.php");
}*/
/*if ($_SERVER["REQUEST_METHOD"] == "GET") {
    header("Location: ../../loginSignup/login.php");
    exit();
}*/



if (!isset($_SESSION["user_id"])) {
    header("Location: ../../loginSignup/login.php");
    exit();
}

?>



<!DOCTYPE html>
<html lang="en">
<title>W3.CSS Web Page Template</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/6/w3.css">
<link rel="stylesheet" href="https://www.w3schools.com/lib/w3-theme-black.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="../jsCode/mainJQuery.js"></script>

<style>
    html,
    body,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: "Roboto", sans-serif
    }

    body {
        direction: rtl;
    }

    .w3-sidebar {
        z-index: 3;
        width: 250px;
        top: 43px;
        bottom: 0;
        height: inherit;
    }

    .content-grid {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(220px, 1fr);
        gap: 24px;
    }

    .w3-main {
        min-height: calc(100vh - 150px);
    }

    #myFooter {
        margin-right: 250px;
    }

    @media (max-width:600px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 992px) {
        #myFooter {
            margin-inline: 0 !important;
        }
    }
</style>

<body>

    <!-- Navbar -->
    <div class="w3-top">
        <nav class="w3-flex w3-theme w3-large">
            <button class="w3-button w3-hide-large w3-theme-l1" onclick="w3_open()" title="Open Menu">
                <i class="fa fa-bars"></i>
            </button>
            <a href="#" class="w3-button w3-theme-l1">Logo</a>

            <div class="w3-flex w3-hide-small">
                <a href="#" class="w3-button w3-hover-white">About</a>
                <a href="#" class="w3-button w3-hover-white">Values</a>
                <a href="#" class="w3-button w3-hover-white">News</a>
                <a href="#" class="w3-button w3-hover-white">Contact</a>
                <a href="#" class="w3-button w3-hide-medium w3-hover-white">Clients</a>
                <a href="#" class="w3-button w3-hide-medium w3-hover-white">Partners</a>
            </div>



        </nav>
    </div>

    <!-- Sidebar -->
    <nav class="w3-sidebar w3-bar-block w3-collapse w3-large w3-theme-l5 w3-animate-right" id="mySidebar">
        <h4 class="w3-bar-item"><b>جاذبه های گردشگری ایران</b></h4>
        <button onclick="w3_close()" class="w3-button w3-hide-large w3-display-topleft w3-xlarge" title="Close Menu">
            ×
        </button>



        <button class="w3-bar-item w3-button w3-hover-black" onclick="changePage('p1.html')">غار نمکدان قشم</button>
        <button class="w3-bar-item w3-button w3-hover-black" onclick="changePage('p2.html')">دخمه های زرتشتیان</button>
        <button class="w3-bar-item w3-button w3-hover-black" onclick="changePage('p3.html')">روستای کندوان</button>
        <button class="w3-bar-item w3-button w3-hover-black" onclick="changePage('p4.html')">دشت لوت</button>

    </nav>

    <!-- Overlay -->
    <div class="w3-overlay w3-hide-large" onclick="w3_close()" style="cursor:pointer" title="Close side menu"
        id="myOverlay"></div>

    <!-- Main Content -->
    <main id="mainContent" class="w3-main" style="margin-right:250px">


    </main>
    <!-- Footer -->
    <footer id="myFooter">

        <div class="w3-container w3-theme-l2 w3-padding-32">
            <h4>Footer</h4>
        </div>

        <div class="w3-container w3-theme-l1">
            <p>Powered by
                <a href="https://www.w3schools.com/w3css/default.asp" target="_blank">w3.css</a>
            </p>
        </div>

    </footer>
    <script>

        function changePage(page) {

            $(document).ready(function () {
                $("#mainContent").load(page);
            })
        }

        const sidebar = document.getElementById("mySidebar");
        const overlay = document.getElementById("myOverlay");

        function w3_open() {
            sidebar.style.display = "block";
            overlay.style.display = "block";
        }

        function w3_close() {
            sidebar.style.display = "none";
            overlay.style.display = "none";
        }
    </script>

</body>

</html>