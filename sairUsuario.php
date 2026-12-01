<?php
require("conn.php");
require("configUsuario.php");

sairUsuario($conn);

header("Location: index.php");
?>