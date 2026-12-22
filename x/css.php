<?php

namespace x\minify\x {
    function css(?string $value): ?string {
        return css\s(css\a($value ?? ""));
    }
}

namespace x\minify\x\css {
    const c0 = "\0";
    const c1 = " \f\n\r\t\v";
    const c2 = "'" . '"';
    const c3 = "\\";
    const c4 = c1 . c2 . '(),/:;[]{}';
    function a(string $s) {
        $r = [];
        $i = 0;
        $limit = \strlen($s);
        // Cached result of the forward scan: position and kind of the first `{`, `;` or `}`
        $tPos = -1;
        $tChr = '';
        // Is the `:` at/after $p part of a declaration (first terminator is not `{`)?
        $isDecl = static function (int $p) use ($s, $limit, &$tPos, &$tChr): bool {
            // Any position up to the cached terminator has the same first terminator
            if ($p <= $tPos) {
                return '{' !== $tChr;
            }
            while ($p < $limit) {
                $p += \strcspn($s, '{;}/' . c2 . c3, $p);
                if ($p >= $limit) {
                    break;
                }
                $c = $s[$p];
                if (c3 === $c) { // escape
                    $p += 2;
                    continue;
                }
                if ('/' === $c) {
                    if ('*' === ($s[$p + 1] ?? 0)) { // comment
                        $p = false === ($at = \strpos($s, '*/', $p + 2)) ? $limit : $at + 2;
                    } else {
                        ++$p;
                    }
                    continue;
                }
                if (false !== \strpos(c2, $c)) { // string
                    $q = $p + 1;
                    while ($q < $limit) {
                        $q += \strcspn($s, c3 . $c, $q);
                        if ($c === ($s[$q] ?? 0)) {
                            break;
                        }
                        $q += 2;
                    }
                    $p = $q + 1;
                    continue;
                }
                $tPos = $p;
                $tChr = $c;
                return '{' !== $c;
            }
            // No terminator at all (e.g. a bare `style=""` value): treat as declaration
            $tPos = $limit;
            $tChr = '';
            return true;
        };
        while ($i < $limit) {
            $i += \strspn($s, c1, $i);
            if ($i >= $limit) {
                break;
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
            // Always a token of its own
            if (false !== \strpos('+,;<>{}~', $c)) {
                $r[] = $c;
                ++$i;
                continue;
            }
            if (':' === $c && $isDecl($i)) {
                $r[] = $c;
                ++$i;
                continue;
            }
            // Consume any token or combination of token(s) until it reaches a character listed in `c4`. This tokenizer
            // does not care about proper CSS syntax tokenization. For example, having an input already condensed like
            // `asdf+asdf(asdf):asdf{asdf:asdf;}` would result in `['asdf+asdf(', 'asdf', '):asdf', '{', …]` instead of
            // `['asdf', '+', 'asdf', '(', 'asdf', ')', ':asdf', '{', …]` as you might expect. This is done for
            // efficiency and to easily determine if a selector prefix, such as `:` or `[`, was preceded by white-space
            // in the original input. If so, it will be tokenized as a separate item. Else, it will be concatenated with
            // the previously tokenized item. This ensures that a space will be added only before a token that starts
            // with a `:` or `[`, because `asdf:asdf` is not the same as `asdf :asdf`.
            $start = $i;
            $i += \strspn($s, ')]', $i);
            while ($i < $limit) {
                $c = $s[$i];
                if (':' === $c) {
                    // Declaration colon ends the current word; the outer loop emits it
                    if ($i > $start && $isDecl($i)) {
                        break;
                    }
                    // Pseudo selector colon stays part of the word
                    ++$i;
                    continue;
                }
                // `/` is a word character unless it starts a comment
                if ('/' === $c) {
                    if ('*' === ($s[$i + 1] ?? 0)) {
                        break;
                    }
                    ++$i;
                    continue;
                }
                if (false !== \strpos(c1 . c2 . '()+,:;<>[]{}~', $c)) {
                    break;
                }
                $i += \strcspn($s, c1 . c2 . '()+,:;<>[]{}~' . '/', $i);
            }
            if (false !== \strpos('([', $s[$i] ?? c0)) {
                ++$i;
            }
            $r[] = \substr($s, $start, $i - $start);
        }
        return $r;
    }
    function a2(string $s) {
        $r = [];
        $i = 0;
        $limit = \strlen($s);
        while ($i < $limit) {
            $c = $s[$i += \strspn($s, c1, $i)];
            if ($at = \strcspn($s, c4, $i)) {
                $c = \substr($s, $i, $at);
                $i += $at;
            } else {
                $c = $s[$i++];
            }
            if (':' === $c) {
                // TODO: Check if this is a declaration or selector
                if ($at = \strcspn($s, \strtr(c4, [':' => ""]), $i)) {
                    $c .= \substr($s, $i, $at);
                    $i += $at;
                }
            } else if (':' === ($s[$i] ?? 0) && false === \strpos(c1, $s[$i + 1] ?? c0)) {
                if ($at = \strcspn($s, \strtr(c4, [':' => ""]), $i + 1)) {
                    $c .= \substr($s, $i, ++$at);
                    $i += $at;
                }
            }
            // `asdf(`
            // `asdf[`
            if (false !== \strpos('([', $s[$i] ?? c0)) {
                $c .= $s[$i++];
            }
            // `)asdf`
            // `]asdf`
            if (false !== \strpos(')]', $c[0] ?? c0)) {
                if ($at = \strcspn($s, c1, $i)) {
                    $c .= \substr($s, $i, $at);
                    $i += $at;
                }
            }
            $r[] = $c;
        }
        return $r;
    }
    function n2t(array $a, int $k, int &$at = 0) {
        $r = $a[++$k] ?? 0;
        while (\is_array($r) && 0 === $r[0]) {
            $r = $a[++$k] ?? 0;
        }
        $at = $k;
        return $r;
    }
    function p2v(array $a, int $k, int &$at = 0) {
        $r = $a[--$k] ?? 0;
        while (\is_array($r) && 0 === $r[0]) {
            $r = $a[--$k] ?? 0;
        }
        $at = $k;
        return $r;
    }
    function s(array $a) {
        if (!$a) {
            return null;
        }
        $calc = $d = $query = $value = 0;
        $s = "";
        foreach ($a as $k => $v) {
            if (\is_array($v)) {
                if (0 === $v[0]) {
                    if (false === \strpos('!*', $v[1][2] ?? c0) && false === \strpos($v[1], '@cc_on') && false === \strpos($v[1], '@license')) {
                        continue;
                    }
                    $c = '/*' . \strtr(\substr($v[1], 3), ["\r\n" => "\n", "\r" => "\n"]);
                    if (false === \strpos($c, "\n")) {
                        $at = '*/' === \substr($c, -2);
                        if ("" !== ($c = \trim(\substr($c, 2, $at ? -2 : null)))) {
                            $s .= '/*' . $c . ($at ? '*/' : "");
                        }
                    } else {
                        $s .= $c;
                    }
                    continue;
                }
                if (2 === $v[0]) {
                    if ($s && '=' === $s[-1]) {
                        $q = 0;
                        $w = v($v[1]);
                        // <https://mothereff.in/unquoted-attributes>
                        if ("" === $w || '-' === $w || 0 === \strpos($w, '--') || '-' === $w[0] && \strspn($w, '0123456789', 1) || \strspn($w, '0123456789')) {
                            $q = 1;
                        } else if (\strcspn($w, c3 . c4) !== \strlen($w)) {
                            $q = 1;
                        } else if (\preg_match('~^[-_\x{00a0}-\x{10ffff}]+$~u', $w)) {
                            $q = 0;
                        }
                        if (!$q) {
                            $s .= $w;
                            continue;
                        }
                    }
                }
                $s .= $v[1];
                continue;
            }
            if (':' === $v) {
                $value = 1;
            } else if (';' === $v) {
                $value = 0;
            } else if ('@' === $v[0]) {
                $query = 1;
            }
            if (')' === $v) {
                $s = \rtrim($s, ',');
            } else if ('}' === $v) {
                $s = \rtrim($s, ';');
            }
            if ($calc || ('(' === $v[-1] && 'calc(' === \substr($v, -5))) {
                if (\strcspn($v, '()') !== \strlen($v)) {
                    $calc = \max(0, $calc + \substr_count($v, '(') - \substr_count($v, ')'));
                }
            }
            // <https://www.w3.org/TR/css-values-4#calc-syntax>
            if ($calc && false !== \strpos('*+-/', $v)) {
                $s .= ('+' === $v || '-' === $v ? ' ' . $v . ' ' : $v);
                continue;
            }
            // `!important`
            if ('!' === $v[0]) {
                $s .= $v;
                continue;
            }
            if (false !== \strpos(')]+,/:;<=>{}~', $v)) {
                if (';' === $v) {
                    $calc = 0;
                } else if ('{' === $v) {
                    $calc = $query = $value = 0;
                    ++$d;
                } else if ('}' === $v) {
                    $calc = $query = $value = 0;
                    --$d;
                }
                $s .= $v;
                continue;
            }
            if (false !== \strpos(')]', $v[0])) {
                $s .= $v;
                continue;
            }
            if ("" !== $s) {
                // <https://www.w3.org/TR/selectors-4#attribute-selectors>
                if (false !== \strpos('$*^|~', $v[0]) && '=' === ($v[1] ?? 0)) {
                    $s .= $v;
                    continue;
                }
                // `@asdf (asdf: asdf) asdf (` → `@asdf (asdf:asdf)asdf (`
                // `asdf: asdf(asdf) asdf` → `asdf:asdf(asdf)asdf`
                if (($query || $value) && ')' === $s[-1] && !$calc) {
                    $s .= $v;
                    continue;
                }
                if (false !== \strpos(c2 . '([+,/:;<=>{}~', $s[-1])) {
                    $s .= $v;
                    continue;
                }
                if ($calc && false !== \strpos('*/', $s[-1])) {
                    $s .= $v;
                    continue;
                }
                if (' ' !== $s[-1]) {
                    $s .= ' ';
                }
            }
            $s .= $v;
        }
        return $s;
    }
    function v(string $s) {
        if (\strlen($s) > 1 && ("'" === $s[0] && "'" === $s[-1] || '"' === $s[0] && '"' === $s[-1])) {
            return \substr($s, 1, -1);
        }
        return $s;
    }
}