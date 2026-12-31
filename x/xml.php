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
    function a(string $s, array $raw = []) {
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
                $at = \strcspn($s, c1 . '&;<', $i + 1) + 1;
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
                // This tokenizer parses XML syntax loosely. It doesn’t care about the validity of the tag name, but it
                // also shouldn’t mark `<` followed by white-space, `&`, or `<` as a valid tag start. This ensures that
                // a lone `<` will not continue to find its associated `>` indefinitely, causing the text between them
                // to be treated as attribute name(s).
                if (\strspn($s, c1 . '&<', $i + 1, 1)) {
                    $r[] = $c;
                    ++$i;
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
                $r[] = [1, $c = \substr($s, $i, $at - $i)];
                $i = $at;
                if ($raw && $c && '/' !== $c[1] && '/' !== $c[-2] && isset($raw[$k = \substr($c, 1, \strcspn($c, c1 . '>', 1))])) {
                    $e = $start = \min($i, $limit);
                    $m = \strlen($k) + 2;
                    while (false !== ($e = \strpos($s, '</' . $k, $e))) {
                        $z = $e + $m;
                        if ('>' === ($s[$z += \strspn($s, c1, $z)] ?? 0)) {
                            break;
                        }
                        $e += $m;
                    }
                    if (false === $e) {
                        $e = $limit;
                    }
                    if ($e > $start) {
                        $r[] = [-1, \substr($s, $start, $e - $start)];
                    }
                    $i = $e;
                }
                continue;
            }
            if ($at = \strcspn($s, '&<', $i)) {
                $r[] = \substr($s, $i, $at);
                $i += $at;
                continue;
            }
            $r[] = $c;
            ++$i;
        }
        return $r;
    }
    function d(string $s) {
        $i = 2; // Move past `<!`
        $limit = \strlen($s) - 1; // Minus the `>`
        $r = ["", []];
        if ($at = \strcspn($s, c1 . c2 . '(),[|', $i, $limit - $i)) {
            $r[0] = \substr($s, $i, $at);
            $i += $at;
        }
        while (($i += \strspn($s, c1, $i)) < $limit) {
            $c = $s[$i];
            if (false !== \strpos(c2, $c)) {
                $at = false !== ($n = \strpos($s, $c, $i + 1)) ? \min($n + 1, $limit) : $limit;
            } else if ('[' === $c) {
                $at = $i + 1;
                $deep = 1;
                while ($deep && ($at += \strcspn($s, c2 . '<[]', $at, $limit - $at)) < $limit) {
                    $c = $s[$at];
                    if (false !== \strpos(c2, $c)) {
                        $at = false !== ($n = \strpos($s, $c, $at + 1)) ? \min($n + 1, $limit) : $limit;
                    } else if ('<' === $c && 0 === \substr_compare($s, '<!--', $at, 4)) {
                        $at = false !== ($n = \strpos($s, '-->', $at + 4)) ? \min($n + 3, $limit) : $limit;
                    } else {
                        ++$at;
                        if ('[' === $c) {
                            ++$deep;
                        } else if (']' === $c) {
                            --$deep;
                        }
                    }
                }
            } else {
                if (!$at = \strcspn($s, c1 . c2 . '(),[|', $i, $limit - $i)) {
                    ++$at;
                }
                $at += $i;
            }
            $r[1][] = \substr($s, $i, $at - $i);
            $i = $at;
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
        while (\is_array($r) && 0 === $r[0] || \is_string($r) && ' ' !== $r && \strspn($r, c1) === \strlen($r)) {
            $r = $a[++$k] ?? 0;
        }
        $at = $k;
        return $r;
    }
    function p(string $s) {
        $i = 2; /* Move past `<?` */
        $limit = \strlen($s) - 2; /* Minus the `?>` */
        $r = ["", []];
        if ($at = \strcspn($s, c1, $i, $limit - $i)) {
            $r[0] .= \substr($s, $i, $at);
            $i += $at;
        }
        while ($i < $limit) {
            $i += \strspn($s, c1, $i);
            if ($i >= $limit) {
                break;
            }
            if (!$at = \strcspn($s, c1 . c2 . '=>', $i, $limit - $i)) {
                ++$i;
                continue;
            }
            $k = \substr($s, $i, $at);
            $i += $at;
            $i += \strspn($s, c1, $i);
            if ('=' !== ($s[$i] ?? 0)) {
                $r[1][] = [$k, null]; // Attribute with no value
                continue;
            }
            ++$i; // Move past `=`
            $c = $s[$i += \strspn($s, c1, $i)];
            if (false !== \strpos(c2, $c)) {
                $at = \min(\strcspn($s, $c, $i + 1) + 2, $limit - $i);
            } else {
                // Ends at white-space
                $at = \strcspn($s, c1, $i, $limit - $i);
            }
            $r[1][] = [$k, \substr($s, $i, $at)];
            $i += $at;
        }
        return $r;
    }
    function p2v(array $a, int $k, int &$at = 0) {
        $r = $a[--$k] ?? 0;
        while (\is_array($r) && 0 === $r[0] || \is_string($r) && ' ' !== $r && \strspn($r, c1) === \strlen($r)) {
            $r = $a[--$k] ?? 0;
        }
        $at = $k;
        return $r;
    }
    function s(array $a, $block = 1, $quote = 0, $text = 1, $void = 1) {
        if (!$a) {
            return null;
        }
        $s = "";
        $w = [];
        foreach ($a as $k => $v) {
            if (\is_array($v)) {
                if (0 === $v[0]) {
                    if ('!' !== ($v[1][4] ?? 0) && false === \strpos($v[1], '@license') && false === \strpos($v[1], '@preserve')) {
                        continue;
                    }
                    $c = '<!--' . \strtr(\substr($v[1], '!' === ($v[1][4] ?? 0) ? 5 : 4), ["\r\n" => "\n", "\r" => "\n"]);
                    if (false === \strpos($c, "\n")) {
                        $at = '-->' === \substr($c, -3);
                        if ("" !== ($c = \trim(\substr($c, 4, $at ? -3 : null)))) {
                            $s .= '<!--' . $c . ($at ? '-->' : "");
                        }
                    } else {
                        $s .= $c;
                    }
                    continue;
                }
                if (1 === $v[0]) {
                    $t = \is_array($v[1]) ? $v[1] : t($v[1]);
                    // <https://www.w3.org/TR/xml#NT-ETag>
                    if ('/' === ($t[0][0] ?? 0)) {
                        \array_pop($w);
                        if ('-->' === \substr($s, -3)) {
                            $s .= '<' . $t[0] . '>';
                            continue;
                        }
                        $m = \substr($t[0], 1);
                        $s .= '<' . $t[0];
                        if ($void) {
                            if (\is_array($x = p2v($a, $k)) && 1 === $x[0] && (\is_array($x[1]) ? '/' !== $x[1][0][0] : '/' !== $x[1][1])) {
                                // `<asdf asdf="asdf"></asdf>` → `<asdf asdf="asdf"/>`
                                if ($m === ($o = \is_array($x[1]) ? $x[1] : t($x[1]))[0] && !$o[2]) {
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
                    $pre = \end($w);
                    $s .= '<' . $t[0];
                    // <https://www.w3.org/TR/xml#NT-Attribute>
                    if ($t[1]) {
                        $exist = [];
                        foreach ($t[1] as $vv) {
                            [$kk, $vv] = $vv;
                            if (isset($exist[$kk])) {
                                continue;
                            }
                            $exist[$kk] = 1;
                            $vv = (string) $vv;
                            if ($q = $vv && false !== \strpos(c2, $vv[0]) ? $vv[0] : "") {
                                $vv = \substr($vv, 1, -1);
                            }
                            // <https://www.w3.org/TR/xml#sec-white-space>
                            if ('xml:space' === $kk) {
                                if ('default' === $vv) {
                                    $pre = 0;
                                } else if ('preserve' === $vv) {
                                    $pre = 1;
                                }
                            }
                            $s .= ' ' . $kk;
                            if ("" !== $vv) {
                                $s .= '=';
                                $ss = "";
                                foreach (a($vv) as $vvv) {
                                    $ss .= \is_array($vvv) ? $vvv[1] : ('&' === $vvv[0] && ';' === $vvv[-1] ? e($vvv) : $vvv);
                                }
                                $s .= $q . $ss . $q;
                            }
                        }
                    }
                    if (!$t[2]) {
                        $w[] = $pre;
                    }
                    $s .= ($t[2] ? ($quote && $t[1] && 1 === $t[2] && false === \strpos(c2, $s[-1]) ? ' ' : "") . (1 === $t[2] ? '/' : "") : "") . '>';
                    continue;
                }
                // <https://www.w3.org/TR/xml#NT-PI>
                if (2 === $v[0]) {
                    $t = \is_array($v[1]) ? $v[1] : p($v[1]);
                    $s .= '<?' . $t[0];
                    if ($t[1]) {
                        foreach ($t[1] as $vv) {
                            [$kk, $vv] = $vv;
                            $s .= ' ' . $kk;
                            if ($vv) {
                                $s .= '=';
                                $s .= $vv;
                            }
                        }
                    }
                    $s .= '?>';
                    continue;
                }
                if (4 === $v[0]) {
                    $t = \is_array($v[1]) ? $v[1] : d($v[1]);
                    $s .= '<!' . $t[0];
                    if ($t[1]) {
                        foreach ($t[1] as $vv) {
                            if (false !== \strpos('),|', $vv) || false !== \strpos('(,|', $s[-1])) {
                                $s .= $vv;
                                continue;
                            }
                            if ('[' === $vv[0] && ']' === $vv[-1]) {
                                if ("" !== ($vv = s(a(\substr($vv, 1, -1)), $block, $quote, $text, $void))) {
                                    $s .= '[' . $vv . ']';
                                }
                                continue;
                            }
                            $s .= ' ' . $vv;
                        }
                    }
                    $s .= '>';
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
            // <https://www.w3.org/TR/xml#sec-white-space>
            if ($text && "" !== $v && !\end($w)) {
                // Assume that one space between token(s) is written intentionally, not just to tidy up the syntax
                if (' ' === $v) {
                    $s .= $v; // Keep the one space
                    continue;
                }
                $l2t = ' ' === $v[0] && !\strspn($v, c1, 1, 1); // One space to the left
                $r3t = ' ' === $v[-1] && !\strspn($v, c1, -2, 1); // One space to the right
                if (\strspn($v, c1) === \strlen($v)) {
                    if ((
                        !($x = n2t($a, $k)) || \is_array($x) && (1 !== $x[0] || (\is_array($x[1]) ? '/' !== $x[1][0][0] && ($block || !$x[1][2]) : '/' !== $x[1][1] && ($block || '/' !== $x[1][-2])))
                    ) && (
                        !($x = p2v($a, $k)) || \is_array($x) && (1 !== $x[0] || (\is_array($x[1]) ? '/' === $x[1][0][0] : '/' === $x[1][1]))
                    )) {
                        continue;
                    }
                    $v = ' ';
                } else {
                    $v = w($v); // Else, collapse all white-space(s) into one space
                }
                if (!$r3t && ' ' === $v[-1] && (!($x = n2t($a, $k)) || (\is_array($x) && (1 !== $x[0] || (\is_array($x[1]) ? '/' === $x[1][0][0] : '/' === $x[1][1]))))) {
                    $v = \substr($v, 0, -1);
                }
                if (!$l2t && "" !== $v && ' ' === $v[0] && (!($x = p2v($a, $k)) || (\is_array($x) && (1 !== $x[0] || (\is_array($x[1]) ? '/' !== $x[1][0][0] && ($block || !$x[1][2]) : '/' !== $x[1][1] && ($block || '/' !== $x[1][-2])))))) {
                    $v = \substr($v, 1);
                }
            }
            $s .= $v;
        }
        return $s;
    }
    function t(string $s) {
        $i = 1; // Move past `<`
        $limit = \strlen($s) - 1; // Minus the `>`
        $r = ["", [], 0];
        if ('/' === $s[$i]) {
            $r[0] .= $s[$i++];
        }
        if ($at = \strcspn($s, c1 . '/', $i, $limit - $i)) {
            $r[0] .= \substr($s, $i, $at);
            $i += $at;
        }
        while ($i < $limit) {
            $i += \strspn($s, c1, $i);
            if ($i >= $limit) {
                break;
            }
            $c = $s[$i];
            // A `/` not in a value
            if ('/' === $c) {
                if (++$i >= $limit) {
                    $r[2] = 1;
                    break;
                }
                continue;
            }
            if (!$at = \strcspn($s, c1 . c2 . '/=>', $i, $limit - $i)) {
                ++$i;
                continue;
            }
            $k = \substr($s, $i, $at);
            $i += $at;
            $i += \strspn($s, c1, $i);
            if ('=' !== ($s[$i] ?? 0)) {
                $r[1][] = [$k, null]; // Attribute with no value
                continue;
            }
            ++$i; // Move past `=`
            $c = $s[$i += \strspn($s, c1, $i)];
            if (false !== \strpos(c2, $c)) {
                $at = \min(\strcspn($s, $c, $i + 1) + 2, $limit - $i);
            } else {
                // Ends at white-space
                $at = \strcspn($s, c1, $i, $limit - $i);
            }
            $r[1][] = [$k, \substr($s, $i, $at)];
            $i += $at;
        }
        return $r;
    }
    function v(string $s, string $q) {
        $s = \strtr($s, ['&' => '&amp;', '<' => '&lt;', '>' => '&gt;']);
        if ('"' === $q) {
            $s = \strtr($s, ['"' => '&#34;']);
        } else if ("'" === $q) {
            $s = \strtr($s, ["'" => '&#39;']);
        }
        return $q . $s . $q;
    }
    function w(string $s) {
        $i = 0;
        $limit = \strlen($s);
        if ("" === $s || ' ' === $s || false === \strpos($s, '  ') && $limit === \strcspn($s, \substr(c1, 1))) {
            return $s;
        }
        $r = "";
        while ($i < $limit) {
            $r .= \substr($s, $i, $eat = \strcspn($s, c1, $i));
            if (($i += $eat) < $limit) {
                $r .= ' ';
                $i += \strspn($s, c1, $i);
            }
        }
        return $r;
    }
}