PHP Minify
==========

![css.php] ![html.php] ![js.php] ![json.php] ![php.php] ![svg.php] ![xml.php]

 [css.php]: https://img.shields.io/github/size/taufik-nurrohman/minify/x/css.php?branch=main&color=%234f5d95&label=css.php&labelColor=%231f2328&style=flat-square
 [html.php]: https://img.shields.io/github/size/taufik-nurrohman/minify/x/html.php?branch=main&color=%234f5d95&label=html.php&labelColor=%231f2328&style=flat-square
 [js.php]: https://img.shields.io/github/size/taufik-nurrohman/minify/x/js.php?branch=main&color=%234f5d95&label=js.php&labelColor=%231f2328&style=flat-square
 [json.php]: https://img.shields.io/github/size/taufik-nurrohman/minify/x/json.php?branch=main&color=%234f5d95&label=json.php&labelColor=%231f2328&style=flat-square
 [php.php]: https://img.shields.io/github/size/taufik-nurrohman/minify/x/php.php?branch=main&color=%234f5d95&label=php.php&labelColor=%231f2328&style=flat-square
 [svg.php]: https://img.shields.io/github/size/taufik-nurrohman/minify/x/svg.php?branch=main&color=%234f5d95&label=svg.php&labelColor=%231f2328&style=flat-square
 [xml.php]: https://img.shields.io/github/size/taufik-nurrohman/minify/x/xml.php?branch=main&color=%234f5d95&label=xml.php&labelColor=%231f2328&style=flat-square

Motivation
----------

This project was started as a [gist][gist/minify], which now has more stars than [the copy of it][mecha-cms/x.minify],
that was actually made to abandon the gist. It was inspired by [a code snippet][ideone], that will probably get lost in
the future, so I decided to make [a copy of it][gist/ideone].

I once got an e-mail from someone who wanted to use some parts of [my extension’s code][mecha-cms/x.minify], for him to
use in a proprietary application, hoped not to be bound by [the GPL restrictions][article/gpl]. It was not possible
legally at first, due to the nature that an extension will always be a part of its core application. And its core
application, in this case, were using the GPL license from the start. And so, its extensions have to be licensed under
the GPL license too.

I then decided to completely re-write this project under the MIT license because I no longer view this implementation as
a “complex thing” that it takes a lot of effort to program it. I also want to make my implementation generally available
to a wide range of people (including those who develop proprietary applications), so it will be easier for me to get
financial support from them.

 [article/gpl]: https://mecha-cms.com/article/general-public-license
 [gist/ideone]: https://gist.github.com/taufik-nurrohman/db723da29e69065a1130
 [gist/minify]: https://gist.github.com/taufik-nurrohman/d7b310dea3b33e4732c0/804ae266c30664e7dcdf1d7d544628f7790bdad8
 [ideone]: https://ideone.com/Q5USEF
 [mecha-cms/x.minify]: https://github.com/mecha-cms/x.minify

Usage
-----

This converter can be installed using [Composer](https://packagist.org/packages/taufik-nurrohman/minify), but it doesn’t
need any other dependencies and just uses Composer’s ability to automatically include files. Those of you who don’t use
Composer should be able to include the `x.php` file directly into your application without any problems.

### Using Composer

From the command line interface, navigate to your project folder then run this command:

~~~ sh
composer require taufik-nurrohman/minify
~~~

Require the generated auto-loader file in your application:

~~~ php
<?php

use function x\minify\x\css as minify_css;
use function x\minify\x\html as minify_html;
use function x\minify\x\js as minify_js;
use function x\minify\x\json as minify_json;
use function x\minify\x\php as minify_php;
use function x\minify\x\svg as minify_svg;
use function x\minify\x\xml as minify_xml;

require 'vendor/autoload.php';

echo minify_css('asdf { asdf: 0px; } asdf { /* asdf */ }'); // Returns `'asdf{asdf:0}'`
~~~

### Using File

Require the `x.php` file in your application:

~~~ php
<?php

use function x\minify\x\css as minify_css;
use function x\minify\x\html as minify_html;
use function x\minify\x\js as minify_js;
use function x\minify\x\json as minify_json;
use function x\minify\x\php as minify_php;
use function x\minify\x\svg as minify_svg;
use function x\minify\x\xml as minify_xml;

require 'x.php';

echo minify_css('asdf { asdf: 0px; } asdf { /* asdf */ }'); // Returns `'asdf{asdf:0}'`
~~~

Notes
-----

This converter focuses only on white-space removal. Other optimizations are considered as a bonus. It can’t read your
code and only does generic tokenization, like grouping comments and strings into a single token. It won’t fix your code,
like adding an optional semi-colon at the end of a line because it was followed by a line-break (the semi-colon was
optional in that situation). Your JavaScript code will probably break after the minification, because the required
line-break is now gone:

~~~ js
// Before
a()
b()
c()

// After
a()b()c()
~~~

I still don’t quite understand why this way of writing JavaScript has become so popular these days. Someone who
initiated [this coding style][standard/standard] is probably into [Python][python], but he/she doesn’t want to admit it.

 [python]: https://github.com/python
 [standard/standard]: https://github.com/standard/standard

This CSS code is not valid because a space is required after the `and` token, and the CSS compressor will not insert a
space after it, even when it is possible to do so:

~~~ css
/* Before */
@media (min-width: 1280px) and(max-width: 1919px) {
  color: #f00;
}

/* After */
@media (min-width:1280px)and(max-width:1919px){color:red}
~~~

The idea is that **you are responsible for the code that you are going to compress**. If the original code works well,
it will likely work just as well after the compression. If it doesn’t, please [submit an issue!][issues/new]

 [issues/new]: https://github.com/taufik-nurrohman/minify/issues/new

Tests
-----

Clone this repository into the root of your web server that supports PHP and then you can open the `tools/test/x.php`
file with your browser to see the result and the performance of this converter in various cases.

Tweaks
------

### Globally Reusable Functions

You can use this method to shorten function names globally:

~~~ php
<?php

require 'x.php';

// Or, if you are using Composer…
// require 'vendor/autoload.php';

function minify_css(...$v) {
    return x\minify\x\css(...$v);
}

function minify_html(...$v) {
    return x\minify\x\html(...$v);
}

function minify_js(...$v) {
    return x\minify\x\js(...$v);
}

function minify_json(...$v) {
    return x\minify\x\json(...$v);
}

function minify_php(...$v) {
    return x\minify\x\php(...$v);
}

function minify_svg(...$v) {
    return x\minify\x\svg(...$v);
}

function minify_xml(...$v) {
    return x\minify\x\xml(...$v);
}
~~~

License
-------

This library is licensed under the [MIT License](LICENSE). Please consider
[donating 💰](https://github.com/sponsors/taufik-nurrohman) if you benefit financially from this library.