<?php
require_once __DIR__ . '/writer/classes/Database.php';
require_once __DIR__ . '/writer/classes/User.php';

$user = new User();
$user->startSession();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email'] ?? '');
	$password = trim($_POST['password'] ?? '');

	if (!empty($email) && !empty($password)) {
		if ($user->loginUser($email, $password)) {
			$isAdmin = !empty($_SESSION['is_admin']);
			header('Location: ' . ($isAdmin ? 'admin/index.php' : 'writer/index.php'));
			exit();
		} else {
			$_SESSION['message'] = 'Username/password invalid';
			$_SESSION['status'] = '400';
		}
	} else {
		$_SESSION['message'] = 'Please make sure there are no empty input fields';
		$_SESSION['status'] = '400';
	}
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
      body { font-family: "Times New Roman", serif; background-color: #f9f9f9; }
      h1, h2 { font-family: "Times New Roman", serif; letter-spacing: -0.5px; }
    </style>
    <title>Login | School Newspaper System</title>
  </head>
  <body class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md px-6">
      <div class="bg-white border border-gray-300 shadow-sm rounded-none">
        <div class="px-6 py-6 border-b border-gray-300 text-center">
          <h1 class="text-3xl font-bold text-gray-900 tracking-tight leading-tight">School Newspaper System</h1>
        </div>

        <form action="" method="POST">
          <div class="px-6 py-6">
            <?php  
            if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
            	if ($_SESSION['status'] == "200") {
            		echo "<div class='mb-4 border border-gray-400 bg-gray-100 text-gray-800 px-3 py-2 text-sm'>" . $_SESSION['message'] . "</div>";
            	} else {
            		echo "<div class='mb-4 border border-red-400 bg-red-50 text-red-700 px-3 py-2 text-sm'>" . $_SESSION['message'] . "</div>"; 
            	}
            }
            unset($_SESSION['message']);
            unset($_SESSION['status']);
            ?>

            <div class="mb-4">
              <label class="block font-semibold text-gray-900">Email</label>
              <input type="email" name="email" required class="mt-1 w-full border border-gray-400 px-3 py-2 focus:border-black focus:ring-0">
            </div>
            <div class="mb-6">
              <label class="block font-semibold text-gray-900">Password</label>
              <input type="password" name="password" required class="mt-1 w-full border border-gray-400 px-3 py-2 focus:border-black focus:ring-0">
            </div>

            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-700 space-x-3">
                <a href="admin/register.php" class="underline hover:text-black">Register as Admin</a>
                <span class="text-gray-400">|</span>
                <a href="writer/register.php" class="underline hover:text-black">Register as Writer</a>
              </div>
              <input type="submit" value="Login" name="loginUserBtn" class="px-6 py-2 bg-black text-white font-semibold hover:bg-gray-800 focus:outline-none">
            </div>
          </div>
        </form>
      </div>
    </div>
  </body>
</html> 