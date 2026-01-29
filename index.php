<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- ini Judul -->
    <title>Mabim Fasilkom 2026</title>
    <link rel="icon" href="assets/image/Logo vscode.png" />
    <!-- css internal -->
<!--<style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #850e35, #f19fb9);
            display: flex;
            align-items: center;
            justify-content: center;
        }
/*cotent*/
        .login-class {
            background: #ffffff;
            padding: 30px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0.15);
        }
        .judul-login {
            color: rgb(190, 14, 177);
            text-align: center;
            {
            font-size: 14;
        }
    </style> -->
    <!-- css eksternal -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- <h1>hello world</h1>
    <h2></h2>  -->
    <div class="login-class">
        <h2 class="judul-login" style="color: black">LOGIN</h2>
        <form action="login.php" method="post" onsubmit="return validasi();">
            <label for="">USERNAME</label>
            <input type="text" name="username" id="username" />
            <label for="">PASSWORD</label>
            <input type="password" name="password" id="password" />
            <div class="error" id="errorMsg"></div>
            <input type="submit" value="LOGIN" class="login-button" />
        </form>
    </div>
    <script src="assets/js/script.js">
    </script>
</body>
</html>
<?php
?>