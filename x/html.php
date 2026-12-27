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
    function a(string $s) {
        $a = xml\a($s, );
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
    function s(array $a, $bool = 0, $strict = 1, $void = 0) {
        return xml\s($a, $bool, $strict, $void);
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