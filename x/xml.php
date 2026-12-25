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
            if ('&' === $c) {
                $at = \strcspn($s, c1 . ';&', $i + 1) + 1;
                if (';' === $s[$at + $i]) {
                    ++$at;
                }
                $r[] = \substr($s, $i, $at);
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
                    // <https://www.w3.org/TR/xml#NT-conditionalSect>
                    $at = $i + 2;
                    $deep = 0;
                    while (($at += \strcspn($s, c2 . '<>[]', $at)) < $limit) {
                        if (false !== \strpos(c2, $c = $s[$at])) {
                            $at = false === ($n = \strpos($s, $c, $at + 1)) ? $limit : $n + 1;
                        } else if ('<' === $c && 0 === \substr_compare($s, '<!--', $at, 4)) {
                            $at = false === ($n = \strpos($s, '-->', $at + 4)) ? $limit : $n + 3;
                        } else {
                            ++$at;
                            if ('[' === $c) {
                                ++$deep;
                            } else if (']' === $c) {
                                --$deep;
                            } else if ('>' === $c && $deep <= 0) {
                                break;
                            }
                        }
                    }
                    $r[] = [4, \substr($s, $i, $at - $i)];
                    $i = $at;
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
                    if ('>' === $c) {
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
    function d(string $s, array $lot) {
        $limit = \strlen($s);
        $r = \substr($s, 0, $i = 0 === \strpos($s, '<![') ? 3 : 0);
        $w = 0;
        while ($i < $limit) {
            if ($at = \strspn($s, c1, $i)) {
                $i += $at;
                $w = 1;
                continue;
            }
            $c = $s[$i];
            if ($w && false === \strpos('(,[|', $r[-1]) && false === \strpos('),>[|', $c)) {
                $r .= ' ';
            }
            $w = 0;
            if (false !== \strpos(c2, $c)) {
                $at = false === ($n = \strpos($s, $c, $i + 1)) ? $limit : $n + 1;
                $r .= \substr($s, $i, $at - $i);
                $i = $at;
                continue;
            }
            if ('[' === $c) {
                $at = $i + 1;
                $deep = 1;
                while ($deep && ($at += \strcspn($s, c2 . '<[]', $at)) < $limit) {
                    if (false !== \strpos(c2, $cc = $s[$at])) {
                        $at = false === ($n = \strpos($s, $q, $at + 1)) ? $limit : $n + 1;
                    } else if ('<' === $cc && 0 === \substr_compare($s, '<!--', $at, 4)) {
                        $at = false === ($n = \strpos($s, '-->', $at + 4)) ? $limit : $n + 3;
                    } else {
                        ++$at;
                        if ('[' === $cc) {
                            ++$deep;
                        } else if (']' === $cc) {
                            --$deep;
                        }
                    }
                }
                if ($deep) {
                    return $r . \substr($s, $i); // Broken
                }
                $r .= '[' . s(a(\substr($s, $i + 1, $at - $i - 2)), ...$lot) . ']';
                $i = $at;
                continue;
            }
            $r .= $c;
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
        $max = $b[0] < 0x80 ? 1 : ($b[0] < 0xe0 ? 2 : ($b[0] < 0xf0 ? 3 : 4));
        if ($n !== $max) {
            return $s; // 2+ code point(s)
        }
        $k = $n === 1 ? $b[0] : $b[0] & (0x7f >> $n);
        for ($i = 1; $i < $n; ++$i) {
            $k = ($k << 6) | ($b[$i] & 0x3f);
        }
        $dec = '&#' . $k . ';';
        $hex = '&#x' . \dechex($k) . ';';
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
    function s(array $a, $quote = 0, $bool = 0, $void = 1) {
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
                    $s .= ($t[2] ? ($quote && false === \strpos(c2, $s[-1]) ? ' ' : "") . '/' : "") . '>';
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
                if (4 === $v[0]) {
                    $s .= d($v[1], [$quote, $bool, $void]);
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
            $i += \strspn($s, c1, $i);
            if ($i >= $limit || '>' === ($c = $s[$i])) {
                break;
            }
            // A `/` not in a value
            if ('/' === $c) {
                if ('>' === ($s[++$i] ?? 0)) {
                    $r[2] = 1;
                    break;
                }
                continue;
            }
            if (!$at = \strcspn($s, c3 . '/', $i)) {
                ++$i;
                continue;
            }
            $key = \substr($s, $i, $at);
            $i += $at;
            $i += \strspn($s, c1, $i);
            if ('=' === ($s[$i] ?? 0)) {
                ++$i; // Move past `=`
                $i += \strspn($s, c1, $i);
                $c = $s[$i] ?? 0;
                if ('"' === $c || "'" === $c) {
                    $at = \strcspn($s, $c, $i + 1) + 2;
                } else {
                    // Ends at white-space or `>`, so `/` belongs to the value
                    $at = \strcspn($s, c1 . '>', $i);
                }
                $r[1][] = [$key, \substr($s, $i, $at)];
                $i += $at;
                continue;
            }
            // End of processing instruction
            if ('?' === $key && '?' === $r[0][0] && '>' === ($s[$i] ?? 0)) {
                break;
            }
            $r[1][] = [$key, null]; // Attribute with no value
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