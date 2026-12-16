<?php
session_start();
if (($_SESSION['p_type'] ?? '') != 'a')
    { header('Location: profile.php'); exit; }
if (empty($_SESSION['a_type']) || empty($_SESSION['NEW_AID']))
    { header('Location: add.php'); exit; }
$a_type = $_SESSION['a_type'];
$aid = (int)$_SESSION['NEW_AID'];

include("src/initialization.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "";
    $params = [];
    switch ($a_type) {
        case 'D':
            $can_reproduce = (int)($_POST['att1'] ?? 0);
            $sql = "INSERT INTO DOG (AID, canReproduce) VALUES (?, ?);"; $params = [$aid, $can_reproduce];
            break;
        case 'C':
            $is_declaw = (int)($_POST['att1'] ?? 0);
            $can_reproduce = (int)($_POST['att2'] ?? 0);
            $sql = "INSERT INTO CAT (AID, isDeclaw, canReproduce) VALUES (?, ?, ?);"; $params = [$aid, $is_declaw, $can_reproduce];
            break;
        case 'H':
            $is_ride = (int)($_POST['att1'] ?? 0);
            $speed = (int)($_POST['att2'] ?? 0);
            $sql = "INSERT INTO HORSE (AID, isRide, Speed) VALUES (?, ?, ?);"; $params = [$aid, $is_ride, $speed];
            break;
        case 'I':
            $is_poison = (int)($_POST['att1'] ?? 0);
            $has_wings = (int)($_POST['att2'] ?? 0);
            $sql = "INSERT INTO INSECT (AID, is_Poison, has_Wings) VALUES (?, ?, ?);"; $params = [$aid, $is_poison, $has_wings];
            break;
        case 'F':
            $w_type = $_POST['att1'] ?? 'F';
            $tanksize = (int)($_POST['att2'] ?? 0);
            $sql = "INSERT INTO FISH (AID, w_type, Tanksize) VALUES (?, ?, ?);"; $params = [$aid, $w_type, $tanksize];
            break;
        case 'S':
            $is_poison = (int)($_POST['att1'] ?? 0);
            $length = (float)($_POST['att2'] ?? 0);
            $sql = "INSERT INTO SNAKE (AID, is_Poison, s_Length) VALUES (?, ?, ?);"; $params = [$aid, $is_poison, $length];
            break;
        case 'B':
            $is_noisy = (int)($_POST['att1'] ?? 0);
            $w_span = (float)($_POST['att2'] ?? 0);
            $sql = "INSERT INTO BIRD (AID, isNoisy, w_span) VALUES (?, ?, ?);"; $params = [$aid, $is_noisy, $w_span];
            break;
    }
    $conn = OpenCon();
    if($sql !== "" && db_query($conn, $sql, $params) === true)
    {
        $conn->close();
        header('Location: profile.php');
        exit;
    }
    else
    {
        $conn->close();
        header('Location: index.php');
        exit;
    }
}

?>

<!DOCTYPE HTML>
<html>

<head>
    <title>Add Animal</title>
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

                <section class="col-6 col-12-narrower">
                    <header>
                        <h1 style="text-align:center;">
                            <?php
                            switch ($a_type) {
                                case 'D':
                                    echo "Add a Dog";
                                    break;
                                case 'C':
                                    echo "Add a Cat";
                                    break;
                                case 'H':
                                    echo "Add a Horse";
                                    break;
                                case 'I':
                                    echo "Add a Insect";
                                    break;
                                case 'F':
                                    echo "Add a Fish";
                                    break;
                                case 'S':
                                    echo "Add a Snake";
                                    break;
                                case 'B':
                                    echo "Add a Bird";
                                    break;
                                default:
                                    echo "Error";
                                    break;
                            }
                            ?>
                        </h1>
                    </header>
                    <form method="post" action="#">
                        <div class="row gtr-50" style="text-align:center;">
                            <?php
                            switch ($a_type) {
                                case 'D':
                                    echo '                            <!-- Dog -->
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <select name="att1">
                                            <option value="1">Can reproduce</option>
                                            <option value="0">Can not reproduce</option>
                                        </select>
                                    </div>
                                    <!-- Dog end -->';
                                    break;
                                case 'C':
                                    echo '<!--Cat-->
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <select name="att1">
                                            <option value="1">Declawed</option>
                                            <option value="0">Not Declawed</option>
                                        </select>
                                    </div>
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <select name="att2">
                                            <option value="1">Can reproduce</option>
                                            <option value="0">Can not reproduce</option>
                                        </select>
                                    </div> ';
                                    break;
                                case 'H':
                                    echo '                            <!-- horse -->
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <select name="att1">
                                            <option value="1">Can Ride</option>
                                            <option value="0">Can not Ride</option>
                                        </select>
                                    </div>
                                    <div class="col-12" style="text-align:center; width:40%; ">
                                        <input name="att2" placeholder="Speed" type="number" min="0" step="0.01" />
                                    </div>';
                                    break;
                                case 'I':
                                    echo '                            <!--INSECT-->
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <select name="att1">
                                            <option value="1">Poisonous</option>
                                            <option value="0">Not Poisonous</option>
                                        </select>
                                    </div>
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <select name="att2">
                                            <option value="1">Has Wings</option>
                                            <option value="0">No Wings</option>
                                        </select>
                                    </div>';
                                    break;
                                case 'F':
                                    echo '<!--fish-->
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <select name="att1">
                                            <option value="F">Freshwater</option>
                                            <option value="S">Saltwater</option>
                                        </select>
                                    </div>
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <input name="att2" placeholder="Tank Size" type="number" min="0" step="0.01" />
                                    </div>
                                    ';
                                    break;
                                case 'S':
                                    echo '<!--Snake -->
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <select name="att1">
                                            <option value="1">Poisonous</option>
                                            <option value="0">Not Poisonous</option>
                                        </select>
                                    </div>
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <input name="att2" placeholder="Length" type="number" min="0" step="0.01" />
                                    </div>';
                                    break;
                                case 'B':
                                    echo '<!--bird-->
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <select name="att1">
                                            <option value="1">Noisy</option>
                                            <option value="0">Not Noisy</option>
                                        </select>
                                    </div>
                                    <div class="col-12" style="text-align:center; width:100%; ">
                                        <input name="att2" placeholder="Wing span" type="number" min="0" step="0.01" />
                                    </div>';
                                    break;
                                default:
                                    echo "Error";
                                    break;
                            }
                            ?>

                            <div class="col-12">
                                <ul class="actions" style="text-align:center;">
                                    <li><input type="Submit" value="Add animal" /></li>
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