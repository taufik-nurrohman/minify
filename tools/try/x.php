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

require PATH . D . '..' . D . '..' . D . 'x.php';

if (is_array($_GET['x'] ?? 0)) {
    $_SESSION['alert'] = 'Parameter <code>x</code> must be a scalar.';
    header('location: x.php');
    exit;
}

$x = basename($_GET['x'] ?? 'html');

if ('POST' === $_SERVER['REQUEST_METHOD']) {
    if (($token = $_POST['token'] ?? 0) !== ($_SESSION['token-' . md5(__FILE__)] ?? 1)) {
        $_SESSION['alert'] = 'Invalid token.';
        header('location: x.php?x=' . $x);
        exit;
    }
    if (is_array($content = $_POST['content'] ?? "")) {
        $_SESSION['alert'] = 'Parameter <code>content</code> must be a scalar.';
        header('location: x.php?x=' . $x);
        exit;
    }
    if (strlen($content) > 102400) {
        $_SESSION['alert'] = 'For security reasons, the maximum content size has been limited to 100 KiB.';
        header('location: x.php?x=' . $x);
        exit;
    }
    $_SESSION['r'][0] = $content;
    $t = hrtime(true);
    if (!is_callable($f = "x\\minify\\x\\" . $x)) {
        $_SESSION['alert'] = 'Undefined function <code>' . $f . '</code>.';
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
    'css' => "@charset \"UTF-8\";\n/*! Maple Street Books - main stylesheet (keep this notice) */\n\n@import url(\"https://fonts.googleapis.com/css2?family=Lora:wght@400;700&display=swap\");\n\n/* ---------- Base ---------- */\n:root {\n  --color-ink: #2b2b2b;\n  --color-accent: rgb( 180, 83 , 9 );\n  --color-shadow: rgb(0 0 0 / 15%);\n  --space: 1rem;\n  --header-height: 4.5rem;\n}\n\n*,\n*::before,\n*::after {\n  box-sizing: border-box;\n}\n\nbody {\n  margin: 0 0 0 0;\n  font-family: \"Lora\", Georgia, 'Times New Roman', serif;\n  line-height: 1.6;\n  color: var( --color-ink );\n  background: #ffffff url(\"../img/paper texture.png\") repeat;\n}\n\n/* ---------- Layout ---------- */\n.site-header {\n  height: var(--header-height);\n  padding: calc( var(--space) / 2 ) var(--space);\n  box-shadow: 0 2px 6px var(--color-shadow);\n}\n\nmain {\n  min-height: calc(100vh - var(--header-height) /* header */ - 3rem);\n  width: calc( 100% /* full */ - (2 * var(--space)) );\n  margin-inline: auto;\n}\n\n.sidebar {\n  width: calc(25% + 10px);\n  margin-top: calc(-1 * var(--space));\n  padding-left: max( 1rem , env(safe-area-inset-left, 0px) );\n}\n\n.hero h1 {\n  font-size: clamp(1.75rem, 1rem + 3vw, 3rem);\n  letter-spacing: -0.02em;\n}\n\n/* ---------- Components ---------- */\n.card > .card-title + p ~ a:hover {\n  color: rgb( /* accent */ 180 83 9 );\n  transition: color .2s ease-in-out , transform 0.3s cubic-bezier( 0.4, 0, 0.2, 1 );\n}\n\n.card :first-child { margin-top: 0; }\n.card:first-child  { border-top: none; }\n\na[href^=\"https://\"]::after {\n  content: \" \\2197\";\n}\n\n.quote::before {\n  content: \"/* not a comment */  { ; : }\";\n}\n\n.badge::after {\n  content: 'It\\'s new!';\n}\n\n.empty-rule {\n}\n\n@media screen and (max-width: 768px) and (orientation: portrait) {\n  .sidebar {\n    width: 100%;\n    display: none !important;\n  }\n}\n\n@supports (display: grid) and (not (display: inline)) {\n  .products {\n    display: grid;\n    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));\n    grid-template-areas:\n      \"header header\"\n      \"aside  main\";\n    gap: var(--space);\n  }\n}\n\n@keyframes fade-in {\n  from { opacity: 0; transform: translateY( 8px ); }\n  to   { opacity: 1; transform: translateY(0); }\n}",
    'html' => "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n  <meta charset=\"utf-8\">\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n  <title>Maple Street Books  |  New &amp; Used</title>\n  <link rel=\"stylesheet\" href=\"minifier-sample.css\">\n  <style>\n    .note::after { content: \"</p>  <!-- not a comment -->\"; }\n    .total { width: calc(100% /* full */ - 2rem); }\n  </style>\n  <script type=\"application/ld+json\">\n    { \"@context\": \"https://schema.org\", \"@type\": \"BookStore\", \"name\": \"Maple Street  Books\" }\n  </script>\n</head>\n<body>\n  <!-- Site header -->\n  <header class=\"site-header\">\n    <nav>\n      <a href=\"/\">Home</a>\n      <a href=\"/shop?sort=new&amp;page=1\">Shop</a>\n      <a href='/about'>About   us</a>\n    </nav>\n  </header>\n\n  <!--[if IE]><p>Please upgrade your browser.</p><![endif]-->\n\n  <main>\n    <section class=\"hero\">\n      <h1>Stories worth <em>keeping</em></h1>\n      <p>\n        We sell new, used, and <strong>hard-to-find</strong> titles.\n        <span>Open</span> <span>daily</span>.\n      </p>\n      <img src=\"img/store front.jpg\" alt=\"Our store  on Maple Street\" width=\"640\" height=\"360\">\n    </section>\n\n    <div class=\"note\" data-config='{\"gift\": true, \"label\": \"Wrap  it > ship it\"}' hidden></div>\n\n    <pre>\n  Opening hours\n    Mon - Fri    9:00 - 19:00\n    Sat - Sun   10:00 - 17:00\n</pre>\n\n    <form action=\"/subscribe\" method=\"post\">\n      <label for=\"email\">Email</label>\n      <input type=\"email\" id=\"email\" name=\"email\" placeholder=\"you@example.com\" required>\n      <textarea name=\"message\" rows=\"3\">  Tell us what you like to read.\n  Two lines are fine.</textarea>\n      <button type=\"submit\" disabled>Sign up</button>\n    </form>\n\n    <ul>\n      <li>Fiction\n      <li>Cookbooks\n      <li>Gardening &nbsp; &amp; &nbsp; outdoors\n    </ul>\n\n    <p>5 &lt; 10, and a < b is loose text.</p>\n  </main>\n\n  <script>\n    // Show the gift note\n    const url = \"https://example.com//api\"; /* base URL */\n    const pattern = //*.*?*//g\n    const html = `<p>\n      </div>  keep   this\n    </p>`;\n    let count = 1\n    ;[1, 2, 3].forEach(n => count = count + +n)\n    console.log(\"<\\/script> is safe here\", url, pattern, html, count)\n  </script>\n</body>\n</html>",
    'js' => "/*! Maple Street Books - cart module (keep this notice) */\n'use strict';\n\nconst API_URL = 'https://example.com/api/v1'; // base URL\nconst TAX_RATE = 0.08;\nconst SKU_PATTERN = /^[A-Z]{3}-\\d{4}$/;\nconst COMMENT_PATTERN = /\\/\\*[\\s\\S]*?\\*\\/|\\/\\/.*$/gm;\n\n/**\n * A simple shopping cart.\n */\nclass Cart {\n  #items = new Map();\n\n  add(product, qty = 1) {\n    if (!product || qty <= 0) {\n      return false;\n    }\n\n    const current = this.#items.get(product.id);\n    this.#items.set(product.id, {\n      ...product,\n      qty: (current?.qty ?? 0) + qty,\n    });\n    return true;\n  }\n\n  remove(id) {\n    return this.#items.delete(id);\n  }\n\n  get total() {\n    let sum = 0;\n    for (const { price, qty } of this.#items.values()) {\n      sum += price * qty;\n    }\n    return +(sum * (1 + TAX_RATE)).toFixed(2);\n  }\n}\n\nfunction formatReceipt(cart, name = \"friend\") {\n  return `Hello, $" . "{name}!\n  Your total is  $" . "$" . "{cart.total.toFixed(2)}.\n  // Thanks for visiting  /* see you soon */`;\n}\n\nasync function fetchProducts(query) {\n  try {\n    const response = await fetch(`$" . "{API_URL}/products?q=$" . "{encodeURIComponent(query)}`);\n    if (!response.ok) {\n      throw new Error(\"Request failed: \" + response.status);\n    }\n    return await response.json();\n  } catch (error) {\n    console.error(error);\n    return [];\n  }\n}\n\nconst isSku = function (value) {\n  return typeof value === \"string\" && SKU_PATTERN.test(value);\n};\n\nconst half = (total) => total / 2 / 1; /* division, not a regex */\n\nlet counter = 5;\nlet step = 2;\nconst added = counter + +step;\nconst subtracted = counter - -step;\nconst bumped = counter++ + ++step;\n\nconst cart = new Cart();\ncart.add({ id: 1001, title: \"The Quiet Harbor\", price: 18.5 }, 2);\ncart.add({ id: 1003, title: 'Gardener\'s Guide', price: 31.75 });\n\nconsole.log(formatReceipt(cart, \"José\"));\nconsole.log(isSku(\"BKS-1001\"), half(cart.total), added, subtracted, bumped);\nconsole.log(\"  spaced  out  \".replace(COMMENT_PATTERN, \"\"));",
    'json' => "{\n  \"store\": {\n    \"name\": \"Maple Street Books\",\n    \"tagline\": \"New, used,  and hard-to-find titles\",\n    \"website\": \"https://example.com/shop?ref=home&lang=en\",\n    \"open\": true,\n    \"rating\": 4.7,\n    \"address\": {\n      \"street\": \"128 Maple Street\",\n      \"unit\": null,\n      \"city\": \"Portland\",\n      \"state\": \"OR\",\n      \"coordinates\": { \"lat\": 45.5231, \"lng\": -122.6765 }\n    },\n    \"hours\": {\n      \"weekdays\": \"9:00 AM - 7:00 PM\",\n      \"weekend\": \"10:00 AM - 5:00 PM\",\n      \"holidays\": \"\"\n    }\n  },\n  \"products\": [\n    {\n      \"id\": 1001,\n      \"title\": \"The Quiet Harbor\",\n      \"author\": \"Elena Marsh\",\n      \"price\": 18.50,\n      \"tags\": [\"fiction\", \"bestseller\", \"signed copy\"],\n      \"description\": \"A slow, warm story about two sisters who reopen their father's boatyard.\\nIncludes a reading guide.\",\n      \"stock\": 12\n    },\n    {\n      \"id\": 1002,\n      \"title\": \"Cooking for One (and Liking It)\",\n      \"author\": \"Daniel O'Connor\",\n      \"price\": 24.00,\n      \"tags\": [\"cookbook\", \"new arrival\"],\n      \"description\": \"Over 80 recipes. The chapter \"Leftovers, Again?\" is a customer favorite.\",\n      \"stock\": 0\n    },\n    {\n      \"id\": 1003,\n      \"title\": \"Practical Gardening: Spring / Summer\",\n      \"author\": \"Priya Raman\",\n      \"price\": 31.75,\n      \"tags\": [],\n      \"description\": \"Covers soil, seeds, and pests. Margin note: /* check zone map */ before planting.\",\n      \"stock\": 4\n    }\n  ],\n  \"orders\": [\n    {\n      \"orderId\": \"ORD-2026-00481\",\n      \"placedAt\": \"2026-11-14T16:42:09Z\",\n      \"customer\": { \"name\": \"José Álvarez\", \"email\": \"jose@example.com\" },\n      \"items\": [\n        { \"productId\": 1001, \"qty\": 2 },\n        { \"productId\": 1003, \"qty\": 1 }\n      ],\n      \"discount\": -5,\n      \"total\": 63.75,\n      \"note\": \"Please gift wrap 🎁   Leave at the side door // not the front.\",\n      \"shipped\": false\n    }\n  ],\n  \"settings\": {\n    \"currency\": \"USD\",\n    \"taxRate\": 0.0,\n    \"maxUploadBytes\": 5e6,\n    \"exportPath\": \"C:\\\\shop\\\\exports\\\\\",\n    \"receiptFooter\": \"Thanks for stopping by!\tSee you soon.\",\n    \"symbols\": \"{ } [ ] : , ( )\",\n    \"featureFlags\": {}\n  }\n}",
    'php' => "<?php\n/**\n * Maple Street Books - order summary\n */\ndeclare(strict_types=1);\n\nconst TAX_RATE = 0.08; // sales tax\n\n#[Attribute]\nclass Label\n{\n    public function __construct(public string $" . "text = '') {}\n}\n\n#[Label('Order #1')]\nfinal class Order\n{\n    /** @var array<int, array{title: string, price: float, qty: int}> */\n    private array $" . "items = [];\n\n    public function add(string $" . "title, float $" . "price, int $" . "qty = 1): static\n    {\n        $" . "this->items[] = compact('title', 'price', 'qty');\n        return $" . "this;\n    }\n\n    # Total including tax\n    public function total(): float\n    {\n        $" . "sum = array_sum(array_map(\n            fn(array $" . "item): float => $" . "item['price'] * $" . "item['qty'],\n            $" . "this->items\n        ));\n\n        return round($" . "sum * (1 + TAX_RATE), 2); /* two decimals */\n    }\n\n    public function titles(): array\n    {\n        return array_column($" . "this->items, 'title');\n    }\n}\n\n$" . "order = (new Order())\n    ->add(\"The Quiet Harbor\", 18.50, 2)\n    ->add('Gardener\'s Guide', 31.75);\n\n$" . "name = 'José';\n$" . "url = \"https://example.com/orders?id=1\"; // not a comment inside the string\n$" . "css = 'width: calc(100% /* full */ - 2rem); color: rgb( 0, 0, 0 );';\n\n$" . "receipt = <<<TEXT\nHello, {" . "$" . "name}!\n    Your total is  $" . "{" . "$" . "order->total()}.\n    // Thanks for visiting  /* see you soon */\nTEXT;\n\n$" . "raw = <<<'RAW'\n  $" . "not_a_variable   # not a comment\n  ?> not a closing tag\nRAW;\n\n$" . "words = preg_split('/s*[,;]s*/', 'fiction, cookbooks ;gardening');\n$" . "count = 5;\n$" . "step = 2;\n$" . "added = $" . "count + +$" . "step;\n$" . "joined = 'v' . 1 . '.' . 2;\n\necho $" . "receipt, PHP_EOL;\necho $" . "raw, PHP_EOL;\necho $" . "url, PHP_EOL, $" . "css, PHP_EOL;\necho implode('|', $" . "words), \" {" . "$" . "added} {" . "$" . "joined}\", PHP_EOL;\n// a closing tag ends this comment ?>\n<ul>\n<?php foreach ($" . "order->titles() as $" . "title): ?>\n    <li><?= htmlspecialchars($" . "title) ?></li>\n<?php endforeach; ?>\n</ul>",
    'svg' => "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<!-- Maple Street Books - shop logo -->\n<svg xmlns=\"http://www.w3.org/2000/svg\"\n     xmlns:xlink=\"http://www.w3.org/1999/xlink\"\n     width=\"320\" height=\"200\"\n     viewBox=\"0 0 320 200\">\n  <title>Maple Street Books</title>\n  <desc>An open book with the shop name,  drawn for minifier testing.</desc>\n\n  <style><![CDATA[\n    /* brand colors */\n    .page  { fill: #fdf8ee; stroke: rgb( 43, 43 , 43 ); stroke-width: 2; }\n    .label { font: bold 20px Georgia, \"Times New Roman\", serif; fill: #b45309; }\n    .note::after { content: \"<!-- not a comment -->\"; }\n  ]]></style>\n\n  <defs>\n    <linearGradient id=\"cover\" x1=\"0\" y1=\"0\" x2=\"0\" y2=\"1\">\n      <stop offset=\"0%\" stop-color=\"#b45309\" />\n      <stop offset=\"100%\" stop-color=\"#7c2d12\" />\n    </linearGradient>\n    <path id=\"arc\" d=\"M 60 60 Q 160 10 260 60\" />\n    <symbol id=\"leaf\" viewBox=\"0 0 10 10\">\n      <path d=\"M5 0 L 10 5 L 5 10 L 0 5 Z\" />\n    </symbol>\n  </defs>\n\n  <!-- Book cover and pages -->\n  <g transform=\"translate( 0 , 10 )\">\n    <rect x=\"50\" y=\"70\" width=\"220\" height=\"100\" rx=\"8\" fill=\"url(#cover)\" />\n    <path class=\"page\" d=\"M160 85\n                         C 130 70, 90 70, 60 80\n                         L 60 155\n                         c 30 -10 70 -10 100 5 z\" />\n    <path class=\"page\" d=\"M160 85c30-15 70-15 100-5v75c-30-10-70-10-100 5z\" />\n    <line x1=\"160\" y1=\"85\" x2=\"160\" y2=\"160\" stroke=\"#2b2b2b\" stroke-dasharray=\"4 2\" />\n  </g>\n\n  <use xlink:href=\"#leaf\" x=\"20\" y=\"20\" width=\"16\" height=\"16\" fill=\"#b45309\" />\n\n  <text class=\"label\" text-anchor=\"middle\">\n    <textPath xlink:href=\"#arc\" startOffset=\"50%\">Maple Street Books</textPath>\n  </text>\n\n  <text x=\"160\" y=\"192\" text-anchor=\"middle\" font-size=\"12\" xml:space=\"preserve\">New  &amp;  Used  &lt; since 1998 &gt;</text>\n  <text x=\"10\" y=\"192\" font-size=\"10\"><tspan>Open</tspan> <tspan>daily</tspan></text>\n\n  <script type=\"text/javascript\"><![CDATA[\n    // Log a message when loaded\n    const note = \"a < b && c > d\";  /* plain text */\n    console.log(note);\n  ]]></script>\n</svg>",
    'xml' => "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<?xml-stylesheet type=\"text/xsl\" href=\"catalog.xsl\"?>\n<!DOCTYPE catalog [\n  <!ENTITY shop \"Maple Street Books\">\n]>\n<!-- Weekly inventory export -->\n<catalog xmlns=\"https://example.com/catalog\"\n         xmlns:dc=\"http://purl.org/dc/elements/1.1/\"\n         generated=\"2026-11-14T16:42:09Z\">\n\n  <store name=\"&shop;\" open=\"true\">\n    <address>128 Maple Street, Portland, OR</address>\n    <note>  Leave deliveries at the side door.  </note>\n  </store>\n\n  <book id=\"1001\" available=\"yes\">\n    <dc:title>The Quiet Harbor</dc:title>\n    <dc:creator>Elena Marsh</dc:creator>\n    <price currency=\"USD\">18.50</price>\n    <summary>A <em>slow</em> <strong>warm</strong> story about two sisters &amp; a boatyard.</summary>\n  </book>\n\n  <book id='1002' available='no'>\n    <dc:title>Cooking for One (and Liking It)</dc:title>\n    <dc:creator>Daniel O'Connor</dc:creator>\n    <price currency=\"USD\">24.00</price>\n    <summary><![CDATA[Includes \"Leftovers, Again?\"  <!-- not a comment --> & 80+ recipes.]]></summary>\n    <tags/>\n    <subtitle></subtitle>\n  </book>\n\n  <receipt xml:space=\"preserve\">\nItem              Qty    Price\nThe Quiet Harbor    2    37.00\n  </receipt>\n\n  <separator> </separator>\n  <query filter=\"price &lt; 30 &amp;&amp; stock &gt; 0\"\n         label=\"Line one&#10;Line two\"/>\n</catalog>"
];

$s = '<!DOCTYPE html>';
$s .= '<html dir="ltr">';
$s .= '<head>';
$s .= '<meta charset="utf-8">';
$s .= '<meta content="width=device-width" name="viewport">';
$s .= '<title>';
$s .= 'Minify ' . strtoupper($x);
$s .= '</title>';
$s .= '<style>';
$s .= 'button,input,select,textarea{font:inherit}button,input[type=checkbox],input[type=radio],label,select{cursor:pointer}.c-s,.c-t{opacity:.5;position:relative}.c-s::before{bottom:0;content:\'·\';left:0;position:absolute;right:0;text-align:center;top:0}.c-t::before{bottom:0;content:\'→\';left:0;position:absolute;right:0;text-align:center;top:0}';
$s .= '</style>';
$s .= '</head>';
$s .= '<body style="margin:0;padding:1em;">';

$s .= '<form method="post">';

if ($alert = $_SESSION['alert'] ?? "") {
    $s .= '<p role="alert" style="color:#f00;margin:0 0 1em;">';
    $s .= $alert;
    $s .= '</p>';
}

$s .= '<div role="group" style="display:flex;flex-wrap:wrap;gap:1em;min-width:0;">';

$s .= '<textarea name="content" placeholder="' . htmlspecialchars($values[$x] ?? "") . '" spellcheck="false" style="background:#ffc;border:1px solid rgb(0 0 0/.25);box-sizing:border-box;color:#000;flex:1 1 500px;font:normal normal 100%/1.25 monospace;margin:0;min-height:500px;outline:0;padding:.5em;resize:vertical;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">' . htmlspecialchars($_SESSION['r'][0] ?? $values[$x] ?? "") . '</textarea>';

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

$s .= '<p style="display:flex;flex-wrap:wrap;gap:.25em;">';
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

$s .= '<input name="token" type="hidden" value="' . ($_SESSION['token-' . md5(__FILE__)] = bin2hex(random_bytes(16))) . '">';

$s .= '</form>';

$s .= '</body>';
$s .= '</html>';

unset($_SESSION['alert'], $_SESSION['r'], $_SESSION['t']);

echo $s;