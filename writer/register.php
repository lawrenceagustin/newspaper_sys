<?php require_once 'classloader.php'; ?>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style>
    body {
      font-family: "Times New Roman", serif;
      background-color: #f9f9f9;
    }
    h1, h2 {
      font-family: "Times New Roman", serif;
      letter-spacing: -0.5px;
    }
  </style>
  <title>Register</title>
</head>
<body class="min-h-screen flex items-center justify-center text-gray-900">
  <div class="w-full max-w-2xl px-4">
    <div class="bg-white border border-gray-300 shadow-sm rounded-none">
     <?php  
     if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
      if ($_SESSION['status'] == "200") {
        echo "<div class='px-6 pt-6'><div class='border border-gray-400 bg-gray-100 text-gray-800 px-3 py-2 text-sm font-medium'>" . $_SESSION['message'] . "</div></div>";
      } else {
        echo "<div class='px-6 pt-6'><div class='border border-red-400 bg-red-50 text-red-700 px-3 py-2 text-sm font-medium'>" . $_SESSION['message'] . "</div></div>"; 
      }
    }
    unset($_SESSION['message']);
    unset($_SESSION['status']);
    ?>
    <div class="px-6 pt-6 pb-4 border-b border-gray-300 text-center bg-gray-900 text-white">
      <h2 class="text-3xl font-bold leading-tight tracking-tight">📰 Register as Writer</h2>
      <p class="text-sm text-gray-300 italic mt-1">School Newspaper System</p>
    </div>

    <form action="core/handleForms.php" method="POST">
      <div class="px-6 py-6">
        <div class="mb-4">
          <label class="block font-semibold text-gray-900">Username</label>
          <input type="text" class="mt-1 w-full border border-gray-400 px-3 py-2 focus:border-black focus:ring-0" name="username" required>
        </div>
        <div class="mb-4">
          <label class="block font-semibold text-gray-900">Email</label>
          <input type="email" class="mt-1 w-full border border-gray-400 px-3 py-2 focus:border-black focus:ring-0" name="email" required>
        </div>
        <div class="mb-4">
          <label class="block font-semibold text-gray-900">Password</label>
          <input type="password" class="mt-1 w-full border border-gray-400 px-3 py-2 focus:border-black focus:ring-0" name="password" required>
        </div>
        <div class="mb-6">
          <label class="block font-semibold text-gray-900">Confirm Password</label>
          <input type="password" class="mt-1 w-full border border-gray-400 px-3 py-2 focus:border-black focus:ring-0" name="confirm_password" required>
        </div>
        		<div class="flex items-center justify-between">
			<a href="../login.php" class="px-4 py-2 border border-gray-800 text-gray-900 hover:bg-gray-900 hover:text-white transition-colors duration-200 ease-out focus:outline-none">Back to Login</a>
			<input type="submit" class="px-6 py-2 bg-black text-white font-semibold hover:bg-gray-800 transition-colors duration-200 ease-out focus:outline-none" name="insertNewUserBtn" value="Register">
		</div>
      </div>
    </form>
  </div>
</div>
</body>
</html>
