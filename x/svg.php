<?php

namespace {
    (static function () {
        foreach (['css', 'js', 'json', 'xml'] as $x) {
            require_once __DIR__ . '/' . $x . '.php';
        }
    })();
}

namespace x\minify\x {
    function svg(?string $value): ?string {
        return svg\s(svg\a($value ?? ""));
    }
}

namespace x\minify\x\svg {
    use x\minify\x\{function css, function js, function json, xml};
    const a1 = [
        'alignment-baseline' => 1, 'baseline-shift' => 'px', 'clip-path' => 1, 'clip-rule' => 1, 'color' => 1,
        'color-interpolation' => 1, 'color-interpolation-filters' => 1, 'cursor' => 1, 'cx' => 'px', 'cy' => 'px',
        'display' => 1, 'dominant-baseline' => 1, 'dx' => 'px', 'dy' => 'px', 'fill' => 1, 'fill-opacity' => 1,
        'fill-rule' => 1, 'filter' => 1, 'flood-color' => 1, 'flood-opacity' => 1, 'font-family' => 1,
        'font-size' => 'px', 'font-size-adjust' => 1, 'font-stretch' => 1, 'font-style' => 1, 'font-variant' => 1,
        'font-weight' => 1, 'fr' => 'px', 'fx' => 'px', 'fy' => 'px', 'gradientTransform' => 1, 'height' => 'px',
        'image-rendering' => 1, 'letter-spacing' => 'px', 'lighting-color' => 1, 'marker-end' => 1, 'marker-mid' => 1,
        'marker-start' => 1, 'markerHeight' => 'px', 'markerWidth' => 'px', 'mask' => 1, 'opacity' => 1,
        'overflow' => 1, 'paint-order' => 1, 'patternTransform' => 1, 'pointer-events' => 1, 'r' => 'px',
        'refX' => 'px', 'refY' => 'px', 'rx' => 'px', 'ry' => 'px', 'shape-rendering' => 1, 'startOffset' => 'px',
        'stop-color' => 1, 'stop-opacity' => 1, 'stroke' => 1, 'stroke-dasharray' => 'px', 'stroke-dashoffset' => 'px',
        'stroke-linecap' => 1, 'stroke-linejoin' => 1, 'stroke-miterlimit' => 1, 'stroke-opacity' => 1,
        'stroke-width' => 'px', 'text-anchor' => 1, 'text-decoration' => 1, 'text-rendering' => 1, 'textLength' => 'px',
        'transform' => 1, 'transform-origin' => 1, 'vector-effect' => 1, 'visibility' => 1, 'width' => 'px',
        'word-spacing' => 'px', 'x' => 'px', 'x1' => 'px', 'x2' => 'px', 'y' => 'px', 'y1' => 'px', 'y2' => 'px'
    ];
    const a2 = [
        'circle' => ['cx' => '0', 'cy' => '0'],
        'clipPath' => ['clipPathUnits' => 'userSpaceOnUse'],
        'ellipse' => ['cx' => '0', 'cy' => '0'],
        'filter' => ['x' => '-10%', 'y' => '-10%', 'width' => '120%', 'height' => '120%', 'filterUnits' => 'objectBoundingBox', 'primitiveUnits' => 'userSpaceOnUse'],
        'line' => ['x1' => '0', 'y1' => '0', 'x2' => '0', 'y2' => '0'],
        'linearGradient' => ['x1' => '0%', 'y1' => '0%', 'x2' => '100%', 'y2' => '0%', 'gradientUnits' => 'objectBoundingBox', 'spreadMethod' => 'pad'],
        'marker' => ['refX' => '0', 'refY' => '0', 'markerWidth' => '3', 'markerHeight' => '3', 'markerUnits' => 'strokeWidth', 'orient' => '0'],
        'mask' => ['x' => '-10%', 'y' => '-10%', 'width' => '120%', 'height' => '120%', 'maskUnits' => 'objectBoundingBox', 'maskContentUnits' => 'userSpaceOnUse'],
        'pattern' => ['x' => '0', 'y' => '0', 'patternUnits' => 'objectBoundingBox', 'patternContentUnits' => 'userSpaceOnUse'],
        'radialGradient' => ['cx' => '50%', 'cy' => '50%', 'r' => '50%', 'fr' => '0%', 'gradientUnits' => 'objectBoundingBox', 'spreadMethod' => 'pad'],
        'rect' => ['x' => '0', 'y' => '0'],
        'script' => ['type' => ["", 'application/ecmascript', 'application/javascript', 'text/ecmascript', 'text/javascript']],
        'style' => ['type' => ["", 'text/css']],
        'svg' => ['x' => '0', 'y' => '0', 'width' => '100%', 'height' => '100%', 'preserveAspectRatio' => 'xMidYMid meet']
    ];
    const x1a = "\x1a";
    function a(string $s) {
        return xml\a($s, ['metadata' => 1]);
    }
    function n(string $s) {
        $s = \strtr($s, ["\r\n" => "\n", "\r" => "\n"]);
        $i = 0;
        $limit = \strlen($s);
        $r = "";
        while ($i < $limit) {
            $eat = \strcspn($s, " \t\n", $i);
            $r .= \substr($s, $i, $eat);
            if (($i += $eat) < $limit) {
                $b = \substr_count($s, "\n", $i, $j = \strspn($s, " \t\n", $i));
                $i += $j;
                $r .= $b ? \str_repeat("\n", $b) : ' ';
            }
        }
        return $r;
    }
    function s(array $a) {
        $w = [];
        foreach ($a as $k => $v) {
            if (\is_array($v)) {
                if (1 === $v[0]) {
                    $pre = \end($w);
                    $t = xml\t($v[1]);
                    if ('/' === ($t[0][0] ?? 0)) {
                        $a[$k][1] = $t;
                        \array_pop($w);
                        continue;
                    }
                    if ($t[1]) {
                        foreach ($t[1] as $i => [&$kk, &$vv]) {
                            if (null === $vv) {
                                continue;
                            }
                            if ("" === $vv) {
                                continue;
                            }
                            $vv = (string) $vv;
                            if ($q = $vv && false !== \strpos(xml\c2, $vv[0]) ? $vv[0] : "") {
                                $vv = \substr($vv, 1, -1);
                            }
                            // <https://www.w3.org/TR/SVG/text.html#WhiteSpace>
                            if ('white-space' === $kk) {
                                $pre = 'normal' === $vv ? 0 : $vv;
                            }
                            if ($u = (a2[$t[0]][$kk] ?? 0)) {
                                if (\is_array($u) && \in_array($vv, $u, true) || $vv === $u) {
                                    unset($t[1][$i]);
                                    continue;
                                }
                            }
                            if ($u = (a1[$kk] ?? 0)) {
                                if ("" === ($vvv = \substr(k\_style($kk . ':' . \htmlspecialchars_decode($vv)), \strlen($kk) + 1))) {
                                    unset($t[1][$i]);
                                    continue;
                                }
                                if (\is_string($u) && $u === \substr($vvv, $uu = -\strlen($u))) {
                                    $vvv = \substr($vvv, 0, $uu);
                                }
                                $vv = xml\v($vvv, $q);
                                continue;
                            }
                            if (\is_callable($f = __NAMESPACE__ . "\\k\\_" . \strtr($kk, '-', '_')) && "" !== ($vvv = $f(\htmlspecialchars_decode($vv), $t[0]))) {
                                $vv = xml\v($vvv, $q);
                                continue;
                            }
                            $vv = "" !== $vv ? $q . $vv . $q : null;
                        }
                        unset($kk, $vv);
                    }
                    if (!$t[2]) {
                        $w[] = $pre;
                    }
                    $a[$k][1] = $t;
                    continue;
                }
                if (3 === $v[0] && \is_array($x = xml\p2v($a, $k)) && 1 === $x[0]) {
                    $t = \is_array($x[1]) ? $x[1] : xml\t($x[1]);
                    $v[1] = \substr($v[1], 9, -3);
                    if ('script' === $t[0]) {
                        $json = 0;
                        if ($t[1]) {
                            foreach ($t[1] as [$kk, $vv]) {
                                if ('type' === $kk) {
                                    if ($q = $vv && false !== \strpos(xml\c2, $vv[0]) ? $vv[0] : "") {
                                        $vv = \substr($vv, 1, -1);
                                    }
                                    if ('importmap' === $vv || 'speculationrules' === $vv || 'json' === \substr($vv, -4)) {
                                        $json = 1;
                                        break;
                                    }
                                }
                            }
                        }
                        $a[$k][1] = '<![CDATA[' . ($json ? json($v[1]) : js($v[1])) . ']]>';
                    } else if ('style' === $t[0]) {
                        $a[$k][1] = '<![CDATA[' . css($v[1]) . ']]>';
                    }
                }
                continue;
            }
            if ("" !== $v && ($pre = \end($w))) {
                if ('pre-line' === $pre) {
                    $a[$k] = [3, '<![CDATA[' . x1a . n($v) . x1a . ']]>'];
                } else {
                    $a[$k] = [3, '<![CDATA[' . x1a . $v . x1a . ']]>'];
                }
            }
        }
        $r = [];
        foreach ($a as $k => $v) {
            if (\is_array($v) && 1 === $v[0]) {
                // Remove `<metadata/>`
                if ('metadata' === $v[1][0] && $v[1][2]) {
                    continue;
                }
                // Remove `<metadata>…</metadata>`
                if ('/metadata' === $v[1][0] && $r && -1 === ($r[\array_key_last($r)])[0]) {
                    \array_splice($r, -2);
                    continue;
                }
                // Remove empty `<script>…</script>`
                if ('/script' === $v[1][0] && $r && \is_array($x = xml\p2v($a, $k)) && 3 === $x[0] && '<![CDATA[]]>' === $x[1]) {
                    while ($r && 1 !== $r[$z = \array_key_last($r)][0]) {
                        \array_pop($r);
                    }
                    $keep = 0;
                    foreach ($r[$z][1][1] ?? [] as [$kk, $vv]) {
                        if ('id' === $kk || 'src' === $kk) {
                            $keep = 1;
                            break;
                        }
                    }
                    $keep ? ($r[$z][1][2] = 1) : \array_pop($r);
                    continue;
                }
                // Remove empty `<style>…</style>`
                if ('/style' === $v[1][0] && $r && \is_array($x = xml\p2v($a, $k)) && 3 === $x[0] && '<![CDATA[]]>' === $x[1]) {
                    while ($r && 1 !== $r[$z = \array_key_last($r)][0]) {
                        \array_pop($r);
                    }
                    $keep = 0;
                    foreach ($r[$z][1][1] ?? [] as [$kk, $vv]) {
                        if ('id' === $kk) {
                            $keep = 1;
                            break;
                        }
                    }
                    $keep ? ($r[$z][1][2] = 1) : \array_pop($r);
                    continue;
                }
            }
            $r[] = $v;
        }
        return \is_string($r = xml\s($r)) ? \strtr($r, ['<![CDATA[' . x1a => "", x1a . ']]>' => ""]) : $r;
    }
}

namespace x\minify\x\svg\k {
    use x\minify\x\{function css, xml};
    function _class(string $s) {
        return \trim(xml\w($s));
    }
    function _d(string $s, $t = 0) {
        if ('path' !== $t) {
            return $s;
        }
        $a7s = $i = 0;
        $limit = \strlen($s);
        $m = $p2v = $r = "";
        while ($i < $limit) {
            if ($j = \strspn($s, xml\c1 . ',', $i)) {
                $i += $j;
                continue;
            }
            if (false !== \strpos('ACHLMQSTVZachlmqstvz', $c = $s[$i])) {
                $a7s = 0;
                $p2v = "";
                $r .= ($m = $s[$i++]);
                continue;
            }
            if ("" === $m || 'Z' === $m || 'z' === $m) {
                return $s; // Broken
            }
            if (('A' === $m || 'a' === $m) && (3 === $a7s % 7 || 4 === $a7s % 7)) {
                if ('0' !== $c && '1' !== $c) {
                    return $s; // Broken
                }
            } else {
                $num = '0123456789';
                $j = $i + \strspn($s, '+-', $i, 1);
                $j += \strspn($s, $num, $j);
                if ('.' === ($s[$j] ?? 0)) {
                    ++$j;
                    $j += \strspn($s, $num, $j);
                }
                if ('E' === ($s[$j] ?? 0) || 'e' === ($s[$j] ?? 0)) {
                    $j += 2; // `E` or `e` plus a sign or first digit
                    $j += \strspn($s, $num, $j);
                }
                $c = \substr($s, $i, $j - $i);
            }
            if ("" === $c) {
                return $s; // Broken
            }
            $w = "" !== $p2v && '+' !== $c[0] && '-' !== $c[0] && !('.' === $c[0] && false !== \strpos($p2v, '.')) ? ' ' : "";
            $r .= $w . $c;
            $i += \strlen($c);
            $p2v = $c;
            ++$a7s;
        }
        return $r;
    }
    function _media(string $s) {
        return \substr(_style('@x ' . $s . '{x:x}'), 3, -5);
    }
    function _style(string $s) {
        return \substr(css('x{' . $s . '}') ?? "", 2, -1);
    }
}