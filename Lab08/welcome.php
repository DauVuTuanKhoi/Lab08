<?php
    session_start();
    include("header.inc");

    if (isset($_SESSION['user'])) {
        echo "<p><h4>Welcome, ". $_SESSION['user'] . "!</h4></p>";
        echo "<p><h3>You have successfully log in</h3></p>";
        echo "<form action='logout.php' method='post' >
            <button type = 'submit'>Logout</button>
        </form>";
    } else {
        header('Location: login.html');
        exit();
    }

    include("footer.inc");

?>