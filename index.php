<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Smile City Dental Multispeciality Clinic</title>
    <meta name="description" content="Smile City Multispeciality Dental Clinic. Your smile, our passion. Explore quality dental care and services.">
    <meta name="robots" content="index, follow">
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="bootstrap.min.css"> -->
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,300;1,100;1,200&display=swap" rel="stylesheet">
	<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">-->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
	
</head>

<body>

<?php include "menu.php"; ?>

<!-- Carousel -->
<div id="demo" class="carousel slide" data-ride="carousel">
    
    <!-- Indicators -->
    <ul class="carousel-indicators">
        <li data-target="#demo" data-slide-to="0" class="active"></li>
        <li data-target="#demo" data-slide-to="1"></li>
        <li data-target="#demo" data-slide-to="2"></li>
        <li data-target="#demo" data-slide-to="3"></li>
    </ul>

    <!-- Slides -->
    <div class="carousel-inner">
        
        <div class="carousel-item active">
            <img src="images/dc3.jpg" alt="Dental clinic slide 1" class="d-block w-100">
            <div class="carousel-caption">
                <h3>Smile City</h3>
                <p>Your smile, our passion</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="images/sc2.jpg" alt="Dental clinic slide 2" class="d-block w-100">
            <div class="carousel-caption">
                <h3>Smile City</h3>
                <p>Your healthy teeth are the secret to your beautiful smile</p>
            </div>
        </div> 

        <div class="carousel-item">
            <img src="images/dc1.jpeg" alt="Dental clinic slide 3" class="d-block w-100">
            <div class="carousel-caption">
                <h3>Smile City</h3>
                <p>Make your smile your signature accessory</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="images/dc6.png" alt="Dental clinic slide 4" class="d-block w-100">
            <div class="carousel-caption">
                <h3>Smile City</h3>
                <p>Your smile is priceless</p>
            </div>
        </div>

    </div>

    <!-- Controls -->
    <a class="carousel-control-prev" href="#demo" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </a>
    <a class="carousel-control-next" href="#demo" data-slide="next">
        <span class="carousel-control-next-icon"></span>
    </a>
</div>

<!-- Content Section -->
<!--<div class="content-index">
    <section class="creative-sec">
        <div class="container">
            <div class="text-center">
                <h1 class="light">Welcome to Smile City, Kolhapur</h1>
                <p class="lead">
                    The clinic which provides the finest dental services. 
                    Our aim is to deliver world-class care and bring smiles back to our patients' faces.
                </p>
            </div>
        </div>
        <hr>
    </section>
</div>-->

<!-- Footer -->
<footer>
    <p class="p-3 bg-dark text-white text-center">
        © 2026 Smile City Multispeciality Dental Clinic. All Rights Reserved.
		<i class="fab fa-facebook"><a href="https://www.facebook.com" target="_blank" class="text-white me-3"></i></a>
    </p>
	<!-- Social Media Icons -->
        <!--<div class="mt-2">
            <a href="https://www.facebook.com/yourpage" target="_blank" class="text-white me-3">
                <i class="fab fa-facebook fa-lg"></i>
            </a>
        </div>-->
		
<div class="map-container" style="width:100%; height:300px;">
 <!--<div class="map-container">-->
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3821.634878302954!2d74.23833217526207!3d16.69514482237777!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc10015f0ecb5f3%3A0x5e5827c232bbc263!2sSmile%20City%20multispeciality%20Dental%20Clinic%20and%20Implant%20Centre!5e0!3m2!1sen!2sin!4v1774077004630!5m2!1sen!2sin"
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen 
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>	

<!-- AI Chatbot-->
<div id="chatbox" style="position:fixed; display:none; bottom:20px; right:20px; width:200px; background:#fff; border:1px solid #ccc; border-radius:10px;">
    <div style="background:#007bff; color:#fff; padding:10px; border-radius:10px 10px 0 0;">
        Dental Assistant
	<span onclick="minimizeChat()" style="cursor:pointer; margin-right:10px;">➖</span>
    <span onclick="closeChat()" style="cursor:pointer;">✖</span>	
    </div>

    <div id="messages" style="height:100px; overflow-y:auto; padding:10px;"></div>

    <input type="text" id="userInput" placeholder="Ask something..." style="width:70%;">
    <button onclick="sendMessage()">Send</button>
</div>

<script>
function sendMessage() {
    let input = document.getElementById("userInput").value;

    fetch("chatbot.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ message: input })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("messages").innerHTML += "<p><b>You:</b> " + input + "</p>";
        document.getElementById("messages").innerHTML += "<p><b>Bot:</b> " + data.reply + "</p>";
    });

    document.getElementById("userInput").value = "";
}
</script>

<!-- code for minimize and close -->
<script>
function minimizeChat() {
    let body = document.getElementById("chat-body");
    body.style.display = "none";
}

function closeChat() {
    document.getElementById("chatbot").style.display = "none";
}
</script>


			 
</footer>

<!-- Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

</body>
</html>