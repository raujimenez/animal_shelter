<?php
session_start();
if (($_SESSION['p_type'] ?? '') != 'a')
    { header('Location: profile.php'); exit; }
if (empty($_SESSION['b_date']) || empty($_SESSION['e_date']))
    { header('Location: get_donation_info.php'); exit; }
include("src/initialization.php");

?>
<!DOCTYPE HTML>
<html>

<head>
    <title>Donation info</title>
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
                    <div style="text-align:center;margin-left:auto;margin-right:auto;">
                        <h3>
                            Here you go
                            <h3>
                    </div>
                </section>
                <section class="col-6 col-12-narrower">
                    <form method="post" action="#">
                        <div class="row gtr-50" style="text-align:center;">
                            <table style="border:1px solid black;width:100%;">
                                <tr style="border:1px solid black;">
                                    <th colspan="4">Donations from
                                        <?php
                                        echo '( ' . h($_SESSION['b_date']) . ' ) to ' . '( ' . h($_SESSION['e_date']) . ' ) ';
                                        ?>
                                    </th>
                                </tr>
                                <tr>
                                    <th colspan="1" style="border:1px solid black;">Users Name</th>
                                    <th colspan="1" style="border:1px solid black;">Animal Name</th>
                                    <th colspan="1" style="border:1px solid black;">Date</th>
                                    <th colspan="1" style="border:1px solid black;">Amount</th>
                                </tr>
                                <?php
                                $conn = OpenCon();
                                $b_date = $_SESSION['b_date'];
                                $e_date = $_SESSION['e_date'];
                                $get_donation_sql = "SELECT * FROM DONATES_TO where D_date between ? and ?;"; $get_donation_sql_params = [$b_date, $e_date];
                                $donation_aid_arr = db_query($conn, $get_donation_sql, $get_donation_sql_params);
                                while ($donation_aid_arr && ($donation_aid = $donation_aid_arr->fetch_assoc())) {
                                    $new_aid = (int)$donation_aid['AID'];
                                    $new_pid = (int)$donation_aid['PID'];
                                    $a_names = db_query($conn, "SELECT * from ANIMAL where AID=?;", [$new_aid]);
                                    $u_names = db_query($conn, "SELECT * from PROFILE where PID=?;", [$new_pid]);
                                    $u_name = $u_names ? $u_names->fetch_assoc() : null;
                                    $a_name = $a_names ? $a_names->fetch_assoc() : null;
                                    echo "<tr style=\"text-align:center;\"><td>" . h($u_name['Uname'] ?? '') . "</td>";
                                    echo "<td>" . h($a_name['Name'] ?? '') . "</td>";
                                    echo "<td>" . h($donation_aid['D_date']) . "</td>";
                                    echo "<td>" . "\$" . number_format((float)$donation_aid['Amount'], 2) . "</td></tr>";
                                }
                                $conn->close();
                                ?>
                            </table>
                            <br />
                            <div class="col-12">
                                <ul class="actions" style="text-align:center;">
                                    <li><a href="get_donation_info.php" class="button">Search again</a></li>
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