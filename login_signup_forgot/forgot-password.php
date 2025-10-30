<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
  margin: 0;
  padding: 0;
  font-family: 'Helvetica Neue', sans-serif;
  background-color: #f5f5f5;
}

.container {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.form {
  background-color: #fff;
  padding: 40px;
  border-radius: 4px;
  box-shadow: 0 0 10px rgba(0,0,0,0.3);
  text-align: center;
  animation: fade-in 1s;
}

h2 {
  margin-top: 0;
}

.input-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 20px;
}

label {
  margin-bottom: 5px;
  font-weight: bold;
}

input {
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 16px;
}

.submit-button {
  display: block;
  margin: 0 auto;
  padding: 10px 20px;
  background-color: #009688;
  color: #fff;
  border: none;
  border-radius: 4px;
  font-size: 16px;
  cursor: pointer;
  transition: background-color 0.3s ease-in-out;
}

.submit-button:hover {
  background-color: #00796B;
}

@keyframes fade-in {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}

    </style>
</head>
<body>
    <body>
        <div class="container">
          <form class="form">
            <h2>Forgot Your Password?</h2>
            <p>Please enter your email address to reset your password.</p>
            <div class="input-group">
              <label for="email">email:</label>
              <input type="email" id="email" name="email" required>
            </div>
            <button class="submit-button" type="submit">Reset Password</button>
          </form>
        </div>
</body>
</html>