<?php
/**
 * DeVolaris Icons 1.2.0.0 — функція-помічник для будь-якої PHP-системи екосистеми.
 *   require __DIR__ . '/dvi.php';
 *   echo dvi('save');                                  // <svg …> 1em, aria-hidden
 *   echo dvi('delete', ['size' => 18, 'class' => 'dvi-c-danger', 'title' => 'Видалити']);
 *   echo dvi_btn('save', 'Зберегти', ['class' => 'btn ok']);              // кнопка з іконкою й підписом
 *   echo dvi_btn('delete', 'Видалити', ['class' => 'btn sec', 'only' => true]);   // лише іконка (title + aria-label)
 */
declare(strict_types=1);

function dvi_set(): array { static $s = null; return $s ??= ['p' => (array)(include __DIR__ . '/dvi-icons.php'), 'a' => (array)(include __DIR__ . '/dvi-aliases.php')]; }
function dvi_has(string $name): bool { $s = dvi_set(); return isset($s['p'][$name]) || isset($s['p'][$s['a'][$name] ?? '']); }
function dvi(string $name, array $o = []): string
{
    $s = dvi_set(); $body = $s['p'][$name] ?? ($s['p'][$s['a'][$name] ?? ''] ?? $s['p']['info']);
    $sz = htmlspecialchars((string)($o['size'] ?? '1em'), ENT_QUOTES); $cls = htmlspecialchars(trim('dvi-svg ' . ($o['class'] ?? '')), ENT_QUOTES);
    $t = (string)($o['title'] ?? '');
    $a11y = $t !== '' ? ' role="img" aria-label="' . htmlspecialchars($t, ENT_QUOTES) . '"><title>' . htmlspecialchars($t, ENT_QUOTES) . '</title>' : ' aria-hidden="true" focusable="false">';
    return '<svg class="' . $cls . '" width="' . $sz . '" height="' . $sz . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"' . $a11y . $body . '</svg>';
}
function dvi_btn(string $icon, string $label, array $o = []): string
{
    $only = !empty($o['only']); $tag = isset($o['href']) ? 'a' : 'button';
    $attr = ' class="' . htmlspecialchars((string)($o['class'] ?? 'btn'), ENT_QUOTES) . '"' . (isset($o['href']) ? ' href="' . htmlspecialchars((string)$o['href'], ENT_QUOTES) . '"' : ' type="' . htmlspecialchars((string)($o['type'] ?? 'submit'), ENT_QUOTES) . '"')
        . (isset($o['name']) ? ' name="' . htmlspecialchars((string)$o['name'], ENT_QUOTES) . '" value="' . htmlspecialchars((string)($o['value'] ?? ''), ENT_QUOTES) . '"' : '')
        . ($only ? ' title="' . htmlspecialchars($label, ENT_QUOTES) . '" aria-label="' . htmlspecialchars($label, ENT_QUOTES) . '"' : '');
    return '<' . $tag . $attr . '>' . dvi($icon, ['size' => (string)($o['size'] ?? '16')]) . ($only ? '' : '<span>' . htmlspecialchars($label, ENT_QUOTES) . '</span>') . '</' . $tag . '>';
}
