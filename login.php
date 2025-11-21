<?php 
//start session
session_start();

//check if form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    //get form data
    $username = $_POST['username'];
    $password = $_POST['password'];

    //create connection
    $conn = new mysql("localhost","root","","test")

    //check connection
    if($conn->connect_error){
        die("connection failed:  " . $conn->connect_error);
    }

    //prevant sql injection
    $username = $conn->real_escape_string($username);
    $password = $conn->real_escape_string($password);

    //Quary the database
    $sql = "SELECT*FROM students WHERE email = '$username' AND password = '$password";
    $result = $conn->quary($sql);

    if($result->num_rows == 1 ){
        //login success
        $_SESSION['username'] = $username;
        echo"Login successful.Welcome, ";
        //
    }
    else{
        //login failed
        echo "Invalid username or password.";
    }

    $conn->close();

}
?>