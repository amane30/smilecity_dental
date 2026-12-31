<?php
        
   $con =mysqli_connect("localhost","root");
   
   if($con)
   {   
     echo "Connected successfully to the database";  
   }
   else
    {
      echo"error in databases connection"; 
    }
   
    mysqli_select_db($con, "den_clinic");
    
    $user =$_POST['user'];
    $email=$_POST['email'];
    $mobile= $_POST['mobile'];
    $comments=$_POST['comments'];
    
    $query= "insert into userinfodata (user , email, mobile, comment) values ('$user','$email','$mobile','$comments')";
    
    mysqli_query($con,$query); 
     
    header("location:contact.php");
?>