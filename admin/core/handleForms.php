<?php  
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
	$username = htmlspecialchars(trim($_POST['username']));
	$email = htmlspecialchars(trim($_POST['email']));
	$password = trim($_POST['password']);
	$confirm_password = trim($_POST['confirm_password']);

	if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {

		if ($password == $confirm_password) {

			if (!$userObj->usernameExists($username)) {

				if ($userObj->registerUser($username, $email, $password)) {
					header("Location: ../../login.php");
				}

				else {
					$_SESSION['message'] = "An error occured with the query!";
					$_SESSION['status'] = '400';
					header("Location: ../register.php");
				}
			}

			else {
				$_SESSION['message'] = $username . " as username is already taken";
				$_SESSION['status'] = '400';
				header("Location: ../register.php");
			}
		}
		else {
			$_SESSION['message'] = "Please make sure both passwords are equal";
			$_SESSION['status'] = '400';
			header("Location: ../register.php");
		}
	}
	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../register.php");
	}
}

if (isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email']);
	$password = trim($_POST['password']);

	if (!empty($email) && !empty($password)) {

		if ($userObj->loginUser($email, $password)) {
			header("Location: ../index.php");
		}
		else {
			$_SESSION['message'] = "Username/password invalid";
			$_SESSION['status'] = "400";
			header("Location: ../../login.php");
		}
	}

	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../../login.php");
	}

}

if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	header("Location: ../index.php");
}

if (isset($_POST['insertAdminArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$author_id = $_SESSION['user_id'];

	$image_path = null;
	if (!empty($_FILES['article_image']['name'])) { 
			$targetDir = __DIR__ . "/../uploads/articles/";
			if (!file_exists($targetDir)) {
					mkdir($targetDir, 0777, true);
			}

			$fileName = time() . "_" . basename($_FILES['article_image']['name']);
			$targetFile = $targetDir . $fileName;

			if (move_uploaded_file($_FILES['article_image']['tmp_name'], $targetFile)) {
					$image_path = "uploads/articles/" . $fileName;
			}
	}

	if ($articleObj->createArticle($title, $description, $author_id, $image_path)) {
			header("Location: ../articles_submitted.php");
			exit;
	}
}

if (isset($_POST['editArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$article_id = $_POST['article_id'];
	if ($articleObj->updateArticle($article_id, $title, $description)) {
		header("Location: ../articles_submitted.php");
	}
}

if (isset($_POST['adminDeleteArticleBtn'])) {
	$article_id = intval($_POST['article_id']);
	$article = $articleObj->getArticles($article_id);
	if (!$article) {
			echo "not_found";
			exit();
	}

	$author_id = $article['author_id'];
	$title = $article['title'];
	$deleted = $articleObj->deleteArticle($article_id);
	if (!$deleted) {
			echo "error_delete";
			exit();
	}

	$msg = "Your article '{$title}' has been deleted by an admin.";
	try {
			$notificationObj->addNotification($author_id, $msg);
	} catch (Throwable $e) {

	}

	echo "success";
	exit();
}

if (isset($_POST['updateArticleVisibility'])) {
	$article_id = $_POST['article_id'];
	$status = $_POST['status'];
	echo $articleObj->updateArticleVisibility($article_id,$status);
}

if (isset($_POST['deleteNotificationBtn'])) {
	$notif_id = intval($_POST['notification_id']);
	$user_id = $_SESSION['user_id'];

	if ($notificationObj->deleteNotification($notif_id, $user_id)) {
			echo "success";
	} else {
			echo "error";
	}
	exit();
}

if (isset($_POST['addCategoryBtn'])) {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $articleObj->createCategory($name);
    }
    header("Location: ../categories.php?success=1");
    exit;
}

if (isset($_POST['editCategoryBtn'])) {
    $id = intval($_POST['category_id']);
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $articleObj->updateCategory($id, $name);
    }
    header("Location: ../categories.php?updated=1");
    exit;
}

if (isset($_POST['deleteCategoryBtn'])) {
    $id = intval($_POST['category_id']);
    $articleObj->deleteCategory($id);
    header("Location: ../categories.php?deleted=1");
    exit;
}


