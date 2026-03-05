<!DOCTYPE html>
<html>
<head>
<title>Login Form</title>

<style>

body{
    margin:0;
    font-family: Arial, sans-serif;

    background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.form-box{
    width:350px;
    margin:120px auto;
    background: rgba(255,255,255,0.9);
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.3);
}

h2{
    text-align:center;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:10px;
    background:#3498db;
    border:none;
    color:white;
    font-size:16px;
}

</style>

</head>
<body>

<div class="form-box">

<h2>Login</h2>

<form method="GET">

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Login</button>

</form>

<?php

if(isset($_GET['email'])){

$email = $_GET['email'];
$password = $_GET['password'];

echo "<h3>Data Received</h3>";
echo "Email: ".$email."<br>";
echo "Password: ".$password;

}

?>

</div>

</body>
</html>