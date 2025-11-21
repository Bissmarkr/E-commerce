<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    //connect to mysql database
    $conn = new mysqli("localhost", "root", "", "camerarent");
    //check connection
    if($conn->connect_error){
        die("Connection failed: " . $conn->connect_error);
    }

     //Collect from dat directly
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $gender =$_POST['gender'];
    $nic = $_POST['nic'];
    $city = $POST['city'];
    $distric = $POST['distric'];
    $address = $_POST['address'];
    $telephone = $_POST['phone_no'];
    $password = $_POST['password'];
    $confrom_password = $_POST['confrom_password'];
    

   //check if emailalready exists
    $check_email = "SELECT * FROM customers WHERE email='$email'";
    $result = $conn->query($check_email);

    if($result->num_rows > 0) {
        echo "Email is already registered.";
        exit();
    }
    //hash password

    //insert data
    $insert_query = "INSERT INTO customers (full_name, email, gender, nic, city, distric, address, phone_no, password)
    values('$full_name','$email','$gender','$nic','$city','$distric','$address','$telephone','$hashed_password')";

    if($conn->query($insert_query) === TRUE){
        echo "Registration successful! You can now <a href='login.html'>login</a>.";
    }
    else{
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>