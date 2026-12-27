<?php

namespace {
    foreach (['css', 'js', 'svg', 'xml'] as $x) {
        if (!function_exists("x\\minify\\x\\" . $x)) {
            require __DIR__ . DIRECTORY_SEPARATOR . $x . '.php';
        }
    }
}

namespace x\minify\x {
    function html(?string $value): ?string {
        return html\s(html\a($value ?? ""));
    }
}

namespace x\minify\x\html {
    use x\minify\x\{function css, function js, function svg, xml};
    const a1 = ['border' => 'px', 'height' => 'px', 'width' => 'px'];
    const a2 = ['pre' => 1, 'script' => 1, 'style' => 1, 'textarea' => 1];
    const a3 = [
        'address' => 1, 'article' => 1, 'aside' => 1, 'base' => 1, 'basefont' => 1, 'blockquote' => 1, 'body' => 1,
        'caption' => 1, 'center' => 1, 'col' => 1, 'colgroup' => 1, 'dd' => 1, 'details' => 1, 'dialog' => 1,
        'dir' => 1, 'div' => 1, 'dl' => 1, 'dt' => 1, 'fieldset' => 1, 'figcaption' => 1, 'figure' => 1, 'footer' => 1,
        'form' => 1, 'frame' => 1, 'frameset' => 1, 'h1' => 1, 'h2' => 1, 'h3' => 1, 'h4' => 1, 'h5' => 1, 'h6' => 1,
        'head' => 1, 'header' => 1, 'hgroup' => 1, 'hr' => 1, 'html' => 1, 'legend' => 1, 'li' => 1, 'link' => 1,
        'main' => 1, 'menu' => 1, 'menuitem' => 1, 'meta' => 1, 'nav' => 1, 'noframes' => 1, 'noscript' => 1, 'ol' => 1,
        'optgroup' => 1, 'option' => 1, 'p' => 1, 'param' => 1, 'pre' => 1, 'script' => 1, 'search' => 1,
        'section' => 1, 'style' => 1, 'summary' => 1, 'table' => 1, 'tbody' => 1, 'td' => 1, 'template' => 1,
        'tfoot' => 1, 'th' => 1, 'thead' => 1, 'title' => 1, 'tr' => 1, 'track' => 1, 'ul' => 1
    ];
    function a(string $s) {
        $a = xml\a($s, a2);
        foreach ($a as $k => $v) {
            if (!\is_array($v)) {
                continue;
            }
            if (1 === $v[0] && false !== \strpos($v[1], '=')) {
                $t = xml\t($v[1], a2);
                foreach ($t[1] as [$kk, &$vv]) {
                    if (null === $vv) {
                        continue;
                    }
                    if ("" === $vv) {
                        continue;
                    }
                    $q = false !== \strpos(xml\c2, $vv[0]) ? $vv[0] : "";
                    if ($u = a1[$kk = \strtolower($kk)] ?? 0) {
                        if ("" !== ($vvv = \trim($q ? \substr($vv, 1, -1) : $vv))) {
                            if (\is_string($u) && $u === \substr($vvv, $uu = -\strlen($u))) {
                                $vvv = \substr($vvv, 0, $uu);
                            }
                            $vv = $q . \htmlspecialchars($vvv, \ENT_HTML5 | \ENT_QUOTES, 'UTF-8', false) . $q;
                            continue;
                        }
                    }
                    if (\is_callable($f = __NAMESPACE__ . "\\k\\_" . \strtr($kk, '-', '_')) && "" !== ($vvv = $f($q ? \substr($vv, 1, -1) : $vv, $t[0]))) {
                        $vv = $q . \htmlspecialchars($vvv, \ENT_HTML5 | \ENT_QUOTES, 'UTF-8', false) . $q;
                        continue;
                    }
                }
                $a[$k][1] = $t;
                unset($vv);
                continue;
            }
            if (3 === $v[0] && \is_array($x = xml\p2v($a, $k)) && 1 === $x[0]) {
                $t = \is_array($x[1]) ? $x[1] : xml\t($x[1]);
                if ('script' === $t[0]) {
                    $a[$k][1] = '<![CDATA[' . js(\substr($v[1], 9, -3)) . ']]>';
                } else if ('style' === $t[0]) {
                    $a[$k][1] = '<![CDATA[' . css(\substr($v[1], 9, -3)) . ']]>';
                }
            }
        }
        return $a;
    }
    function s(array $a, $bool = 0, $quote = 0, $text = 1, $void = 1) {
        if (!$a) {
            return null;
        }
        $w = 0;
        foreach ($a as $k => &$v) {
            if (\is_array($v)) {
                $w = 0;
                if (-1 === $v[0]) {
                    // TODO
                }
                if (1 === $v[0]) {
                    $t = \is_array($v[1]) ? $v[1] : xml\t($v[1]);
                    if ('/' !== $t[0][0] && $t[1]) {
                        foreach ($t[1] as $vv) {
                            [$kk, $vv] = $vv;
                            // <https://www.w3.org/TR/SVG2/text.html#TextLayoutPreMultiline>
                            // <https://www.w3.org/TR/xml#sec-white-space>
                            if ('white-space' === $kk || 'xml:space' === $kk) {
                                $w = [$kk, $vv ? xml\v($vv) : 0];
                                break;
                            }
                        }
                    }
                }
                continue;
            }
            if ($text && "" !== ($v = xml\w($v, $w))) {
                if (' ' === $v) {

                }
                if (!$w && ' ' === $v[-1]) {
                    if (!($x = xml\n2t($a, $k)) || \is_array($x) && (1 !== $x[0] || \is_array($x[1]) && '/' !== $x[1][0][0] || '/' !== $x[1][1])) {
                        if ($x && isset(a3[\is_array($x[1]) ? $x[1][0] : \substr($x[1], 1, \strcspn($x[1], " \f\n\r\t\v>", 1))])) {
                            $v = \substr($v, 0, -1);
                        }
                    }
                }
                if (!$w && "" !== $v && ' ' === $v[0]) {
                    if (!($x = xml\p2v($a, $k)) || \is_array($x) && (1 !== $x[0] || \is_array($x[1]) && '/' === $x[1][0][0] || '/' === $x[1][1])) {
                        if ($x && isset(a3[\is_array($x[1]) ? $x[1][0] : \substr($x[1], 1, \strcspn($x[1], " \f\n\r\t\v>", 1))])) {
                            $v = \substr($v, 1);
                        }
                    }
                }
            }
        }
        return xml\s($a, $bool, $quote, $text, $void);
    }
}

namespace x\minify\x\html\k {
    use x\minify\x\{function css};
    function _class(string $s) {
        $a = \preg_split('/\s+/', $s, -1, \PREG_SPLIT_NO_EMPTY);
        return \implode(' ', \array_unique($a));
    }
    function _media(string $s) {
        return \substr(_style('@x ' . $s . '{x:x}'), 3, -5);
    }
    function _style(string $s) {
        return \substr(css('x{' . \htmlspecialchars_decode($s) . '}') ?? "", 2, -1);
    }
}