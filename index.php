<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, 
  initial-scale=1.0">
  <title>Login Form</title>
  <style>
   body {
  font-family: Arial, sans-serif;
  background-image: url('img/bg-login.jpeg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;

  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  margin: 0;
}

    .login-container {
      background-color: #bcd6e7;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgb(245, 239, 239);
      width: 400px;
      text-align: center;
    }

    .login-container h2 {
      margin-bottom: 20px;
      color: #333;
    }

    .form-group {
      margin-bottom: 15px;
      text-align: left;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      color: #5c7b9d;
    }

    .form-group input[type="text"],
    .form-group input[type="password"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #5c7b9d;
      border-radius: 4px;
      box-sizing: border-box; 

    }

    .login-button {
      width: 100%;
      padding: 10px;
      background-color: #a4c0d5;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      margin-top: 10px;
    }

    .login-button:hover {
        background-color: #5c7b9d;
    }

    .register {
        margin-top: 15px;
        font-size: 14px;
        text-align: right;
     }


    .register a {
        color: #5c7b9d;
        text-decoration: none;
    }

    .register a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
  <div class="login-container">
    <h2>PERPUSTAKAAN DIGITAL</h2>
    <form action="login.php" method="post">
   <div class="form-group">
        <label for="Username">Username</label>
        <input type="text" id="Username" name="Username"
         required>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="Password" id="passwordku" name="password"
         required>
      
         <input type="checkbox" onclick="showHide()"> Tampilkan Password
        </div>
        <button type="submit" class="login-button">Login</button>
     <script type="text/javascript">
        function showHide() {
        var inputan = document.getElementById("passwordku");
        if (inputan.type === "password") {
          inputan.type = "text";
        } else {
          inputan.type = "password";
        }
      }
    </script>
    </form>
    <div class="register">
      <a href="register.php">register</a>
    </div>
     </div>
  </body>
</html>
