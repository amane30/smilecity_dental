<!DOCTYPE html>
<head>
   <title>Contact - Smile City Dental Clinic</title>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">

 <link rel ="stylesheet" type="text/css" href="css/style.css">
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
 <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,300;1,100;1,200&display=swap" rel="stylesheet">  
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

 <style>
/* WhatsApp Floating Button */
.whatsapp-float {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #25D366;
    color: white;
    font-size: 28px;
    padding: 15px;
    border-radius: 50%;
    z-index: 1000;
    text-align: center;
    box-shadow: 2px 2px 5px rgba(0,0,0,0.3);
}
.whatsapp-float:hover {
    background: #20b858;
}
 </style>

</head>

<body>

<?php include "menu.php" ?> 

<section class="my-5">
    <div class="py-5 text-center">
        <h2>Contact Us</h2>
        <p>📞 Quick Booking: Chat with us instantly on WhatsApp</p>
    </div>  

    <div class="w-50 m-auto">

        <form method="post">
            <div class="form-group"> 
                <label>Patient Name</label>
                <input type="text" name="user" class="form-control" required>
            </div>  

            <div class="form-group"> 
                <label>Email ID</label>
                <input type="email" name="email" class="form-control" required>
            </div> 

            <div class="form-group"> 
                <label>Mobile</label>
                <input type="text" name="mobile" class="form-control" required>
            </div> 

            <div class="form-group"> 
                <label>Preferred Appointment Date</label>
                <input type="date" name="date" class="form-control" required>
            </div> 

            <div class="form-group"> 
                <label>Message / Problem</label>
                <textarea class="form-control" name="comments"></textarea>
            </div> 

            <button type="submit" name="book" class="btn btn-success btn-block">
                Book via WhatsApp
            </button>    
        </form>  

    </div>             
</section>

<?php
//WhatsApp booking app
if(isset($_POST['book'])){
    $name = $_POST['user'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $date = $_POST['date'];
    $comments = $_POST['comments'];

    // ✅ NORMAL text (NO %0A here)
    $message = "Hello Smile City Dental Clinic,\n\n".
               "I want to book an appointment.\n".
               "Name: $name\n".
               "Mobile: $mobile\n".
               "Email: $email\n".
               "Date: $date\n".
               "Problem: $comments";

    // ✅ Encode properly
    $encoded_message = urlencode($message);

    $whatsapp_url = "https://wa.me/918625846760?text=$encoded_message";

    // ✅ Use redirect instead of popup (important for localhost)
    echo "<script>window.location.href='$whatsapp_url';</script>";
}
?>

<!-- ✅ Floating WhatsApp Button -->
<a href="https://wa.me/918975597636?text=Hello%20Smile%20City%20Dental%20Clinic,%20I%20want%20to%20book%20an%20appointment" 
   class="whatsapp-float" 
   target="_blank">
   <i class="fab fa-whatsapp"></i>
</a>

<footer>
    <p class="p-3 bg-dark text-white text-center">
        © 2026 Smile City Multispeciality Dental Clinic. All Rights Reserved.
    </p>
</footer>  

</body>
</html>