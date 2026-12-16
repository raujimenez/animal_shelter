<?php
// Database settings are read from environment variables so credentials are not
// committed to the repo. The defaults match the previous local-development setup.
//   DB_HOST, DB_USER, DB_PASS, DB_NAME (and optional DB_PORT, DB_SOCKET)
function OpenCon()
{
    $dbhost   = getenv('DB_HOST') !== false ? getenv('DB_HOST') : "localhost";
    $dbuser   = getenv('DB_USER') !== false ? getenv('DB_USER') : "root";
    $dbpass   = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "root";
    $db       = getenv('DB_NAME') !== false ? getenv('DB_NAME') : "animal";
    $dbport   = getenv('DB_PORT') !== false && getenv('DB_PORT') !== '' ? (int)getenv('DB_PORT') : null;
    $dbsocket = getenv('DB_SOCKET') !== false && getenv('DB_SOCKET') !== '' ? getenv('DB_SOCKET') : null;
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = new mysqli($dbhost, $dbuser, $dbpass, $db, $dbport, $dbsocket);
    if ($conn->connect_errno) {
        die("Connect failed: " . htmlspecialchars($conn->connect_error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    }
    $conn->set_charset('utf8mb4');

    return $conn;
}

//used to close connection
function CloseCon($conn)
{
    $conn->close();
}

// Run a prepared statement. $params are bound positionally (ints as i, floats as d,
// everything else as s). Returns a mysqli_result for SELECTs, true for other
// successful statements and false on failure.
function db_query($conn, $sql, $params = [])
{
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        return false;
    }
    if (count($params) > 0) {
        $types = '';
        foreach ($params as $p) {
            if (is_int($p)) {
                $types .= 'i';
            } elseif (is_float($p)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        $stmt->bind_param($types, ...$params);
    }
    if (!$stmt->execute()) {
        $stmt->close();
        return false;
    }
    $result = $stmt->get_result();
    $stmt->close();
    // get_result() returns false for statements that produce no result set
    return $result === false ? true : $result;
}

// Escape a value for safe output inside HTML.
function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Per-session CSRF token helpers for state-changing forms.
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valid($token)
{
    return isset($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}
?>
