<?php
$cmd = 'start output.wave';
pclose(popen("start /B " . $cmd, "r")); // Runs in background

echo "<pre>Command executed: $cmd</pre>";
echo "<pre>If 'output.wave' exists, it should open now.</pre>";
?>










