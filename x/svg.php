<?php

namespace {
    foreach (['css', 'js', 'xml'] as $x) {
        if (!function_exists("x\\minify\\x\\" . $x)) {
            require __DIR__ . DIRECTORY_SEPARATOR . $x . '.php';
        }
    }
}

namespace x\minify\x {
    use x\minify\x\{css, js, xml};
    function svg(?string $value): ?string {
        $a = xml\a($value ?? "");
        foreach ($a as $k => $v) {
            if (!\is_array($v)) {
                continue;
            }
            if (1 === $v[0] && false !== \strpos($v[1], '=')) {
                $t = xml\t($v[1]);
                $s = '<' . $t[0];
                foreach ($t[1] as $kk => $vv) {
                    [$kk, $vv] = $vv;
                    $s .= ' ' . $kk;
                    if (null === $vv) {
                        continue;
                    }
                    $s .= '=';
                    if ("" === $vv) {
                        continue;
                    }
                    $q = false !== \strpos(xml\c2, $vv[0]) ? $vv[0] : "";
                    if (\is_callable($f = __NAMESPACE__ . "\\svg\\" . \strtr($kk, '-', '_'))) {
                        if ("" !== ($vvv = $f($q ? \substr($vv, 1, -1) : $vv, $t[0]))) {
                            $s .= $q . \htmlspecialchars($vvv, \ENT_HTML5 | \ENT_QUOTES, 'UTF-8', false) . $q;
                        }
                        continue;
                    }
                    foreach (svg\a1 as $kkk => $vvv) {
                        foreach ($vvv as $kkkk) {
                            if ($kk === $kkkk && "" !== ($vvvv = svg\style($kkkk . ':' . ($q ? \substr($vv, 1, -1) : $vv)))) {
                                $s .= $q . \htmlspecialchars(\substr($vvvv, \strlen($kk) + 1), \ENT_HTML5 | \ENT_QUOTES, 'UTF-8', false) . $q;
                                continue 3;
                            }
                        }
                    }
                    $s .= $vv;
                }
                $s .= ($t[2] ? '/' : "") . '>';
                $a[$k][1] = $s;
                continue;
            }
            if (3 === $v[0] && \is_array($x = xml\p2v($a, $k)) && 1 === $x[0]) {
                $t = xml\t($x[1]);
                if ('script' === $t[0]) {
                    $a[$k][1] = '<![CDATA[' . js(\substr($v[1], 9, -3)) . ']]>';
                } else if ('style' === $t[0]) {
                    $a[$k][1] = '<![CDATA[' . css(\substr($v[1], 9, -3)) . ']]>';
                }
            }
        }
        return xml\s($a);
    }
}

namespace x\minify\x\svg {
    use function x\minify\x\css, x\minify\x\xml\w;
    const a1 = [
        ['alignment-baseline', 'clip-rule', 'color-interpolation', 'color-interpolation-filters', 'display', 'dominant-baseline', 'fill-rule', 'image-rendering', 'overflow', 'paint-order', 'pointer-events', 'shape-rendering', 'stroke-linecap', 'stroke-linejoin', 'text-anchor', 'text-decoration', 'text-rendering', 'vector-effect', 'visibility'],
        ['baseline-shift', 'cx', 'cy', 'font-size', 'height', 'letter-spacing', 'r', 'rx', 'ry', 'stroke-dasharray', 'stroke-dashoffset', 'stroke-miterlimit', 'stroke-width', 'width', 'word-spacing', 'x', 'x1', 'x2', 'y', 'y1', 'y2'],
        ['clip-path', 'cursor', 'filter', 'marker-end', 'marker-mid', 'marker-start', 'mask'],
        ['color', 'fill', 'flood-color', 'lighting-color', 'stop-color', 'stroke'],
        ['fill-opacity', 'flood-opacity', 'opacity', 'stop-opacity', 'stroke-opacity'],
        ['font-family', 'font-size-adjust', 'font-stretch', 'font-style', 'font-variant', 'font-weight'],
        ['gradientTransform', 'patternTransform', 'transform', 'transform-origin']
    ];
    function d(string $s, $n = 0) {
        return 'path' === $n ? \trim(w($s)) : $s;
    }
    function media(string $s) {
        return \substr(style('@x ' . $s . '{}'), 3, -2);
    }
    function style(string $s) {
        return \substr(css('x{' . \htmlspecialchars_decode($s) . '}') ?? "", 2, -1);
    }
}