<?php
session_start();
// Only existing admins can grant admin privileges.
if (($_SESSION['p_type'] ?? '') !== 'a') {
    header('Location: profile.php');
    exit;
}
include("src/initialization.php");

$token = csrf_token();
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!csrf_valid($_POST['csrf'] ?? '')) {
        $message = 'Invalid request token.';
    } else {
        $target_user = trim($_POST['username'] ?? '');
        $ssn = trim($_POST['ssn'] ?? '');
        if ($target_user === '' || !preg_match('/^\d{9}$/', $ssn)) {
            $message = 'Please enter a username and a 9-digit SSN.';
        } else {
            $conn = OpenCon();
            $res = db_query($conn, "SELECT PID, P_TYPE FROM PROFILE WHERE Uname = ?;", [$target_user]);
            $row = $res ? $res->fetch_assoc() : null;
            if ($row && $row['P_TYPE'] === 'u') {
                if (db_query($conn, "UPDATE PROFILE SET P_TYPE = 'a', Ssn = ? WHERE PID = ? AND P_TYPE = 'u';", [$ssn, (int)$row['PID']]) === true) {
                    $message = 'User ' . $target_user . ' promoted to admin.';
                } else {
                    $message = 'Could not update user.';
                }
            } else {
                $message = 'No matching user found to promote.';
            }
            $conn->close();
        }
    }
}
?>
<!DOCTYPE HTML>
<html>

<head>
    <title>Grant Admin Access</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="assets/css/main.css" />
</head>

<body class="no-sidebar is-preload">
    <div id="page-wrapper">

        <!-- Header -->
        <div id="header-wrapper">
            <div id="header" class="container">

                <!-- Logo -->
                <h1 id="logo"><a href="index.php">UTAnimals</a></h1>

                <!-- Nav -->
                <nav id="nav">
                    <ul>
                        <li>
                            <a href="find.php">Find a Friend</a>
                        </li>
                        <li><a href="profile.php">
                                <?php
                                if (empty($_SESSION['username']))
                                    echo "Profile";
                                else
                                    echo "Hi, " . h($_SESSION['username']) . "!";
                                ?>
                            </a></li>
                        <li class="break"><a href="inquiry.php">Inquiries</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </nav>

            </div>
        </div>

        <!-- Main -->
        <div class="wrapper">
            <div class="container" id="main">

                <!-- Content -->
                <section class="col-6 col-12-narrower">
                    <form method="post" action="#">
                        <input type="hidden" name="csrf" value="<?php echo h($token); ?>" />
                        <div class="row gtr-50">
                            <div class="col-12" style="text-align:center; width:100%;">
                                <h3>Grant Admin Access</h3>
                                <p>Promote an existing user to an administrator by entering their username and 9-digit SSN.</p>
                                <?php if ($message !== '') { ?>
                                    <p><strong><?php echo h($message); ?></strong></p>
                                <?php } ?>
                            </div>
                            <div class="col-12" style="text-align:center; width:100%;">
                                <input name="username" placeholder="Username" type="text" maxlength="12" minlength="1" />
                            </div>
                            <div class="col-12" style="text-align:center; width:100%;">
                                <input name="ssn" placeholder="SSN (9 digits)" type="text" maxlength="9" minlength="9" />
                            </div>
                            <div class="col-12">
                                <ul class="actions" style="text-align:center;">
                                    <li><input type="Submit" value="Grant Admin" /></li>
                                    <li><a href="profile.php" class="button">Cancel</a></li>
                                </ul>
                            </div>
                        </div>
                    </form>
                </section>

            </div>
        </div>

        <!-- Footer -->
        <div id="footer-wrapper">
            <div id="footer" class="container">
                <header class="major">
                    <h2>UTAnimals Cares about your friends</h2>
                    <p>We at UTAnimals value our guest as much as our own family.<br> Please take care of our family members when adopting. </p>
                </header>
            </div>
        </div>

    </div>

    <!-- Scripts -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/jquery.dropotron.min.js"></script>
    <script src="assets/js/browser.min.js"></script>
    <script src="assets/js/breakpoints.min.js"></script>
    <script src="assets/js/util.js"></script>
    <script src="assets/js/main.js"></script>

</body>

</html>
