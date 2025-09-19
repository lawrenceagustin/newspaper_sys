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

if (isset($_POST['insertWriterArticleBtn'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $author_id = $_SESSION['user_id'];
    $category_id = $_POST['category_id'] ?? null; // 👈 added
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

    if ($articleObj->createArticle($title, $description, $author_id, $image_path, $category_id)) { // 👈 pass category_id
        header("Location: ../articles_submitted.php");
        exit;
    }
}

if (isset($_POST['editArticleBtn'])) {
    $article_id  = $_POST['article_id'];
    $title       = $_POST['title'];
    $description = $_POST['description'];
    $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;

    $imagePath = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir  = "../uploads/";
        $imagePath  = $targetDir . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    }

    $articleObj->updateArticle($article_id, $title, $description, $category_id, $imagePath);
    header("Location: ../articles_submitted.php");
    exit;
}


if (isset($_POST['deleteArticleBtn'])) {
    $article_id = $_POST['article_id'];
    echo $articleObj->deleteArticle($article_id);
    exit;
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

if (isset($_POST['requestEditBtn'])) {
	$article_id = intval($_POST['article_id']);
	$requester_id = $_SESSION['user_id'];
	$request_id = $articleObj->requestEditAccess($article_id, $requester_id);

	if ($request_id) {
			echo "success";
	} else {
			echo "error";
	}
	exit();
}

if (isset($_POST['respond_edit_request'])) {
	$request_id = intval($_POST['request_id']);
	$response   = $_POST['response'];
	$author_id  = $_SESSION['user_id'];

	
	if ($articleObj->respondToEditRequest($request_id, $author_id, $response)) {
			$notificationObj->deleteNotificationByRequest($request_id, $author_id);
			echo "success";
	} else {
			echo "error";
	}
	exit();
}




