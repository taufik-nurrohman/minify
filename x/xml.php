<?php

namespace x\minify\x {
    function xml(?string $value): ?string {
        return xml\s(xml\a($value ?? ""));
    }
}

namespace x\minify\x\xml {
    const a1 = [34 => '&quot;', 38 => '&amp;', 39 => '&apos;', 60 => '&lt;', 62 => '&gt;'];
    const c1 = " \f\n\r\t\v";
    const c2 = '"' . "'";
    const c3 = c1 . c2 . '=>';
    const c4 = c1 . '/>?';
    function a(string $s) {
        $r = [];
        if ("" === $s) {
            return $r;
        }
        $i = 0;
        $limit = \strlen($s);
        while ($i < $limit) {
            $c = $s[$i];
            // <https://www.w3.org/TR/xml#NT-Reference>
            if ('&' === $c && ($at = \strcspn($s, c1 . ';&', $i + 1) + 1)) {
                $r[] = \substr($s, $i, $at += ';' === $s[$at + $i] ? 1 : 0);
                $i += $at;
                continue;
            }
            if ('<' === $c) {
                if ('!' === ($s[$i + 1] ?? 0)) {
                    // <https://www.w3.org/TR/xml#NT-Comment>
                    if (0 === \substr_compare($s, '--', $i + 2, 2)) {
                        if (false !== ($at = \strpos($s, '-->', $i + 4))) {
                            $r[] = [0, \substr($s, $i, ($at += 3) - $i)];
                            $i = $at;
                            continue;
                        }
                        // Broken
                        $r[] = [0, \substr($s, $i)];
                        break;
                    }
                    // <https://www.w3.org/TR/xml#NT-CDSect>
                    if (0 === \substr_compare($s, '[CDATA[', $i + 2, 7)) {
                        if (false !== ($at = \strpos($s, ']]>', $i + 7))) {
                            $r[] = [3, \substr($s, $i, ($at += 3) - $i)];
                            $i = $at;
                            continue;
                        }
                        // Broken
                        $r[] = [0, \substr($s, $i)];
                        break;
                    }
                    $r[] = $c;
                    ++$i;
                    continue;
                }
                // <https://www.w3.org/TR/xml#NT-PI>
                if ('?' === ($s[$i + 1] ?? 0)) {
                    $at = $i + 2;
                    while ($at < $limit) {
                        if (false !== \strpos(c2, $c = $s[$at])) {
                            $at += \strcspn($s, $c, ++$at) + 1;
                            continue;
                        }
                        if ('?' === $c && '>' === ($s[$at + 1] ?? 0)) {
                            $at += 2;
                            break;
                        }
                        ++$at;
                    }
                    $r[] = [2, \substr($s, $i, $at - $i)];
                    $i = $at;
                    continue;
                }
                // <https://www.w3.org/TR/xml/#NT-ETag>
                // <https://www.w3.org/TR/xml/#NT-EmptyElemTag>
                // <https://www.w3.org/TR/xml/#NT-STag>
                $at = $i + 1;
                while ($at < $limit) {
                    if (false !== \strpos(c2, $c = $s[$at])) {
                        $at += \strcspn($s, $c, ++$at) + 1;
                        continue;
                    }
                    if ('>' === ($s[$at] ?? 0)) {
                        ++$at;
                        break;
                    }
                    ++$at;
                }
                $r[] = [1, \substr($s, $i, $at - $i)];
                $i = $at;
                continue;
            }
            if ($at = \strcspn($s, '<&', $i)) {
                $r[] = \substr($s, $i, $at);
                $i += $at;
                continue;
            }
            $r[] = $c;
            ++$i;
        }
        return $r;
    }
    function e(string $s) {
        $c = \html_entity_decode($s, \ENT_HTML5 | \ENT_QUOTES, 'UTF-8');
        if ($c === $s) {
            return $s;
        }
        $b = \array_values(\unpack('C*', $c));
        $n = \count($b);
        $len = $b[0] < 0x80 ? 1 : ($b[0] < 0xE0 ? 2 : ($b[0] < 0xF0 ? 3 : 4));
        if ($n !== $len) {
            return $s; // 2+ code point(s)
        }
        $k = $n === 1 ? $b[0] : $b[0] & (0x7F >> $n);
        for ($i = 1; $i < $n; ++$i) {
            $k = ($k << 6) | ($b[$i] & 0x3F);
        }
        $dec = '&#' . $k . ';';
        $hex = \sprintf('&#x%X;', $k);
        $r = \strlen($dec) < \strlen($hex) ? $dec : $hex;
        if (isset(a1[$k]) && \strlen(a1[$k]) <= \strlen($r)) {
            return a1[$k];
        }
        return $r;
    }
    function n2t(array $a, int $k, int &$at = 0) {
        $r = $a[++$k] ?? 0;
        while (\is_array($r) && 0 === $r[0] || \is_string($r) && "" === \trim($r)) {
            $r = $a[++$k] ?? 0;
        }
        $at = $k;
        return $r;
    }
    function p2v(array $a, int $k, int &$at = 0) {
        $r = $a[--$k] ?? 0;
        while (\is_array($r) && 0 === $r[0] || \is_string($r) && "" === \trim($r)) {
            $r = $a[--$k] ?? 0;
        }
        $at = $k;
        return $r;
    }
    function s(array $a, $bool = 0, $void = 1) {
        if (!$a) {
            return null;
        }
        $s = "";
        $w = 0;
        foreach ($a as $k => $v) {
            if (\is_array($v)) {
                $w = 0;
                if (0 === $v[0]) {
                    continue;
                }
                if (1 === $v[0]) {
                    $t = t($v[1]);
                    // <https://www.w3.org/TR/xml#NT-ETag>
                    if ('/' === $t[0][0]) {
                        $m = \substr($t[0], 1);
                        $s .= '<' . $t[0];
                        $w = 0;
                        if (\is_array($void) && ($void[$m] ?? 0) || $void) {
                            if (\is_array($x = p2v($a, $k)) && 1 === $x[0] && '/' !== $x[1][1]) {
                                // `<asdf asdf="asdf"></asdf>` → `<asdf asdf="asdf"/>`
                                if ($m === ($o = t($x[1]))[0] && 0 === $o[2]) {
                                    $s = \substr($s, 0, -(\strlen($m) + 3)) . '/>';
                                    continue;
                                }
                            }
                        }
                        $s .= '>';
                        continue;
                    }
                    // <https://www.w3.org/TR/xml#NT-EmptyElemTag>
                    // <https://www.w3.org/TR/xml#NT-STag>
                    $s .= '<' . $t[0];
                    // <https://www.w3.org/TR/xml#NT-Attribute>
                    if ($t[1]) {
                        foreach ($t[1] as $vv) {
                            [$kk, $vv] = $vv;
                            // <https://www.w3.org/TR/SVG2/text.html#TextLayoutPreMultiline>
                            // <https://www.w3.org/TR/xml#sec-white-space>
                            if ('white-space' === $kk || 'xml:space' === $kk) {
                                $w = [$kk, $vv ? v($vv) : 0];
                            }
                            $s .= ' ' . $kk;
                            if ($vv) {
                                $s .= '=';
                                if (\is_array($bool) && ($bool[$kk] ?? 0)) {
                                    if ("" === v($vv) || $kk === v($vv)) {
                                        continue;
                                    }
                                }
                                $s .= $vv;
                            }
                        }
                    }
                    $s .= ($t[2] ? '/' : "") . '>';
                    continue;
                }
                // <https://www.w3.org/TR/xml#NT-PI>
                if (2 === $v[0]) {
                    $t = t($v[1]);
                    $s .= '<' . $t[0];
                    if ($t[1]) {
                        foreach ($t[1] as $vv) {
                            [$kk, $vv] = $vv;
                            $s .= ' ' . $kk;
                            if ($vv) {
                                $s .= '=';
                                if (\is_array($bool) && ($bool[$kk] ?? 0)) {
                                    if ("" === v($vv) || $kk === v($vv)) {
                                        continue;
                                    }
                                }
                                $s .= $vv;
                            }
                        }
                    }
                    $s .= '?>';
                    continue;
                }
                $s .= $v[1];
                continue;
            }
            // <https://www.w3.org/TR/xml#NT-Reference>
            if ($v && '&' === $v[0] && ';' === $v[-1]) {
                $s .= e($v);
                continue;
            }
            if ("" !== ($v = w($v, $w))) {
                if (' ' === $v) {
                    if (\is_string($x = p2v($a, $k)) && '&' === ($x[0] ?? 0)) {
                        $s .= $v;
                    }
                    continue;
                }
                if ("" !== $v && ' ' === $v[-1] && (!($x = n2t($a, $k)) || (\is_array($x) && (1 !== $x[0] || '/' === $x[1][1])))) {
                    $v = \substr($v, 0, -1);
                }
                if ("" !== $v && ' ' === $v[0] && (!($x = p2v($a, $k)) || (\is_array($x) && (1 !== $x[0] || '/' !== $x[1][1])))) {
                    $v = \substr($v, 1);
                }
            }
            $s .= $v;
        }
        return $s;
    }
    function t(string $s) {
        $i = 1; // Move past `<`
        $limit = \strlen($s);
        $r = ["", [], 0];
        if (false !== \strpos('/?', $s[$i])) {
            $r[0] .= $s[$i++];
        }
        if ($at = \strcspn($s, c4, $i)) {
            $r[0] .= \substr($s, $i, $at);
            $i += $at;
        }
        while ($i < $limit) {
            if ('>' === ($c = $s[$i += \strspn($s, c1, $i)])) {
                break;
            }
            if ($at = \strcspn($s, c3, $i)) {
                $key = \substr($s, $i, $at);
                $i += $at;
                if ('=' === $s[$i += \strspn($s, c1, $i)]) {
                    ++$i; // Move past `=`
                    $i += \strspn($s, c1, $i);
                    if (false !== \strpos(c2, $c = $s[$i])) {
                        $value = \substr($s, $i, $at = \strcspn($s, $c, $i + 1) + 2);
                    } else {
                        // Broken (value with no `"` or `'` wrap)
                        $value = \substr($s, $i, $at = \strcspn($s, c3, $i + 1) + 1);
                    }
                    $i += $at;
                    $r[1][] = [$key, $value];
                    continue;
                }
                // Broken (no value)
                if ($at = \strcspn($s, c4, $i)) {
                    $r[1][] = [\substr($s, $i, $at), null];
                    continue;
                }
                if ('?' === $r[0][0] && '?' === $key && '>' === $s[$i]) {
                    break;
                }
                if ('/' === $key && '>' === $s[$i += \strspn($s, c1, $i)]) {
                    $r[2] = 1;
                    break;
                }
                continue;
            }
            ++$i;
        }
        return $r;
    }
    function v(string $s) {
        if (\strlen($s) > 1 && ("'" === $s[0] && "'" === $s[-1] || '"' === $s[0] && '"' === $s[-1])) {
            return \substr($s, 1, -1);
        }
        return $s;
    }
    function w(string $s, $w = 0) {
        // <https://www.w3.org/TR/xml#sec-white-space>
        if ($w && ('white-space' === $w[0] && 'pre' === $w[1] || 'xml:space' === $w[0] && 'preserve' === $w[1])) {
            return $s;
        }
        // <https://www.w3.org/TR/SVG2text.html#WhiteSpace>
        if ($w && 'white-space' === $w[0] && 'pre-line' === $w[1]) {
            $s = \preg_replace('/^[ \t]+/m', "", $s);
            return \preg_replace('/[ \t]+/', ' ', $s);
        }
        return \preg_replace('/\s+/', ' ', $s);
    }
}