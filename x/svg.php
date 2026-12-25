<?php

namespace {
    foreach (['css', 'js', 'xml'] as $x) {
        if (!function_exists("x\\minify\\x\\" . $x)) {
            require __DIR__ . DIRECTORY_SEPARATOR . $x . '.php';
        }
    }
}

namespace x\minify\x {
    function svg(?string $value): ?string {
        return svg\s(svg\a($value ?? ""));
    }
}

namespace x\minify\x\svg {
    use x\minify\x\{function css, function js, xml};
    const a1 = [
        'alignment-baseline' => 1,
        'baseline-shift' => 'px',
        'clip-path' => 1,
        'clip-rule' => 1,
        'color' => 1,
        'color-interpolation' => 1,
        'color-interpolation-filters' => 1,
        'cursor' => 1,
        'cx' => 'px',
        'cy' => 'px',
        'display' => 1,
        'dominant-baseline' => 1,
        'dx' => 'px',
        'dy' => 'px',
        'fill' => 1,
        'fill-opacity' => 1,
        'fill-rule' => 1,
        'filter' => 1,
        'flood-color' => 1,
        'flood-opacity' => 1,
        'font-family' => 1,
        'font-size' => 'px',
        'font-size-adjust' => 1,
        'font-stretch' => 1,
        'font-style' => 1,
        'font-variant' => 1,
        'font-weight' => 1,
        'fr' => 'px',
        'fx' => 'px',
        'fy' => 'px',
        'gradientTransform' => 1,
        'height' => 'px',
        'image-rendering' => 1,
        'letter-spacing' => 'px',
        'lighting-color' => 1,
        'marker-end' => 1,
        'marker-mid' => 1,
        'marker-start' => 1,
        'markerHeight' => 'px',
        'markerWidth' => 'px',
        'mask' => 1,
        'opacity' => 1,
        'overflow' => 1,
        'paint-order' => 1,
        'patternTransform' => 1,
        'pointer-events' => 1,
        'r' => 'px',
        'refX' => 'px',
        'refY' => 'px',
        'rx' => 'px',
        'ry' => 'px',
        'shape-rendering' => 1,
        'startOffset' => 'px',
        'stop-color' => 1,
        'stop-opacity' => 1,
        'stroke' => 1,
        'stroke-dasharray' => 'px',
        'stroke-dashoffset' => 'px',
        'stroke-linecap' => 1,
        'stroke-linejoin' => 1,
        'stroke-miterlimit' => 1,
        'stroke-opacity' => 1,
        'stroke-width' => 'px',
        'text-anchor' => 1,
        'text-decoration' => 1,
        'text-rendering' => 1,
        'textLength' => 'px',
        'transform' => 1,
        'transform-origin' => 1,
        'vector-effect' => 1,
        'visibility' => 1,
        'width' => 'px',
        'word-spacing' => 'px',
        'x' => 'px',
        'x1' => 'px',
        'x2' => 'px',
        'y' => 'px',
        'y1' => 'px',
        'y2' => 'px',
    ];
    function a(string $s) {
        $a = xml\a($s);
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
                    if ($kkk = a1[$kk = \strtolower($kk)] ?? 0) {
                        if ("" !== ($vvv = \substr(k\style($kk . ':' . ($q ? \substr($vv, 1, -1) : $vv)), \strlen($kk) + 1))) {
                            if (\is_string($kkk) && $kkk === \substr($vvv, $u = -\strlen($kkk))) {
                                $vvv = \substr($vvv, 0, $u);
                            }
                            $s .= $q . \htmlspecialchars($vvv, \ENT_HTML5 | \ENT_QUOTES, 'UTF-8', false) . $q;
                            continue;
                        }
                    }
                    if (\is_callable($f = __NAMESPACE__ . "\\k\\" . \strtr($kk, '-', '_')) && "" !== ($vvv = $f($q ? \substr($vv, 1, -1) : $vv, $t[0]))) {
                        $s .= $q . \htmlspecialchars($vvv, \ENT_HTML5 | \ENT_QUOTES, 'UTF-8', false) . $q;
                        continue;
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
        return $a;
    }
    function s(array $a, $bool = 0, $strict = 0, $void = 1) {
        return xml\s($a, $bool, $strict, $void);
    }
}

namespace x\minify\x\svg\k {
    use x\minify\x\{function css};
    function d(string $s, $n = 0) {
        return 'path' === $n ? \trim(\preg_replace('/\s+/', ' ', $s)) : $s;
    }
    function media(string $s) {
        return \substr(style('@x ' . $s . '{}'), 3, -2);
    }
    function style(string $s) {
        return \substr(css('x{' . \htmlspecialchars_decode($s) . '}') ?? "", 2, -1);
    }
}