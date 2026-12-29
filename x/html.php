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
    const t1 = [
        'address' => 1, 'article' => 1, 'aside' => 1, 'blockquote' => 1, 'body' => 1, 'caption' => 1, 'center' => 1,
        'colgroup' => 1, 'dd' => 1, 'details' => 1, 'dialog' => 1, 'dir' => 1, 'div' => 1, 'dl' => 1, 'dt' => 1,
        'fieldset' => 1, 'figcaption' => 1, 'figure' => 1, 'footer' => 1, 'form' => 1, 'frame' => 1, 'frameset' => 1,
        'h1' => 1, 'h2' => 1, 'h3' => 1, 'h4' => 1, 'h5' => 1, 'h6' => 1, 'head' => 1, 'header' => 1, 'hgroup' => 1,
        'html' => 1, 'legend' => 1, 'li' => 1, 'main' => 1, 'menu' => 1, 'menuitem' => 1, 'nav' => 1, 'noframes' => 1,
        'noscript' => 1, 'ol' => 1, 'optgroup' => 1, 'option' => 1, 'p' => 1, 'param' => 1, 'pre' => 1, 'script' => 1,
        'search' => 1, 'section' => 1, 'style' => 1, 'summary' => 1, 'table' => 1, 'tbody' => 1, 'td' => 1,
        'template' => 1, 'tfoot' => 1, 'th' => 1, 'thead' => 1, 'title' => 1, 'tr' => 1, 'ul' => 1
    ];
    // <https://html.spec.whatwg.org/multipage/syntax.html#void-elements>
    // <https://www.w3.org/TR/html401/present/graphics.html#h-15.2.2>
    const t2 = [
        'area' => 1, 'base' => 1, 'basefont' => 1, 'br' => 1, 'col' => 1, 'embed' => 1, 'hr' => 1, 'img' => 1,
        'input' => 1, 'link' => 1, 'meta' => 1, 'source' => 1, 'track' => 1, 'wbr' => 1
    ];
    // <https://html.spec.whatwg.org/multipage/syntax.html#escapable-raw-text-elements>
    // <https://html.spec.whatwg.org/multipage/syntax.html#raw-text-elements>
    const t3 = ['pre' => 1, 'script' => 1, 'style' => 1, 'textarea' => 1, 'title' => 1];
    function a(string $s) {
        $a = xml\a($s, t3);
        foreach ($a as $k => $v) {
            if (!\is_array($v)) {
                continue;
            }
            if (1 === $v[0]) {
                $t = xml\t($v[1]);
                if (isset(t2[$t[0] = \strtolower($t[0])])) {
                    $t[2] = 2;
                }
                if ($t[1]) {
                    foreach ($t[1] as $i => [&$kk, &$vv]) {
                        $kk = \strtolower($kk);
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
                        if (\is_callable($f = __NAMESPACE__ . "\\k\\_" . \strtr($kk, '-', '_'))) {
                            if ("" === ($vvv = $f($q ? \substr($vv, 1, -1) : $vv, $t[0]))) {
                                unset($t[1][$i]);
                                continue;
                            }
                            $vv = $q . \htmlspecialchars($vvv, \ENT_HTML5 | \ENT_QUOTES, 'UTF-8', false) . $q;
                            continue;
                        }
                    }
                    unset($kk, $vv);
                }
                $a[$k][1] = $t;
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
    function b($v) {
        if (!\is_array($v) || 1 !== $v[0]) {
            return;
        }
        return \is_array($v[1]) ? $v[1] : xml\t($v[1]);
    }
    function s(array $a, $bool = 0, $quote = 1, $text = 1, $void = 0) {
        if (!$a) {
            return null;
        }
        if (!$text) {
            return $a;
        }
        $r = [];
        foreach ($a as $k => $v) {
            if (\is_string($v)) {
                if ($n2t = b($a[$k + 1] ?? 0)) {
                    if (isset(t1[$o = \trim(\strtolower($n2t[0]), '/')]) || isset(t2[$o]) && !\in_array($o, ['img', 'input'], true)) {
                        $v = \rtrim($v);
                    }
                }
                if ($p2v = b($a[$k - 1] ?? 0)) {
                    if (isset(t1[$o = \trim(\strtolower($p2v[0]), '/')]) || isset(t2[$o]) && !\in_array($o, ['img', 'input'], true)) {
                        $v = \ltrim($v);
                    }
                }
                if ("" === \trim($v) && $n2t && '/' !== $n2t[0][0] && !$n2t[2] && $p2v && '/' === $p2v[0][0]) {
                    $r[] = "\x1a";
                }
            }
            $r[] = $v;
        }
        return \strtr(xml\s($r, $bool, $quote, $text, $void), ["\x1a" => ""]);
    }
}

namespace x\minify\x\html\k {
    use x\minify\x\{function css};
    function _class(string $s) {
        $a = \preg_split('/\s+/', $s, -1, \PREG_SPLIT_NO_EMPTY);
        if ($a = \array_unique($a)) {
            \sort($a);
            return \implode(' ', $a);
        }
        return "";
    }
    function _media(string $s) {
        return \substr(_style('@x ' . $s . '{x:x}'), 3, -5);
    }
    function _style(string $s) {
        return \substr(css('x{' . \htmlspecialchars_decode($s) . '}') ?? "", 2, -1);
    }
}