<?php session_start();

if ('taufik-nurrohman.com' !== ($_SERVER['HTTP_HOST'] ?? 0) && !in_array($_SERVER['REMOTE_ADDR'] ?? 0, ['127.0.0.1', '::1'], true)) {
    exit;
}

error_reporting(E_ALL);

ini_set('display_errors', true);
ini_set('display_startup_errors', true);
ini_set('html_errors', 1);

date_default_timezone_set('Asia/Jakarta');

define('D', DIRECTORY_SEPARATOR);
define('PATH', __DIR__);

if (array_key_exists('x', $_GET) && !is_string($_GET['x'])) {
    $_SESSION['alert'] = 'Parameter <code>x</code> must be a string.';
    header('location: x.php');
    exit;
}

$x = basename($_GET['x'] ?? 'html');

if (is_file($file = __DIR__ . D . '..' . D . '..' . D . 'x' . D . $x . '.php')) {
    (static function ($f) {
        require $f;
    })($file);
}

if ('POST' === $_SERVER['REQUEST_METHOD']) {
    if (($token = $_POST['token'] ?? 0) !== ($_SESSION['token'][filemtime(__FILE__)] ?? 1)) {
        $_SESSION['alert'] = 'Invalid token.';
        header('location: x.php?x=' . $x);
        exit;
    }
    if (strlen($content = $_POST['content'] ?? "") > 102400) {
        $_SESSION['alert'] = 'For security reasons, the maximum content size has been limited to 100 KiB.';
        header('location: x.php?x=' . $x);
        exit;
    }
    $_SESSION['r'][0] = $content;
    $t = hrtime(true);
    if (!is_callable($f = "x\\minify\\x\\" . $x)) {
        $_SESSION['alert'] = 'Undefined function <code>' . $f . '(?string $value): ?string</code>.';
        header('location: x.php?x=' . $x);
        exit;
    }
    $content = $f($content);
    $t = (hrtime(true) - $t) / 1e6;
    $_SESSION['r'][1] = $content;
    $_SESSION['t'][0] = 0;
    $_SESSION['t'][1] = $t;
    header('location: x.php?x=' . $x);
    exit;
}

$values = [
    'css' => "asdf {\n  asdf : asdf ;\n}\n\nasdf , asdf :asdf {\n  asdf : asdf ;\n}",
    'html' => "<asdf\n\n  asdf = \" asdf \"\n\n>\n\n  asdf asdf asdf asdf\n  asdf asdf asdf asdf\n\n  asdf asdf asdf asdf\n\n</asdf\n\n>",
    'js' => "function asdf ( asdf = 'asdf' , asdf = 0.1234 ) {\n    return true ;\n}",
    'json' => "{\n  \"asdf\" : [ \"asdf\" , 1234 , true ]\n}",
    'php' => "<?" . "php\n\necho $" . "asdf . ( ( string ) 0.1234 ) ;\n\n?>",
    'svg' => "<svg\n\n  xmlns = \"http://www.w3.org/2000/svg\"\n\n  width = \"32\"\n\n  height = \"32\"\n\n  viewBox = \"0 0 24 24\"\n\n>\n\n  <!-- Icon from Material Design Icons by Pictogrammers - https://github.com/Templarian/MaterialDesign/blob/master/LICENSE -->\n\n  <path\n\n    fill = \"#ff0000\"\n\n    d = \"\n\n      M19\n      13h-6v6h-2v-6H5v-2h6V5h2v6h6z\n\n    \"\n\n  >\n\n  </path\n\n  >\n\n</svg\n\n>",
    'xml' => "<?xml\n\n  version = \"1.0\"\n\n  encoding = \"UTF-8\"\n\n  standalone = \"yes\"\n\n?>\n\n<?xml-stylesheet\n\n  type = \"text/css\"\n\n  href = \"style.css\"\n\n?>\n\n<!-- Sample document -->\n\n<!DOCTYPE root [\n\n  <!ELEMENT root (a)>\n\n  <!ELEMENT a (#PCDATA)>\n\n  <!ATTLIST a href CDATA #REQUIRED>\n\n]>\n\n<root\n\n>\n\n  <a\n\n    href = \"https://example.com\"\n\n  >\n\n    Example link\n\n  </a\n\n  >\n\n</root\n\n>",
];

$s = '<!DOCTYPE html>';
$s .= '<html dir="ltr">';
$s .= '<head>';
$s .= '<meta charset="utf-8">';
$s .= '<meta content="width=device-width" name="viewport">';
$s .= '<title>';
$s .= 'Minify ' . strtoupper($x);
$s .= '</title>';
$s .= '</head>';
$s .= '<body style="margin:0;padding:1em;">';

$s .= '<form method="post">';

if ($alert = $_SESSION['alert'] ?? "") {
    $s .= '<p role="alert" style="color:#f00;margin:0 0 1em;">';
    $s .= $alert;
    $s .= '</p>';
}

$s .= '<div role="group" style="display:flex;flex-wrap:wrap;gap:1em;">';

$s .= '<textarea name="content" placeholder="' . htmlspecialchars($values[$x] ?? "") . '" style="background:#ffc;border:1px solid rgb(0 0 0/.25);box-sizing:border-box;color:#000;flex:1 1 500px;font:normal normal 100%/1.25 monospace;margin:0;min-height:500px;outline:0;padding:.5em;resize:vertical;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">' . htmlspecialchars($_SESSION['r'][0] ?? $values[$x] ?? "") . '</textarea>';

if ("" !== trim($_SESSION['r'][1] ?? "")) {
    $s .= '<pre style="background:#fff;border:1px solid rgb(0 0 0/.25);color:#000;flex:1 1 500px;font:normal normal 100%/1.25 monospace;margin:0;padding:.5em;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">';
    $s .= htmlspecialchars($_SESSION['r'][1] ?? "");
    $s .= '</pre>';
}

$s .= '</div>';

if ("" !== trim($_SESSION['r'][1] ?? "")) {
    $slow = ($time = $_SESSION['t'][1] ?? 0) >= 1;
    $s .= '<p style="color:#' . ($slow ? '800' : '080') . ';">Parsed in ' . round($time, 2) . ' ms.</p>';
}

$s .= '<p style="display:flex;flex-wrap:wrap;gap:0.25em;">';
$s .= '<select name="x" onchange="location.href=\'x.php?x=\'+this.value;">';
foreach (['css', 'html', 'js', 'json', 'php', 'svg', 'xml'] as $xx) {
    $s .= '<option' . ($x === $xx ? ' selected' : "") . ' value="' . $xx . '">' . strtoupper($xx) . '</option>';
}
$s .= '</select>';
$s .= ' ';
$s .= '<button type="submit">';
$s .= 'Minify';
$s .= '</button>';
$s .= ' ';
$s .= '</p>';

$s .= '<input name="token" type="hidden" value="' . ($_SESSION['token'][filemtime(__FILE__)] = bin2hex(random_bytes(16))) . '">';

$s .= '</form>';

$s .= '</body>';
$s .= '</html>';

unset($_SESSION['alert'], $_SESSION['r'], $_SESSION['t']);

echo $s;