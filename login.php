<html>
<head>
<title>Login</title>
<style>
body{background:lavender;font-family:Arial}
.box{width:400px;margin:50px auto;background:white;padding:20px;border-radius:10px}
h2{text-align:center;color:plum}
input{width:100%;padding:10px;margin:10px 0}
input[type=submit]{background:violet;color:white;border:none}
</style>
</head>
<body>
<div class="box">
<h2>Participant Login</h2>
<form action="register.php" method="post">
<label>Email</label>
<input type="email" name="email" required>
<label>Password</label>
<input type="password" name="password" required>
<input type="submit" value="Login">
</form>
</div>
</body>
</html>