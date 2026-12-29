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
    use x\minify\x\{function css, function js, function json, function svg, xml};
    // <https://html.spec.whatwg.org/multipage/common-microsyntaxes.html#space-separated-tokens>
    const a1 = [
        'accesskey' => 2, 'aria-controls' => 1, 'aria-describedby' => 1, 'aria-details' => 1, 'aria-flowto' => 1,
        'aria-labelledby' => 1, 'aria-owns' => 1, 'aria-relevant' => 2, 'autocomplete' => 1,
        'blocking' => ['link' => 2, 'script' => 2, 'style' => 2], 'class' => 2, 'for' => ['label' => 1, 'output' => 2],
        'headers' => 2, 'itemprop' => 2, 'itemref' => 2, 'itemtype' => 2, 'part' => 2, 'ping' => 2,
        'rel' => ['a' => 2, 'area' => 2, 'link' => 2, 'form' => 2], 'role' => 1, 'sandbox' => ['iframe' => 2],
        'sizes' => ['link' => 1]
    ];
    // This is a list of attribute(s) and their value(s) that are safe to remove entirely. It is safe to remove the
    // `type=text` attribute from an `input` element. However, it is common CSS practice to target `input[type=text]`
    // specifically to prevent a style from spilling over to `input[type=checkbox]` and `input[type=radio]` element(s).
    // Thus, it is better to keep it to avoid any potential CSS issue(s). The `type=submit` attribute on a `button` or
    // `input` element is also safe to remove. However, the attribute will be kept here for the same reason.
    const a2 = [
        'accesskey' => "", 'action' => "", 'autocomplete' => ['form' => ["", 'on']], 'class' => "",
        'colspan' => ['td' => ["", '1'], 'th' => ["", '1']], 'decoding' => ['img' => ["", 'auto']], 'dir' => "",
        'enctype' => ['form' => ["", 'application/x-www-form-urlencoded']],
        'fetchpriority' => ['img' => ["", 'auto'], 'link' => ["", 'auto'], 'script' => ["", 'auto']], 'id' => "",
        'kind' => ['track' => ['subtitles']],
        'loading' => ['audio' => ["", 'eager'], 'iframe' => ["", 'eager'], 'img' => ["", 'eager'], 'video' => ["", 'eager']],
        'media' => ['link' => ["", 'all'], 'style' => ["", 'all']], 'method' => ['form' => ["", 'get']], 'name' => "",
        'rel' => "", 'rowspan' => ['td' => ["", '1'], 'th' => ["", '1']], 'shape' => ['area' => ["", 'rect']],
        'span' => ['col' => '1', 'colgroup' => '1'], 'style' => "", 'tabindex' => "",
        'type' => ['button' => "", 'link' => ["", 'text/css'], 'script' => ["", 'application/ecmascript', 'application/javascript', 'text/ecmascript', 'text/javascript'], 'style' => ["", 'text/css']],
        'wrap' => ['textarea' => ["", 'soft']]
    ];
    // <https://html.spec.whatwg.org/multipage/common-microsyntaxes.html#boolean-attributes>
    const a3 = [
        'allowfullscreen' => ['iframe' => 1], 'alpha' => ['input' => 1], 'async' => ['script' => 1], 'autofocus' => 1,
        'autoplay' => ['audio' => 1, 'video' => 1], 'checked' => ['input' => 1],
        'controls' => ['audio' => 1, 'video' => 1], 'default' => ['track' => 1], 'defer' => ['script' => 1],
        'disabled' => ['button' => 1, 'fieldset' => 1, 'input' => 1, 'link' => 1, 'optgroup' => 1, 'option' => 1, 'select' => 1, 'textarea' => 1],
        'disablepictureinpicture' => ['video' => 1], 'disableremoteplayback' => ['audio' => 1, 'video' => 1],
        'formnovalidate' => ['button' => 1, 'input' => 1], 'hidden' => 1, 'inert' => 1, 'ismap' => ['img' => 1],
        'itemscope' => 1, 'loop' => ['audio' => 1, 'video' => 1], 'multiple' => ['input' => 1, 'select' => 1],
        'muted' => ['audio' => 1, 'video' => 1], 'nomodule' => ['script' => 1], 'novalidate' => ['form' => 1],
        'open' => ['details' => 1, 'dialog' => 1], 'playsinline' => ['video' => 1],
        'readonly' => ['input' => 1, 'textarea' => 1], 'required' => ['input' => 1, 'select' => 1, 'textarea' => 1],
        'reversed' => ['ol' => 1], 'selected' => ['option' => 1], 'shadowrootclonable' => ['template' => 1],
        'shadowrootcustomelementregistry' => ['template' => 1], 'shadowrootdelegatesfocus' => ['template' => 1],
        'shadowrootserializable' => ['template' => 1]
    ];
    // These value(s) can be shortened or removed, but the element must have the attribute to hold the default value.
    const a4 = [
        'anonymous' => ['crossorigin' => ""], 'auto' => ['popover' => "", 'preload' => ""],
        'icon shortcut' => ['rel' => 'icon'], 'none' => ['autocapitalize' => 'off'], 'on' => ['autocorrect' => ""],
        'presentation' => ['role' => 'none'], 'sentences' => ['autocapitalize' => 'on'],
        'true' => ['contenteditable' => "", 'spellcheck' => "", 'writingsuggestions' => ""],
        'yes' => ['translate' => ""]
    ];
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
    // <https://html.spec.whatwg.org/multipage/embedded-content-other.html#svg-0>
    // <https://html.spec.whatwg.org/multipage/syntax.html#escapable-raw-text-elements>
    // <https://html.spec.whatwg.org/multipage/syntax.html#raw-text-elements>
    const t3 = ['pre' => 1, 'script' => 1, 'style' => 1, 'svg' => 1, 'textarea' => 1, 'title' => 1];
    // These span-level element(s) may wrap around a portion of the text that includes white-space(s) at the start
    // and/or end of the chosen text. If either of these white-space(s) is present, do not remove it!
    const t4 = ['code' => 1, 'del' => 1, 'ins' => 1, 'kbd' => 1, 'mark' => 1, 'q' => 1, 'span' => 1, 'u' => 1];
    const x1a = "\x1a";
    function a(string $s) {
        return xml\a($s, t3);
    }
    function s(array $a, $text = 1) {
        if (!$a) {
            return null;
        }
        foreach ($a as $k => $v) {
            if (!\is_array($v) || 1 !== $v[0]) {
                continue;
            }
            $t = xml\t($v[1]);
            if (isset(t2[$t[0] = \strtolower($t[0])])) {
                $t[2] = 2;
            }
            if ($t[1]) {
                foreach ($t[1] as $i => [&$kk, &$vv]) {
                    $kk = \strtolower($kk);
                    if (null === $vv && !isset(a2[$kk])) {
                        continue;
                    }
                    $vv = (string) $vv;
                    if ($q = $vv && false !== \strpos(xml\c2, $vv[0]) ? $vv[0] : "") {
                        $vv = \substr($vv, 1, -1);
                    }
                    if (!\is_array($u = a3[$kk] ?? 0) && $u && \in_array($vv, ["", $kk], true) || ($u = $u[$t[0]] ?? 0) && \in_array($vv, ["", $kk], true)) {
                        $vv = null;
                        continue;
                    }
                    if (!\is_array($u = a2[$kk] ?? 0) && (\is_array($u) ? \in_array($vv, $u, true) : $vv === $u) || ($u = $u[$t[0]] ?? 0) && (\is_array($u) ? \in_array($vv, $u, true) : $vv === $u)) {
                        unset($t[1][$i]);
                        continue;
                    }
                    if (!\is_array($u = a1[$kk] ?? 0) && $u || ($u = $u[$t[0]] ?? 0)) {
                        $vv = \trim(xml\w($vv));
                        if (2 === $u) {
                            $vv = \explode(' ', $vv);
                            $vv = \array_unique($vv);
                            \sort($vv);
                            $vv = \implode(' ', $vv);
                        }
                        if (\is_array($u = a4[$vv] ?? 0) && \array_key_exists($kk, $u)) {
                            $vv = $u[$kk];
                        }
                        $vv = "" !== $vv ? $q . $vv . $q : null;
                        continue;
                    }
                    if (\is_array($u = a4[$vv] ?? 0) && \array_key_exists($kk, $u)) {
                        $vv = $u[$kk];
                        $vv = "" !== $vv ? $q . $vv . $q : null;
                        continue;
                    }
                    // <https://html.spec.whatwg.org/multipage/webappapis.html#events>
                    if (0 === \strpos($kk, 'on')) {
                        if ("" === ($vvv = js(\htmlspecialchars_decode($vv)))) {
                            unset($t[1][$i]);
                            continue;
                        }
                        $vv = xml\v($vvv, $q);
                        continue;
                    }
                    if (\is_callable($f = __NAMESPACE__ . "\\k\\_" . \strtr($kk, '-', '_'))) {
                        if ("" === ($vvv = $f(\htmlspecialchars_decode($vv), $t[0]))) {
                            unset($t[1][$i]);
                            continue;
                        }
                        $vv = xml\v($vvv, $q);
                        continue;
                    }
                    $vv = "" !== $vv ? $q . $vv . $q : null;
                }
                unset($kk, $vv);
            }
            $a[$k][1] = $t;
        }
        if (!$text) {
            return xml\s($a, 1, 1, $text, 0);
        }
        $r = [];
        foreach ($a as $k => $v) {
            if (\is_array($v)) {
                if (-1 === $v[0] && \is_array($p2v = xml\p2v($a, $k)) && 1 === $p2v[0]) {
                    $t = $p2v[1];
                    if ('pre' === $t[0]) {
                        $v[1] = s(a($v[1]), 0);
                    } else if ('script' === $t[0]) {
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
                        $v[1] = \htmlspecialchars_decode($v[1]);
                        $v[1] = $json ? json($v[1]) : js($v[1]);
                    } else if ('style' === $t[0]) {
                        $v[1] = css(\htmlspecialchars_decode($v[1]));
                    } else if ('svg' === $t[0]) {
                        $v[1] = svg($v[1]);
                    } else if ('title' === $t[0]) {
                        $v[1] = s(a($v[1]), 1);
                    }
                    $r[] = $v;
                    continue;
                }
                if (0 === $v[0]) {
                    if ('<![endif]-->' === \substr($v[1], -12)) {
                        $v[1] = \substr_replace($v[1], '!', 4, 0);
                        $r[] = $v;
                        continue;
                    }
                }
                if (1 === $v[0]) {
                    // Remove empty `<script>…</script>`
                    if ('/script' === $v[1][0] && $r && -1 === ($r[$z = \array_key_last($r)])[0] && "" === $r[$z][1]) {
                        $keep = 0;
                        foreach ($r[$z - 1][1][1] ?? [] as [$kk, $vv]) {
                            if ('id' === $kk || 'src' === $kk) {
                                $keep = 1;
                                break;
                            }
                        }
                        if (!$keep) {
                            \array_splice($r, -2); // Remove `[-1, ""]` and `[1, ['script', […], 0]`
                            continue; // Skip `[1, ['/script', []], 0]`
                        }
                    }
                    // Remove empty `<style>…</style>`
                    if ('/style' === $v[1][0] && $r && -1 === ($r[$z = \array_key_last($r)])[0] && "" === $r[$z][1]) {
                        $keep = 0;
                        foreach ($r[$z - 1][1][1] ?? [] as [$kk, $vv]) {
                            if ('id' === $kk) {
                                $keep = 1;
                                break;
                            }
                        }
                        if (!$keep) {
                            \array_splice($r, -2); // Remove `[-1, ""]` and `[1, ['style', […], 0]`
                            continue; // Skip `[1, ['/style', []], 0]`
                        }
                    }
                }
            }
            if ($text && \is_string($v)) {
                if ($n2t = xml\n2t($a, $k)) {
                    if ($v && false !== \strpos(xml\c1, $v[-1]) && 1 === $n2t[0] && '/' === $n2t[1][0][0] && isset(t4[$o = \strtolower(\substr($n2t[1][0], 1))])) {
                        $v .= x1a;
                    }
                    if (1 === $n2t[0] && (isset(t1[$o = \trim(\strtolower($n2t[1][0]), '/')]) || isset(t2[$o]) && !\in_array($o, ['img', 'input'], true))) {
                        $v = \rtrim($v);
                    }
                }
                if ($p2v = xml\p2v($a, $k)) {
                    if ($v && \strspn($v, xml\c1) && 1 === $p2v[0] && isset(t4[$o = \strtolower($p2v[1][0])])) {
                        $v = x1a . $v;
                    }
                    if (1 === $p2v[0] && (isset(t1[$o = \trim(\strtolower($p2v[1][0]), '/')]) || isset(t2[$o]) && !\in_array($o, ['img', 'input'], true))) {
                        $v = \ltrim($v);
                    }
                }
                if ("" === \trim($v) && $n2t && 1 === $n2t[0] && '/' !== $n2t[1][0][0] && !$n2t[1][2] && $p2v && 1 === $p2v[0] && '/' === $p2v[1][0][0]) {
                    $r[] = x1a;
                    if (\is_array($n2t = $a[$k + 1] ?? 0) && 0 === $n2t[0] && '!' !== ($n2t[1][4] ?? 0) && false === \strpos($n2t[1], '@license') && false === \strpos($n2t[1], '@preserve') && '<![endif]-->' !== \substr($n2t[1], -12)) {
                        continue;
                    }
                }
            }
            $r[] = $v;
        }
        return \strtr(xml\s($r, 1, 1, $text, 0), [x1a => ""]);
    }
}

namespace x\minify\x\html\k {
    use x\minify\x\{function css, xml};
    function _media(string $s) {
        return \substr(_style('@x ' . $s . '{x:x}'), 3, -5);
    }
    function _style(string $s) {
        return \substr(css('x{' . $s . '}') ?? "", 2, -1);
    }
}