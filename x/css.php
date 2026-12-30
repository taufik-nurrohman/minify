<?php

namespace x\minify\x {
    function css(?string $value): ?string {
        return css\s(css\a($value ?? ""));
    }
}

namespace x\minify\x\css {
    // <https://www.w3.org/TR/css-values-4#calc-syntax>
    const a1 = [
        'abs' => 1, 'acos' => 1, 'asin' => 1, 'atan' => 1, 'atan2' => 1, 'calc' => 1, 'clamp' => 1, 'cos' => 1,
        'exp' => 1, 'hypot' => 1, 'log' => 1, 'max' => 1, 'min' => 1, 'mod' => 1, 'pow' => 1, 'rem' => 1, 'round' => 1,
        'sign' => 1, 'sin' => 1, 'sqrt' => 1, 'tan' => 1
    ];
    // <https://www.w3.org/TR/css-values-3#lengths>
    const a2 = [
        'cap' => 1, 'ch' => 1, 'cm' => 1, 'cqb' => 1, 'cqh' => 1, 'cqi' => 1, 'cqmax' => 1, 'cqmin' => 1, 'cqw' => 1,
        'dvb' => 1, 'dvh' => 1, 'dvi' => 1, 'dvmax' => 1, 'dvmin' => 1, 'dvw' => 1, 'em' => 1, 'ex' => 1, 'ic' => 1,
        'in' => 1, 'lh' => 1, 'lvb' => 1, 'lvh' => 1, 'lvi' => 1, 'lvmax' => 1, 'lvmin' => 1, 'lvw' => 1, 'mm' => 1,
        'pc' => 1, 'pt' => 1, 'px' => 1, 'q' => 1, 'rcap' => 1, 'rch' => 1, 'rem' => 1, 'rex' => 1, 'ric' => 1,
        'rlh' => 1, 'svb' => 1, 'svh' => 1, 'svi' => 1, 'svmax' => 1, 'svmin' => 1, 'svw' => 1, 'vb' => 1, 'vh' => 1,
        'vi' => 1, 'vmax' => 1, 'vmin' => 1, 'vw' => 1
    ];
    const a3 = [
        '#000080' => 'navy', '#008000' => 'green', '#008080' => 'teal', '#4b0082' => 'indigo', '#800000' => 'maroon',
        '#800080' => 'purple', '#808000' => 'olive', '#808080' => 'gray', '#a0522d' => 'sienna', '#a52a2a' => 'brown',
        '#c0c0c0' => 'silver', '#cd853f' => 'peru', '#d2b48c' => 'tan', '#da70d6' => 'orchid', '#dda0dd' => 'plum',
        '#ee82ee' => 'violet', '#f00' => 'red', '#f0e68c' => 'khaki', '#f0ffff' => 'azure', '#f5deb3' => 'wheat',
        '#f5f5dc' => 'beige', '#fa8072' => 'salmon', '#faf0e6' => 'linen', '#ff6347' => 'tomato', '#ff7f50' => 'coral',
        '#ffa500' => 'orange', '#ffc0cb' => 'pink', '#ffd700' => 'gold', '#ffe4c4' => 'bisque', '#fffafa' => 'snow',
        '#fffff0' => 'ivory'
    ];
    const a4 = [
        'aliceblue' => '#f0f8ff', 'antiquewhite' => '#faebd7', 'aquamarine' => '#7fffd4', 'black' => '#000',
        'blanchedalmond' => '#ffebcd', 'blueviolet' => '#8a2be2', 'burlywood' => '#deb887', 'cadetblue' => '#5f9ea0',
        'chartreuse' => '#7fff00', 'chocolate' => '#d2691e', 'cornflowerblue' => '#6495ed', 'cornsilk' => '#fff8dc',
        'darkblue' => '#00008b', 'darkcyan' => '#008b8b', 'darkgoldenrod' => '#b8860b', 'darkgray' => '#a9a9a9',
        'darkgreen' => '#006400', 'darkgrey' => '#a9a9a9', 'darkkhaki' => '#bdb76b', 'darkmagenta' => '#8b008b',
        'darkolivegreen' => '#556b2f', 'darkorange' => '#ff8c00', 'darkorchid' => '#9932cc', 'darksalmon' => '#e9967a',
        'darkseagreen' => '#8fbc8f', 'darkslateblue' => '#483d8b', 'darkslategray' => '#2f4f4f',
        'darkslategrey' => '#2f4f4f', 'darkturquoise' => '#00ced1', 'darkviolet' => '#9400d3', 'deeppink' => '#ff1493',
        'deepskyblue' => '#00bfff', 'dodgerblue' => '#1e90ff', 'firebrick' => '#b22222', 'floralwhite' => '#fffaf0',
        'forestgreen' => '#228b22', 'fuchsia' => '#f0f', 'gainsboro' => '#dcdcdc', 'ghostwhite' => '#f8f8ff',
        'goldenrod' => '#daa520', 'greenyellow' => '#adff2f', 'honeydew' => '#f0fff0', 'indianred' => '#cd5c5c',
        'lavender' => '#e6e6fa', 'lavenderblush' => '#fff0f5', 'lawngreen' => '#7cfc00', 'lemonchiffon' => '#fffacd',
        'lightblue' => '#add8e6', 'lightcoral' => '#f08080', 'lightcyan' => '#e0ffff',
        'lightgoldenrodyellow' => '#fafad2', 'lightgray' => '#d3d3d3', 'lightgreen' => '#90ee90',
        'lightgrey' => '#d3d3d3', 'lightpink' => '#ffb6c1', 'lightsalmon' => '#ffa07a', 'lightseagreen' => '#20b2aa',
        'lightskyblue' => '#87cefa', 'lightslategray' => '#789', 'lightslategrey' => '#789',
        'lightsteelblue' => '#b0c4de', 'lightyellow' => '#ffffe0', 'limegreen' => '#32cd32', 'magenta' => '#f0f',
        'mediumaquamarine' => '#66cdaa', 'mediumblue' => '#0000cd', 'mediumorchid' => '#ba55d3',
        'mediumpurple' => '#9370db', 'mediumseagreen' => '#3cb371', 'mediumslateblue' => '#7b68ee',
        'mediumspringgreen' => '#00fa9a', 'mediumturquoise' => '#48d1cc', 'mediumvioletred' => '#c71585',
        'midnightblue' => '#191970', 'mintcream' => '#f5fffa', 'mistyrose' => '#ffe4e1', 'moccasin' => '#ffe4b5',
        'navajowhite' => '#ffdead', 'olivedrab' => '#6b8e23', 'orangered' => '#ff4500', 'palegoldenrod' => '#eee8aa',
        'palegreen' => '#98fb98', 'paleturquoise' => '#afeeee', 'palevioletred' => '#db7093', 'papayawhip' => '#ffefd5',
        'peachpuff' => '#ffdab9', 'powderblue' => '#b0e0e6', 'rebeccapurple' => '#639', 'rosybrown' => '#bc8f8f',
        'royalblue' => '#4169e1', 'saddlebrown' => '#8b4513', 'sandybrown' => '#f4a460', 'seagreen' => '#2e8b57',
        'seashell' => '#fff5ee', 'slateblue' => '#6a5acd', 'slategray' => '#708090', 'slategrey' => '#708090',
        'steelblue' => '#4682b4', 'transparent' => '#0000', 'turquoise' => '#40e0d0', 'white' => '#fff',
        'whitesmoke' => '#f5f5f5', 'yellow' => '#ff0', 'yellowgreen' => '#9acd32'
    ];
    const a5 = [
        'collection' => 1, 'embedded-opentype' => 1, 'opentype' => 2, 'svg' => 1, 'truetype' => 2, 'woff' => 2,
        'woff2' => 2
    ];
    const a6 = [
        'bold' => ['font-weight' => '700'],
        'none' => [
            'background' => '0 0', 'border' => '0', 'border-bottom' => '0', 'border-left' => '0', 'border-right' => '0',
            'border-top' => '0', 'column-rule' => '0', 'mask' => '0 0', 'outline' => '0'
        ],
        'normal' => [
            'content' => 'none', 'font-stretch' => '100%', 'font-weight' => '400', 'font-width' => '100%',
            'letter-spacing' => '0', 'row-gap' => '0', 'word-spacing' => '0'
        ]
    ];
    const a7 = [
        'background-position' => 0, 'border-block-color' => 2, 'border-block-style' => 2, 'border-block-width' => 2,
        'border-bottom-left-radius' => 2, 'border-bottom-right-radius' => 2, 'border-color' => 4,
        'border-end-end-radius' => 2, 'border-end-start-radius' => 2, 'border-image-outset' => 4,
        'border-image-repeat' => 2, 'border-image-slice' => 4, 'border-image-width' => 4, 'border-inline-color' => 2,
        'border-inline-style' => 2, 'border-inline-width' => 2, 'border-radius' => 4, 'border-spacing' => 2,
        'border-start-end-radius' => 2, 'border-start-start-radius' => 2, 'border-style' => 4,
        'border-top-left-radius' => 2, 'border-top-right-radius' => 2, 'border-width' => 4, 'gap' => 2, 'inset' => 4,
        'inset-block' => 2, 'inset-inline' => 2, 'margin' => 4, 'margin-block' => 2, 'margin-inline' => 2,
        'mask-position' => 0, 'object-position' => 0, 'overflow' => 2, 'overscroll-behavior' => 2, 'padding' => 4,
        'padding-block' => 2, 'padding-inline' => 2, 'perspective-origin' => 0, 'scroll-margin' => 4,
        'scroll-margin-block' => 2, 'scroll-margin-inline' => 2, 'scroll-padding' => 4, 'scroll-padding-block' => 2,
        'scroll-padding-inline' => 2, 'transform-origin' => 0
    ];
    const c1 = " \f\n\r\t\v";
    const c2 = "'" . '"';
    const c3 = "\\";
    const c4 = ',/;{}';
    const c5 = c1 . c2 . c4 . '():[]';
    const c6 = '+<>|~';
    const c7 = "\x0\x1\x2\x3\x4\x5\x6\x7\x8\xe\xf\x10\x11\x12\x13\x14\x15\x16\x17\x18\x19\x1a\x1b\x1c\x1d\x1e\x1f\x7f";
    const c8 = '0123456789';
    function a(string $s) {
        $i = $query = 0;
        $limit = \strlen($s);
        $peek = [-1, ""];
        $r = [];
        while ($i < $limit) {
            if ($at = \strspn($s, c1, $i)) {
                $i += $at;
                continue;
            }
            $c = $s[$i];
            // <https://www.w3.org/TR/css-syntax-3#consume-comment>
            if ('/' === $c && '*' === ($s[$i + 1] ?? 0)) {
                if (false !== ($at = \strpos($s, '*/', $i + 2))) {
                    $r[] = [0, \substr($s, $i, ($at += 2) - $i)];
                    $i = $at;
                    continue;
                }
                // Broken
                $r[] = [0, \substr($s, $i)];
                break;
            }
            // <https://www.w3.org/TR/css-syntax-3#consume-string-token>
            if (false !== \strpos(c2, $c)) {
                $start = $i++;
                while ($i < $limit) {
                    if ($c === ($s[$i += \strcspn($s, c3 . $c, $i)] ?? 0)) {
                        break;
                    }
                    $i += 2;
                }
                $r[] = [2, \substr($s, $start, ++$i - $start)];
                continue;
            }
            if ('@' === $c) {
                $query = 1;
            } else if ('{' === $c) {
                $query = 0;
            }
            // Always a token of its own
            if (false !== \strpos(c4 . c6, $c)) {
                $r[] = $c;
                ++$i;
                continue;
            }
            if (':' === $c && ($query || d($peek, $s, $i, $limit))) {
                $r[] = $c;
                ++$i;
                continue;
            }
            // Consume any token or combination of token(s) until it reaches a character listed in `c5`. This tokenizer
            // does not care about proper CSS syntax rule(s). For example, having an input already condensed like
            // `x+x(x):x{x:x;}` would result in `["x+x(", "x", "):x", "{", "x", ":", "x", ";", "}"]` instead of `["x",
            // "+", "x", "(", "x", ")", ":x", "{", "x", ":", "x", ";", "}"]` as you might expect. This is done for
            // efficiency and to easily determine if a selector prefix, such as `:` or `[`, was preceded by white-space
            // in the original input. If so, it will be tokenized as a separate item. Else, it will be concatenated with
            // the previously tokenized item. This ensures that, during de-tokenization, a space will only be added
            // before a token that starts with a `:` or `[`, and after a token that ends with a `)` or `]`.
            $i += \strspn($s, ')]', $start = $i);
            while ($i < $limit) {
                $c = $s[$i];
                if (':' === $c) {
                    // The `:` of declaration ends the current chunk; the outer loop emits it
                    if ($i > $start && ($query || d($peek, $s, $i, $limit))) {
                        break;
                    }
                    // The `:` of pseudo selector stays part of the chunk
                    ++$i;
                    continue;
                }
                if (false !== \strpos(c5, $c)) {
                    break;
                }
                $i += \strcspn($s, c5, $i);
            }
            $i += \strspn($s, '([', $i);
            $r[] = \substr($s, $start, $i - $start);
        }
        return $r;
    }
    // Determine what type of stream we are currently in: a declaration or a selector. This process involves a forward
    // peek to look for the literal(s) `;`, `{`, and `}`. This process is a bit expensive, but it is currently only used
    // when the tokenizer finds a colon. Hence, this function won’t be executed often. Once the colon is correctly set
    // apart, we can be sure that a colon on its own in the token list is a separator between a property and its value
    // and not part of a pseudo-selector.
    function d(array &$peek, string $s, int $i, int $limit) {
        // Any position up to the cached terminator has the same first terminator
        if ($i <= $peek[0]) {
            return '{' !== $peek[1];
        }
        while ($i < $limit) {
            if ($at = \strcspn($s, c2 . c3 . '/;{}', $i)) {
                $i += $at;
            }
            $c = $s[$i];
            // Skip comment(s), escape(s), and string(s)
            if (c3 === $c) {
                $i += 2;
                continue;
            }
            if ('/' === $c) {
                if ('*' === ($s[$i + 1] ?? 0)) {
                    if (false === ($at = \strpos($s, '*/', $i + 2))) {
                        break;
                    }
                    $i = $at + 2;
                    continue;
                }
                ++$i;
                continue;
            }
            if (false !== \strpos(c2, $c)) {
                $eat = $i + 1;
                while ($eat < $limit) {
                    $eat += \strcspn($s, c3 . $c, $eat);
                    if ($c === ($s[$eat] ?? 0)) {
                        break;
                    }
                    $eat += 2;
                }
                $i = $eat + 1;
                continue;
            }
            $peek = [$i, $c];
            return '{' !== $c;
        }
        // No terminator at all (e.g. a bare `style="…"` value): treat as a declaration
        $peek = [$limit, ""];
        return true;
    }
    function hex(string $s) {
        $n = \strlen($s = \substr($s, 1));
        if (!\in_array($n, [3, 4, 6, 8], true)) {
            return '#' . $s;
        }
        if (4 === $n && 'f' === $s[3]) {
            $s = \substr($s, 0, 3);
        } else if (8 === $n && 'ff' === \substr($s, 6)) {
            $s = \substr($s, 0, 6);
        }
        $n = \strlen($s);
        if (6 !== $n && 8 !== $n) {
            return '#' . $s;
        }
        $r = "";
        for ($i = 0; $i < $n; $i += 2) {
            if ($s[$i] !== $s[$i + 1]) {
                return '#' . $s;
            }
            $r .= $s[$i];
        }
        return '#' . $r;
    }
    function hsl2hex(array $a) {
        $n = \count($a);
        if (3 !== $n && 4 !== $n) {
            return;
        }
        $factor = 1;
        $r = '#';
        if ('none' === ($h = \array_shift($a))) {
            $h = '0';
        }
        foreach (['deg' => 1, 'grad' => 0.9, 'rad' => 180 / \M_PI, 'turn' => 360] as $k => $v) {
            if ($k === \substr($h, $eat = -\strlen($k))) {
                $factor = $v;
                $h = \substr($h, 0, $eat);
                break;
            }
        }
        if (!\is_numeric($h)) {
            return;
        }
        $h = \fmod($h * $factor, 360);
        if ($h < 0) {
            $h += 360;
        }
        $sla = [0, 0, 1];
        foreach ($a as $k => $v) {
            if ($p = '%' === $v[-1]) {
                $v = \substr($v, 0, -1);
            } else if ('none' === $v) {
                $v = '0';
            }
            if (!\is_numeric($v)) {
                return;
            }
            $max = $p || 2 !== $k ? 100 : 1;
            $sla[$k] = \max(0, \min($v / $max, 1));
        }
        [$s, $l, $a] = $sla;
        foreach ([0, 8, 4] as $i) {
            $k = \fmod($i + ($h / 30), 12);
            $c = $l - ($s * \min($l, 1 - $l)) * \max(-1, \min($k - 3, 9 - $k, 1));
            $r .= \str_pad(\dechex((int) \round($c * 255)), 2, '0', \STR_PAD_LEFT);
        }
        if (4 === $n) {
            $r .= \str_pad(\dechex((int) \round($a * 255)), 2, '0', \STR_PAD_LEFT);
        }
        return $r;
    }
    function hwb2hex(array $a) {
        $n = \count($a);
        if (3 !== $n && 4 !== $n) {
            return;
        }
        $factor = 1;
        $r = '#';
        if ('none' === ($h = \array_shift($a))) {
            $h = '0';
        }
        foreach (['deg' => 1, 'grad' => 0.9, 'rad' => 180 / \M_PI, 'turn' => 360] as $k => $v) {
            if ($k === \substr($h, $eat = -\strlen($k))) {
                $factor = $v;
                $h = \substr($h, 0, $eat);
                break;
            }
        }
        if (!\is_numeric($h)) {
            return;
        }
        $h = \fmod($h * $factor, 360);
        if ($h < 0) {
            $h += 360;
        }
        $wba = [0, 0, 1];
        foreach ($a as $k => $v) {
            if ($p = '%' === \substr($v, -1)) {
                $v = \substr($v, 0, -1);
            } else if ('none' === $v) {
                $v = '0';
            }
            if (!\is_numeric($v)) {
                return;
            }
            $max = $p || 2 !== $k ? 100 : 1;
            $wba[$k] = \max(0, \min($v / $max, 1));
        }
        [$w, $b, $a] = $wba;
        foreach ([0, 8, 4] as $i) {
            if ($w + $b >= 1) {
                $c = $w / ($w + $b);
            } else {
                $k = \fmod($i + ($h / 30), 12);
                $c = 0.5 - 0.5 * \max(-1, \min($k - 3, 9 - $k, 1));
                $c = $c * (1 - $w - $b) + $w;
            }
            $r .= \str_pad(\dechex((int) \round($c * 255)), 2, '0', \STR_PAD_LEFT);
        }
        if (4 === $n) {
            $r .= \str_pad(\dechex((int) \round($a * 255)), 2, '0', \STR_PAD_LEFT);
        }
        return $r;
    }
    function m(string $s, int $max) {
        $m = \explode(' ', $s);
        if (\count($m) > $max) {
            return $s;
        }
        // right = left
        if (4 === \count($m) && $m[1] === $m[3]) {
            \array_pop($m);
        }
        // top = bottom
        if (3 === \count($m) && $m[0] === $m[2]) {
            \array_pop($m);
        }
        // top = right
        if (2 === \count($m) && $m[0] === $m[1]) {
            \array_pop($m);
        }
        return \implode(' ', $m);
    }
    function n(string $s, $calc) {
        $r = [""];
        if ('-' === $s[0]) {
            $r[0] = '-';
            $s = \substr($s, 1);
        }
        $r[] = \substr($s, 0, $eat = \strspn($s, c8 . '.'));
        $r[] = \substr($s, $eat);
        $r[1] = false !== \strpos($r[1], '.') ? \rtrim(\trim($r[1], '0'), '.') : \ltrim($r[1], '0');
        if ("" === $r[1]) {
            $r[0] = "";
            $r[1] = '0';
        }
        return $r[0] . $r[1] . ('0' === $r[1] && !$calc && isset(a2[$r[2]]) ? "" : $r[2]);
    }
    function n2t(array $a, int $k, int &$at = 0) {
        $r = $a[++$k] ?? 0;
        while (\is_array($r) && 0 === $r[0]) {
            $r = $a[++$k] ?? 0;
        }
        $at = $k;
        return $r;
    }
    function p(string $s, string $p) {
        if (false !== \strpos($s, '(')) { // `calc(`, `var(`, etc.
            return $s;
        }
        $m = \explode(' ', $s);
        if (\count($m) > 2) {
            return $s;
        }
        if (1 === \count($m)) {
            if ('bottom' === $m[0] || 'top' === $m[0]) {
                return $m[0];
            }
            $m[] = 'center';
        }
        [$x, $y] = $m;
        // Re-order pair(s) such as `top left` or `center left`
        if (('bottom' === $x || 'top' === $x) && ('center' === $y || 'left' === $y || 'right' === $y) || ('center' === $x && ('left' === $y || 'right' === $y))) {
            [$x, $y] = [$y, $x];
        }
        if ('0%' === ($x = ['center' => '50%', 'left' => '0', 'right' => '100%'][$x] ?? $x)) {
            $x = '0';
        }
        if ('0%' === ($y = ['bottom' => '100%', 'center' => '50%', 'top' => '0'][$y] ?? $y)) {
            $y = '0';
        }
        if ('50%' === $y) {
            return $x;
        }
        if ('50%' === $x && '0' === $y) {
            return 'top';
        }
        if ('50%' === $x && '100%' === $y) {
            return 'bottom';
        }
        return $x . ' ' . $y;
    }
    function p2v(array $a, int $k, int &$at = 0) {
        $r = $a[--$k] ?? 0;
        while (\is_array($r) && 0 === $r[0]) {
            $r = $a[--$k] ?? 0;
        }
        $at = $k;
        return $r;
    }
    function rgb2hex(array $a) {
        $n = \count($a);
        if (3 !== $n && 4 !== $n) {
            return;
        }
        $r = '#';
        foreach ($a as $k => $v) {
            if ($p = '%' === $v[-1]) {
                $v = \substr($v, 0, -1);
            } else if ('none' === $v) {
                $v = '0';
            }
            if (!\is_numeric($v)) {
                return;
            }
            $max = $p ? 100 : (3 === $k ? 1 : 255);
            $r .= \str_pad(\dechex((int) \round(\max(0, \min($v / $max, 1)) * 255)), 2, '0', \STR_PAD_LEFT);
        }
        return $r;
    }
    function s(array $a) {
        if (!$a) {
            return null;
        }
        $calc = $key = $o = $query = $start = $value = 0;
        $hsl = $hwb = $rgb = 0;
        $s = "";
        $stack = [];
        foreach ($a as $k => $v) {
            if (\is_array($v)) {
                if (0 === $v[0]) {
                    if ('!' !== ($v[1][2] ?? 0) && false === \strpos($v[1], '@license') && false === \strpos($v[1], '@preserve')) {
                        continue;
                    }
                    $btw = $o === \strlen($s);
                    $c = '/*' . \strtr(\substr($v[1], false !== \strpos('!*', $v[1][2] ?? c1) ? 3 : 2), ["\r\n" => "\n", "\r" => "\n"]);
                    if (false === \strpos($c, "\n")) {
                        $at = '*/' === \substr($c, -2);
                        if ("" !== ($c = \trim(\substr($c, 2, $at ? -2 : null)))) {
                            $s .= '/*' . $c . ($at ? '*/' : "");
                        }
                    } else {
                        $s .= $c;
                    }
                    if ($btw) {
                        $o = \strlen($s);
                    }
                    continue;
                }
                if (2 === $v[0]) {
                    if ($s && '=' === $s[-1]) {
                        $q = 0;
                        $w = v($v[1]);
                        // <https://mothereff.in/unquoted-attributes>
                        if ("" === $w || '-' === $w || 0 === \strpos($w, '--') || '-' === $w[0] && \strspn($w, c8, 1, 1) || \strspn($w, c8, 0, 1)) {
                            $q = 1;
                        } else if (\strcspn($w, c3 . c5) !== \strlen($w)) {
                            $q = 1;
                        } else if (\preg_match('/[-_\xa0-\x{10ffff}]/u', $w)) {
                            $q = 0;
                        }
                        if (!$q) {
                            $s .= $w;
                            continue;
                        }
                    }
                    // <https://drafts.csswg.org/css-fonts#font-face-src-parsing>
                    if ('format(' === p2v($a, $k)) {
                        $f = \strtolower(v($v[1]));
                        if (isset(a5[$f])) {
                            $s .= $f;
                            continue;
                        }
                        if ('-variations' === \substr($f, -11) && isset(a5[$f = \substr($f, 0, -11)])) {
                            $s .= $f . ')tech(variations';
                            continue;
                        }
                    }
                    // <https://www.w3.org/TR/css-values-3#urls>
                    if ('url(' === p2v($a, $k)) {
                        if (\strcspn($v[1], c1 . c2 . c3 . '()' . c7, 1) === \strlen($v[1]) - 2) {
                            $s .= v($v[1]);
                            continue;
                        }
                    }
                }
                $s .= $v[1];
                continue;
            }
            if ($start && false !== \strpos('!;}', $v[0])) {
                $s = \substr($s, 0, $start) . t(\substr($s, $start), $key);
                $start = 0;
            }
            if (':' === $v) {
                $value = 1;
                if (\is_string($p = p2v($a, $k)) && isset(a7[$p = \strtolower($p)])) {
                    $key = $p;
                    $start = \strlen($s) + 1;
                }
            } else if (';' === $v) {
                $value = 0;
            } else if ('@' === $v[0]) {
                $query = $v;
            }
            $o2n = false === \strpos($v, '(') ? 0 : \substr_count($v, '(');
            if ($calc) {
                $calc = \max(0, $calc + $o2n - \substr_count($v, ')'));
            } else if ($o2n && '(' === $v[-1] && isset(a1[\strtolower(\rtrim($v, '('))])) {
                $calc = $o2n;
            }
            if ('(' === $v || '(' === $v[-1]) {
                $hsl = $hwb = $rgb = 0;
            } else if (')' === $v || ')' === $v[0]) {
                $s = \rtrim($s, ',');
                if ($hsl && ($hex = hsl2hex(\explode(' ', \strtr(\substr($s, $hsl), [',' => ' ', '/' => ' ']))))) {
                    $s = \substr($s, 0, $hsl - 4) . (a3[$h = hex($hex)] ?? $h) . \substr($v, 1);
                    $hsl = 0;
                    continue;
                }
                if ($hwb && ($hex = hwb2hex(\explode(' ', \strtr(\substr($s, $hwb), ['/' => ' ']))))) {
                    $s = \substr($s, 0, $hwb - 4) . (a3[$h = hex($hex)] ?? $h) . \substr($v, 1);
                    $hwb = 0;
                    continue;
                }
                if ($rgb && ($hex = rgb2hex(\explode(' ', \strtr(\substr($s, $rgb), [',' => ' ', '/' => ' ']))))) {
                    $s = \substr($s, 0, $rgb - 4) . (a3[$h = hex($hex)] ?? $h) . \substr($v, 1);
                    $rgb = 0;
                    continue;
                }
            } else if ('}' === $v) {
                $s = \rtrim($s, ';');
            }
            // <https://www.w3.org/TR/css-values-4#calc-syntax>
            if ($calc && false !== \strpos('*+-/', $v)) {
                // “calc” function(s) require a space between the `+` and `-` operator(s)
                $s .= ('+' === $v || '-' === $v ? ' ' . $v . ' ' : $v);
                continue;
            }
            // `!important`
            if ('!' === $v[0]) {
                $s .= $v;
                continue;
            }
            // <https://www.w3.org/TR/selectors-4#attribute-selectors>
            if ('=' === $v || false !== \strpos('$*^|~', $v[0]) && '=' === ($v[1] ?? 0)) {
                $s .= $v;
                continue;
            }
            if (false !== \strpos(')]', $v[0])) {
                $s .= $v;
                continue;
            }
            if (false !== \strpos(c4 . c6 . ':', $v)) {
                if (false !== \strpos(';{}', $v)) {
                    $calc = $query = $value = 0;
                    if ('{' === $v) {
                        $stack[] = $o;
                    } else if ('}' === $v) {
                        $at = \array_pop($stack);
                        if (null !== $at && '{' === ($s[-1] ?? 0)) {
                            $h = \substr($s, $at, -1);
                            if ('@' !== $h[0] && 0 !== \strpos($h, '--')) {
                                $s = \substr($s, 0, $o = $at);
                                continue;
                            }
                        }
                    }
                    $o = \strlen($s .= $v);
                    continue;
                }
                $s .= $v;
                continue;
            }
            if ($value) {
                $at = 0;
                if (isset(a4[$c = \strtolower($v)])) {
                    $v = a4[$c];
                } else if (\in_array($c, ['hsl(', 'hsla(', 'rgb(', 'rgba('], true)) {
                    $v = \strtr($c, ['a' => ""]);
                } else if ('xyz-d65' === $c && 'color(' === p2v($a, $k)) {
                    $v = 'xyz';
                } else if ('#' === $c[0]) {
                    if (isset(a3[$v = hex($c)])) {
                        $v = a3[$v];
                    }
                // Assume a chunk that starts with a number-like as a unit value
                } else if ('-' === $c[0] && \strspn($c, c8 . '.', 1, 1) || \strspn($c, c8 . '.', 0, 1)) {
                    $v = n($c, $calc);
                // Try to minify word such as `none` to `0`
                } else if (isset(a6[$c]) && ':' === p2v($a, $k, $at) && \is_string($b = p2v($a, $at)) && isset(a6[$c][$b = \strtolower($b)])) {
                    $e = n2t($a, $k);
                    if (!$e || !\is_string($e) || false !== \strpos('!;}', $e[0])) {
                        $v = a6[$c][$b];
                    }
                }
            }
            if ("" !== $s) {
                $e = $s[-1];
                if (!(
                    // `! important`
                    // `= asdf`
                    false !== \strpos('!=', $e) ||
                    // `* asdf`, `/ asdf`
                    $calc && false !== \strpos('*/', $e) ||
                    // `@asdf (asdf: asdf) asdf (` → `@asdf (asdf:asdf)asdf (`
                    // `asdf: asdf(asdf) asdf` → `asdf:asdf(asdf)asdf`
                    !$calc && ($query || $value) && ')' === $e ||
                    false !== \strpos(c2 . c4 . c6 . '([:', $e)
                ) && ' ' !== $e) {
                    $s .= ' ';
                }
            }
            $s .= $v;
            if ($value) {
                $c = \strtolower($v);
                if ('hsl(' === $c) {
                    $hsl = \strlen($s);
                } else if ('hwb(' === $c) {
                    $hwb = \strlen($s);
                } else if ('rgb(' === $c) {
                    $rgb = \strlen($s);
                }
            }
        }
        if ($start) {
            $s = \substr($s, 0, $start) . t(\substr($s, $start), $key);
        }
        return $s;
    }
    function t(string $s, string $p) {
        $z = "";
        if (false !== ($i = \strpos($s, '!'))) {
            $z = \substr($s, $i);
            $s = \substr($s, 0, $i);
        }
        if (0 === a7[$p]) {
            if (false === \strpos($s, '(')) {
                $s = \implode(',', \array_map(function ($v) use ($p) {
                    return p($v, $p);
                }, \explode(',', $s)));
            }
            return $s . $z;
        }
        if (\strcspn($s, c2 . '(,') !== \strlen($s)) {
            return $s . $z;
        }
        if (false === \strpos($s, '/')) {
            return m($s, a7[$p]) . $z;
        }
        $a = \explode('/', $s);
        // Only `border-radius` allows a single `/`, with something on both side(s)
        if ('border-radius' !== $p || 2 !== \count($a) || "" === $a[0] || "" === $a[1]) {
            return $s . $z;
        }
        $x = m($a[0], 4);
        $y = m($a[1], 4);
        return ($x === $y ? $x : $x . '/' . $y) . $z;
    }
    function v(string $s) {
        if (\strlen($s) > 1 && ("'" === $s[0] && "'" === $s[-1] || '"' === $s[0] && '"' === $s[-1])) {
            return \substr($s, 1, -1);
        }
        return $s;
    }
}