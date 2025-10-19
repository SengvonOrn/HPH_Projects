<?php
session_start();
session_destroy();
header("Location: Cust_login.php");