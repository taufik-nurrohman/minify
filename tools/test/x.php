<?php

if ('taufik-nurrohman.com' !== ($_SERVER['HTTP_HOST'] ?? 0) && !in_array($_SERVER['REMOTE_ADDR'] ?? 0, ['127.0.0.1', '::1'], true)) {
    exit;
}

error_reporting(E_ALL);

ini_set('display_errors', true);
ini_set('display_startup_errors', true);
ini_set('html_errors', 1);

define('D', DIRECTORY_SEPARATOR);
define('PATH', __DIR__);

require PATH . D . '..' . D . '..' . D . 'x.php';

if (array_key_exists('batch', $_GET) && !is_string($_GET['batch'])) {
    header('location: x.php');
    exit;
}

if (array_key_exists('view', $_GET) && !is_string($_GET['view'])) {
    header('location: x.php');
    exit;
}

if (array_key_exists('x', $_GET) && !is_string($_GET['x'])) {
    header('location: x.php');
    exit;
}

$view = basename($_GET['view'] ?? 'result');
$x = basename($_GET['x'] ?? 'html');

$batch = basename($_GET['batch'] ?? glob(PATH . D . 'x' . D . $x . D . '*', GLOB_ONLYDIR)[0] ?? '*');

$files = glob(PATH . D . 'x' . D . $x . D . $batch . D . '*.max', GLOB_NOSORT);
usort($files, static function ($a, $b) {
    $a = dirname($a) . D . basename($a, '.max');
    $b = dirname($b) . D . basename($b, '.max');
    return strnatcmp($a, $b);
});

$s = '<!DOCTYPE html>';
$s .= '<html dir="ltr">';
$s .= '<head>';
$s .= '<meta charset="utf-8">';
$s .= '<meta content="width=device-width" name="viewport">';
$s .= '<title>';
$s .= 'Minify ' . strtoupper($x);
$s .= '</title>';
$s .= '<style>';
$s .= <<<CSS

.c-s,
.c-t {
  opacity: 0.5;
  position: relative;
}

.c-s::before {
  bottom: 0;
  content: '·';
  left: 0;
  position: absolute;
  right: 0;
  text-align: center;
  top: 0;
}

.c-t::before {
  bottom: 0;
  content: '→';
  left: 0;
  position: absolute;
  right: 0;
  text-align: center;
  top: 0;
}

CSS;
$s .= '</style>';
$s .= '</head>';
$s .= '<body style="margin:0;padding:1em;">';

$s .= '<form method="get">';
$s .= '<fieldset>';
$s .= '<legend>';
$s .= 'Type';
$s .= '</legend>';
$s .= '<input name="batch" type="hidden" value="' . htmlspecialchars($batch) . '">';
$s .= '<p style="display:flex;flex-wrap:wrap;gap:0.25em;">';
foreach (glob(PATH . D . 'x' . D . '*', GLOB_ONLYDIR) as $k => $v) {
    $s .= 0 === $k ? "" : ' ';
    $s .= '<button' . ($x === ($n = basename($v)) ? ' disabled' : "") . ' name="x" type="submit" value="' . htmlspecialchars($n) . '">';
    $s .= htmlspecialchars(strtoupper($n));
    $s .= '</button>';
}
$s .= '</p>';
$s .= '<p style="display:flex;flex-wrap:wrap;gap:0.25em;">';
$s .= '<select name="view">';
foreach (['result', 'token'] as $v) {
    $s .= '<option' . ($v === $view ? ' selected' : "") . ' value="' . $v . '">';
    $s .= ucfirst($v);
    $s .= '</option>';
}
$s .= '</select>';
$s .= ' ';
$s .= '<button name="x" type="submit" value="' . htmlspecialchars($x) . '">';
$s .= 'View';
$s .= '</button>';
$s .= '</p>';
$s .= '</fieldset>';
$s .= '</form>';
$s .= '<form method="get">';
$s .= '<fieldset>';
$s .= '<legend>';
$s .= 'Batch';
$s .= '</legend>';
$s .= '<p style="display:flex;flex-wrap:wrap;gap:0.25em;">';
$s .= '<button' . ('*' === $batch ? ' disabled' : "") . ' name="batch" type="submit" value="*">';
$s .= '*';
$s .= '</button>';
foreach (glob(PATH . D . 'x' . D . $x . D . '*', GLOB_ONLYDIR) as $k => $v) {
    $s .= ' ';
    $s .= '<button' . ($batch === ($n = basename($v)) ? ' disabled' : "") . ' name="batch" type="submit" value="' . htmlspecialchars($n) . '">';
    $s .= htmlspecialchars($n);
    $s .= '</button>';
}
$s .= '</p>';
$s .= '<input name="view" type="hidden" value="' . htmlspecialchars($view) . '">';
$s .= '<input name="x" type="hidden" value="' . htmlspecialchars($x) . '">';
$s .= '</fieldset>';
$s .= '</form>';

$error_count = 0;
foreach ($files as $v) {
    if ('*' === $batch && '~' === basename(dirname($v))) {
        continue;
    }
    $raw = file_get_contents($v);
    $s .= '<h1 id="' . ($n = basename($v, '.max')) . '"><a aria-hidden="true" href="#' . $n . '">&sect;</a> ' . \strtr($v, [PATH . D => ".\\", D => "\\"]) . '</h1>';
    $s .= '<div style="display:flex;flex-wrap:wrap;gap:1em;">';
    $s .= '<pre style="background:#ccc;border:1px solid rgb(0 0 0/.25);color:#000;flex:1 1 500px;font:normal normal 100%/1.25 monospace;margin:0;padding:.5em;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">';
    $s .= strtr(htmlspecialchars($raw), [
        "\t" => '<span class="c-t">' . "\t" . '</span>',
        ' ' => '<span class="c-s"> </span>'
    ]);
    $s .= '</pre>';
    $s .= '<div style="display:flex;flex:1 1 500px;flex-direction:column;gap:1em;min-width:0;">';
    $a = $b = "";
    $a .= '<pre style="background:#cfc;border:1px solid rgb(0 0 0/.25);color:#000;flex:1;font:normal normal 100%/1.25 monospace;margin:0;padding:.5em;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">';
    $start = microtime(true);
    if ('token' === $view) {
        $content = json_encode(call_user_func("x\\minify\\x\\" . $x . "\\a", $raw), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    } else {
        $content = call_user_func("x\\minify\\x\\" . $x, $raw) ?? "";
    }
    $end = microtime(true);
    $a .= strtr(htmlspecialchars($content), [
        "\t" => '<span class="c-t">' . "\t" . '</span>',
        ' ' => '<span class="c-s"> </span>'
    ]);
    $a .= '</pre>';
    if (is_file($f = dirname($v) . D . pathinfo($v, PATHINFO_FILENAME) . '.min')) {
        $test = file_get_contents($f);
        if ($error = 'token' !== $view && $content !== $test) {
            $b .= '<pre style="background:#cff;border:1px solid rgb(0 0 0/.25);color:#000;font:normal normal 100%/1.25 monospace;margin:1em 0 0;padding:.5em;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">';
            $b .= strtr(htmlspecialchars($test), [
                "\t" => '<span class="c-t">' . "\t" . '</span>',
                ' ' => '<span class="c-s"> </span>'
            ]);
            $b .= '</pre>';
        }
    } else {
        $error = false; // No test file to compare
        // file_put_contents($f, $content);
    }
    $s .= ($error ? strtr($a, [':#cfc;' => ':#fcc;']) : $a) . $b . '</div>';
    $s .= '</div>';
    $time = round(($end - $start) * 1000, 2);
    if ($error) {
        $error_count += 1;
    }
    $slow = $time >= 1;
    $s .= '<p style="color:#' . ($error || $slow ? '800' : '080') . ';">Parsed in ' . $time . ' ms.</p>';
}

$s .= '</body>';
$s .= '</html>';

if ($error_count) {
    $s = strtr($s, ['</title>' => ' (' . $error_count . ')</title>']);
}

echo $s;