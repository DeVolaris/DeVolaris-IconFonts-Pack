<?php
/**
 * DeVolaris Icons 1.2.0.0 — Kit: кольорові іконки, статуси, бейджі, бренди. Потрібні dvi.php, dvi-color.php, dvi-status-map.php; стилі — css/dvi-kit.css.
 *   echo dvi_color('st-ok', 20);                     // кольорова іконка (inline SVG)
 *   echo dvi_status('monitor', 'down');              // чип: іконка + «Недоступний»
 *   echo dvi_status('doc', 'paid', null, ['dot' => true]);     // чип з крапкою замість іконки
 *   echo dvi_badge('new');  echo dvi_badge('fix', 'soft');     // NEW / FIX
 *   echo dvi_tile('bell-snooze', 'Не турбувати', true, ['tone' => 'purple', 'attrs' => 'name="act" value="mute"']);
 *   echo dvi_brand('telegram');                      // офіційний SVG з brands/svg/ або заміна
 */
declare(strict_types=1);
require_once __DIR__ . '/dvi.php';

function dvi_kit(): array { static $k = null; return $k ??= ['c' => (array)(include __DIR__ . '/dvi-color.php'), 's' => (array)(include __DIR__ . '/dvi-status-map.php')]; }
function dvi_color(string $name, int|string $size = '1.15em', string $title = '', string $class = ''): string {
    static $n = 0; $c = dvi_kit()['c']; if (!isset($c[$name])) return '';
    $id = 'dvc' . (++$n) . substr(md5($name), 0, 4); $s = is_int($size) ? $size . 'px' : $size; $t = htmlspecialchars($title, ENT_QUOTES);
    return '<svg class="dvc ' . htmlspecialchars($class, ENT_QUOTES) . '" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24"' . ($t !== '' ? ' role="img" aria-label="' . $t . '"><title>' . $t . '</title>' : ' aria-hidden="true" focusable="false">') . str_replace('__G__', $id, $c[$name]) . '</svg>';
}
function dvi_status_info(string $group, string $key): ?array { $m = dvi_kit()['s'][$group][$key] ?? null; return $m ? ['color' => $m[0], 'icon' => $m[1], 'tone' => $m[2], 'label' => $m[3]] : null; }
function dvi_status(string $group, string $key, ?string $label = null, array $o = []): string {
    $i = dvi_status_info($group, $key) ?? ['color' => 'st-unknown', 'icon' => 'help', 'tone' => 'muted', 'label' => $key];
    $lab = htmlspecialchars($label ?? $i['label'], ENT_QUOTES); $tip = isset($o['title']) ? ' title="' . htmlspecialchars((string)$o['title'], ENT_QUOTES) . '"' : '';
    if (!empty($o['dot'])) return '<span class="dvs dvs-dot dvs-' . $i['tone'] . '"' . $tip . '>' . $lab . '</span>';
    $ic = !empty($o['line']) ? dvi($i['icon'], ['size' => '1.1em']) : dvi_color($i['color']);
    return '<span class="dvs dvs-' . $i['tone'] . '"' . $tip . '>' . $ic . (!empty($o['only']) ? '' : $lab) . '</span>';
}
function dvi_badge(string $code, string $variant = '', ?string $text = null): string {
    $b = dvi_kit()['s']['_badges'][$code] ?? ['gray', strtoupper($code), $code];
    return '<span class="dvb dvb-' . htmlspecialchars($code, ENT_QUOTES) . ($variant !== '' ? ' dvb-' . htmlspecialchars($variant, ENT_QUOTES) : '') . '" title="' . htmlspecialchars($b[2], ENT_QUOTES) . '">' . htmlspecialchars($text ?? $b[1], ENT_QUOTES) . '</span>';
}
function dvi_tile(string $icon, string $title, bool $on = false, array $o = []): string {
    $tone = isset($o['tone']) ? ' dvt-' . preg_replace('/[^a-z]/', '', (string)$o['tone']) : ''; $t = htmlspecialchars($title, ENT_QUOTES);
    $cls = 'dvt' . $tone . (isset($o['class']) ? ' ' . htmlspecialchars((string)$o['class'], ENT_QUOTES) : '');
    return '<button type="' . ($o['type'] ?? 'button') . '" class="' . $cls . '" aria-pressed="' . ($on ? 'true' : 'false') . '" title="' . $t . '" aria-label="' . $t . '" ' . ($o['attrs'] ?? '') . '>' . dvi($icon, ['size' => '1em']) . (!empty($o['dot']) ? '<i class="dvt-dot"></i>' : '') . '</button>';
}
function dvi_brand(string $key, array $o = []): string {
    $b = dvi_kit()['s']['_brands'][$key] ?? null; if (!$b) return '';
    $f = __DIR__ . '/../brands/svg/' . basename($key) . '.svg'; $t = htmlspecialchars($b[0], ENT_QUOTES);
    if (is_file($f)) { $svg = (string)file_get_contents($f); $svg = preg_replace('/<\?xml.*?\?>|<script\b.*?<\/script>|\son\w+="[^"]*"/is', '', $svg); return '<span class="dvbr is-official" title="' . $t . '">' . $svg . '</span>'; }
    return '<span class="dvbr" style="--c:' . $b[1] . '" title="' . $t . '" aria-label="' . $t . '" role="img">' . dvi($b[2], ['size' => '1em']) . '</span>';
}
