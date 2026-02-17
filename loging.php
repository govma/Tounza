<?php
session_start();
if(isset($_SESSION['ok'])){
    header("Location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<style>body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:#667eea;
font-family:Arial;
}
.login-box{
background:#fff;
padding:40px;
border-radius:15px;
width:300px;
text-align:center;
}
.login-box input,button{
width:100%;
padding:12px;
margin:10px 0;
}
button{
background:#667eea;
color:#fff;
border:none;
border-radius:8px;
}
.error{color:red;}
</style>
</head>
<body>

<div class="login-box">
<h2>Login</h2>
<form method="post">
<input name="user" placeholder="Username" required>
<input type="password" name="pass" placeholder="Password" required>
<button>Login</button>
</form>

<?php
if($_POST){
if($_POST['user']=="admin" && $_POST['pass']=="1234"){
$_SESSION['ok']=true;
header("Location:index.php");
}else{
echo "<p class='error'>❌ خطأ</p>";
}}
?>
</div>

</body>
</html>
