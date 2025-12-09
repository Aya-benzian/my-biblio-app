<?php

session_start(); // Ensure session is started to destroy it
session_destroy(); // Destroy all data registered to the session
header("Location: index.php?page=signin"); // Redirect to signin page
exit(); // Ensure script terminates after redirect
