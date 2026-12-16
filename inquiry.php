<?php
session_start();
if (($_SESSION['p_type'] ?? '') != 'u' && ($_SESSION['p_type'] ?? '') != 'a')
    { header('Location: login.php'); exit; }

if (($_SESSION['p_type'] ?? '') != 'u')
    { header('Location: inquiry_admin.php'); exit; }
include("src/initialization.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aid = (int)($_POST['aid'] ?? 0);
    $sql = "SELECT * from ANIMAL where AID=?"; $sql_params = [$aid];
    $conn = OpenCon();
    $result = db_query($conn, $sql, $sql_params);
    if ($result && $result->num_rows == 1) {
        $_SESSION['inquiry_aid'] = $result->fetch_assoc();
        $conn->close();
        header('Location: inquiry_animal_form.php');
        exit;
    }
    $conn->close();
}

?>

<!DOCTYPE HTML>
<html>

<head>
    <title>Inquiry</title>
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
                        <div class="row gtr-50">
                            <div class="col-12" style="text-align:center; width:100%; ">
                                <h3>Ask us a Question!</h3>
                                <p>
                                    To ask a question about an animal, please input the animal id.
                                </p>
                            </div>
                            <div class="col-12" style="text-align:center; width:100%; ">
                                <input name="aid" placeholder="Animal ID" type="text" maxlength="100" minlength="1" />
                            </div>
                            <div class="col-12">

                                <ul class="actions" style="text-align:center;">
                                    <li><input type="Submit" value="Search" /></li>
                                    <li><a href="profile.php" class="button">Cancel</a></li>
                                </ul>
                            </div>
                            <div class="col-12">
                                <table style="border:1px solid black;width:100%;">
                                    <tr style="border:1px solid black;">
                                        <th colspan="3"> Questions
                                        </th>
                                    </tr>
                                    <tr>
                                        <th colspan="1" style="border:1px solid black;">Pet Name</th>
                                        <th colspan="1" style="border:1px solid black;">User Question</th>
                                        <th colspan="1" style="border:1px solid black;">Response</th>
                                    </tr>
                                    <?php
                                    $conn = OpenCon();
                                    $u_pid = (int)$_SESSION['pid'];
                                    $get_donation_sql = "SELECT * FROM INQUIRY where U_PID=?;"; $get_donation_sql_params = [$u_pid];
                                    $donation_aid_arr = db_query($conn, $get_donation_sql, $get_donation_sql_params);
                                    while ($donation_aid_arr && ($donation_aid = $donation_aid_arr->fetch_assoc())) {
                                        echo "<tr style=\"text-align:center;\">";
                                        $aid = (int)$donation_aid['AID'];
                                        $result_aid = db_query($conn, "SELECT * from ANIMAL where AID=?;", [$aid]);
                                        $result_a = $result_aid ? $result_aid->fetch_assoc() : null;
                                        echo "<td>" . h($result_a['Name'] ?? '') . "</td>";
                                        echo "<td>" . h($donation_aid['u_q']) . "</td>";
                                        if($donation_aid['A_PID'] != NULL)
                                        {
                                            $a_pid = (int)$donation_aid['A_PID'];
                                            $a_date = $donation_aid['a_date'];
                                            $result_response = db_query($conn, "SELECT * from ANSWERS where admin_id=? and a_date=?;", [$a_pid, $a_date]);
                                            $result_r = $result_response ? $result_response->fetch_assoc() : null;
                                            echo "<td>" . h($result_r['a_ans'] ?? '') . "</td>";
                                        }
                                        else
                                        {                                   
                                            echo "<td style='color:red;'> NO ANSWER YET</td>";
                                        }
                                        echo "</tr>";
                                    }
                                    $conn->close();
                                    ?>
                                </table>
                            </div>
                        </div>
                    </form>
                </section>

                <div class="row features">

                </div>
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