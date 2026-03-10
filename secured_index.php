<?php
session_start();

/* ===== Safe Output Function (Prevents XSS) ===== */
function e($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/* ===== Fake Databases ===== */
$usersFile = "users.json";
$postsFile = "posts.json";
$commentsFile = "comments.json";

/* ===== Safe JSON Loader ===== */
function loadJson($file, $defaultStructure) {
    if (!file_exists($file)) {
        file_put_contents($file, json_encode($defaultStructure, JSON_PRETTY_PRINT));
        return $defaultStructure;
    }

    $data = json_decode(file_get_contents($file), true);

    if (!$data) {
        file_put_contents($file, json_encode($defaultStructure, JSON_PRETTY_PRINT));
        return $defaultStructure;
    }

    return $data;
}

$users = loadJson($usersFile, ["users" => []]);
$posts = loadJson($postsFile, ["posts" => []]);
$comments = loadJson($commentsFile, ["comments" => []]);

/* ===== Login ===== */
if (isset($_POST["username"]) && trim($_POST["username"]) !== "") {

    $username = trim($_POST["username"]);
    $_SESSION["user"] = $username;

    if (!in_array($username, $users["users"])) {
        $users["users"][] = $username;
        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
    }

    header("Location: index.php");
    exit();
}

/* ===== Create Post ===== */
if (isset($_POST["post_title"], $_POST["post_content"]) 
    && trim($_POST["post_title"]) !== "") {

    $posts["posts"][] = [
        "user" => $_SESSION["user"] ?? "anonymous",
        "title" => $_POST["post_title"],
        "content" => $_POST["post_content"]
    ];

    file_put_contents($postsFile, json_encode($posts, JSON_PRETTY_PRINT));

    header("Location: index.php");
    exit();
}

/* ===== Add Comment ===== */
if (isset($_POST["comment"])) {
    $comments["comments"][] = [
        "user" => $_SESSION["user"] ?? "anonymous",
        "text" => $_POST["comment"]
    ];
    file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));

    header("Location: index.php");
    exit();
}

/* ===== Logout ===== */
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

$currentUser = $_SESSION["user"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>BIGZZIT</title>
<link rel="stylesheet" href="style.css">

<!-- Content Security Policy (Extra Protection) -->
<meta http-equiv="Content-Security-Policy"
      content="default-src 'self'; script-src 'self'; object-src 'none';">
</head>

<body>

<!-- ===== TOP BAR ===== -->
<div id="top-bar">
    <div id="logo">BIGZZIT</div>

    <div id="search-container">
        <input id="searchInput" placeholder="Search...">
        <button onclick="doSearch()">Search</button>
    </div>

    <div id="login-container">
        <?php if (!$currentUser): ?>
            <form method="POST">
                <input name="username" placeholder="Username">
                <button>Login</button>
            </form>
        <?php else: ?>
            Logged in as <b><?php echo e($currentUser); ?></b>
            <a href="?logout=1">Logout</a>
        <?php endif; ?>
    </div>
</div>

<!-- ===== REFLECTED MESSAGE (Now Secure) ===== -->
<?php
if (isset($_GET["message"])) {
    echo "<div class='reflected'>Message: " . e($_GET["message"]) . "</div>";
}
?>

<!-- ===== MAIN CONTENT ===== -->
<div id="content">

<!-- ===== POSTS ===== -->
<div class="box">
    <h2>Create Post</h2>
    <form method="POST">
        <input name="post_title" placeholder="Post title">
        <textarea name="post_content" placeholder="Post content"></textarea>
        <button>Create Post</button>
    </form>

    <hr>

    <?php foreach ($posts["posts"] as $p): ?>
        <div class="post">
            <h3><?php echo e($p["title"]); ?></h3>
            <p><?php echo e($p["content"]); ?></p>
            <small>posted by <b><?php echo e($p["user"]); ?></b></small>
        </div>
    <?php endforeach; ?>
</div>

<!-- ===== COMMENTS ===== -->
<div class="box">
    <h2>Comments</h2>
    <form method="POST">
        <textarea name="comment" placeholder="Write a comment"></textarea>
        <button>Comment</button>
    </form>

    <hr>

    <?php foreach ($comments["comments"] as $c): ?>
        <div class="comment">
            <b><?php echo e($c["user"]); ?>:</b> <?php echo e($c["text"]); ?>
        </div>
    <?php endforeach; ?>
</div>

</div>

<script src="script.js"></script>
</body>
</html>