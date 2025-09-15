<?php
function render_form($a="", $b="", $c="", $error="") {
  echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Assignment #2 – PHP → Python</title>
  <style>body{font-family:Arial,sans-serif;padding:20px;background:#f7f9fc}
  .card{background:#fff;border:1px solid #e5ecf5;border-radius:12px;padding:20px;max-width:640px}
  label{display:block;margin:.5rem 0 .25rem}input{padding:.5rem;width:100%;max-width:300px}
  button{margin-top:1rem;padding:.6rem 1rem;border:0;border-radius:8px;cursor:pointer}
  .err{color:#b00020;margin-bottom:1rem}</style></head><body><div class="card">';
  echo '<h2>Assignment #2 – IST105</h2><p>Enter values for <strong>a</strong>, <strong>b</strong>, and <strong>c</strong>.</p>';
  if ($error) echo '<div class="err">'.htmlspecialchars($error).'</div>';
  echo '<form method="get" action="/index.php">
    <label for="a">a</label><input type="text" id="a" name="a" value="'.htmlspecialchars($a).'">
    <label for="b">b</label><input type="text" id="b" name="b" value="'.htmlspecialchars($b).'">
    <label for="c">c</label><input type="text" id="c" name="c" value="'.htmlspecialchars($c).'">
    <button type="submit">Calculate</button>
  </form>
  <p>Example: <code>http://YOUR_PUBLIC_IP/index.php?a=2&b=3&c=4</code></p>
  </div></body></html>';
}
$a = $_GET['a'] ?? null;
$b = $_GET['b'] ?? null;
$c = $_GET['c'] ?? null;
if ($a === null || $b === null || $c === null) { render_form(); exit; }
if ($a === "" || $b === "" || $c === "") { render_form($a,$b,$c,"All fields (a,b,c) are required."); exit; }

$py = '/usr/bin/python3';
$script = '/var/www/html/calculate.py';
if (!is_executable($script)) { render_form($a,$b,$c,"Python script is not executable."); exit; }

$cmd = escapeshellcmd($py) . ' ' .
       escapeshellarg($script) . ' ' .
       escapeshellarg($a) . ' ' .
       escapeshellarg($b) . ' ' .
       escapeshellarg($c);
$output = [];
$return_var = 0;
exec($cmd . ' 2>&1', $output, $return_var);

echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Assignment #2 Result</title></head><body>';
echo implode("\n", $output);
echo '<p style="margin:20px 0;"><a href="/index.php">↩ Back</a></p>';
echo '</body></html>';
?>
