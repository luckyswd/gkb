<?php

namespace seo;

/**
 * Одноразовая правка списка дилеров по таблице заказчика «ГДЕ КУПИТЬ (1).xlsx»
 * (декабрь 2026, вторая часть после update-dealers-minsk-brest-vitebsk):
 * Минская, Гомельская, Гродненская и Могилёвская области — карточки блока «Модуль дилеров»
 * страницы «Где купить?» и точки карты MapPress mapid=1.
 * Инструменты → «Дилеры 12.2026».
 *
 * «Проверить» — прогон без записи: сверяет, что на сайте сейчас ровно
 * ожидаемые карточки «до», и показывает, что станет. «Применить» — только
 * если всё сошлось; перед записью post_content страницы и строка карты
 * сохраняются в опцию, «Откатить» возвращает их. После приёмки файл
 * и dealers-edit-2612.json удаляются из темы.
 */
class DealersEdit2612
{
    private const BACKUP = 'gkb_dealers_2612_regions_backup';
    private const SLUG = 'gkb-dealers-2612';
    private const P = 'ru_language_regions';
    private const MAP_ID = 1;

    public static function register(): void
    {
        add_action('admin_menu', static function () {
            add_management_page('Дилеры 12.2026', 'Дилеры 12.2026', 'manage_options', self::SLUG, [self::class, 'page']);
        });
    }

    /** Область => ['before' => [...названия], 'cards' => [...], 'drop_pois' => [...]] */
    public static function plan(): array
    {
        return json_decode((string) file_get_contents(__DIR__ . '/dealers-edit-2612.json'), true) ?: [];
    }

    /* ------------------------------------------------------------------ */
    /* Разметка карточки                                                   */
    /* ------------------------------------------------------------------ */

    private static function tel(string $phone): string
    {
        return '<a href="tel:' . esc_attr(preg_replace('/[^\d+]/', '', $phone)) . '">' . esc_html($phone) . '</a>';
    }

    /** HTML поля «адрес» карточки; $only — только одна точка (для подсказки на карте). */
    public static function cardHtml(array $c, ?array $only = null): string
    {
        $p = [];
        if (!empty($c['shop'])) {
            $p[] = esc_html($c['shop']);
        }
        if (!empty($c['site'])) {
            $p[] = 'Интернет-магазин — <a href="https://' . esc_attr($c['site']) . '/"><strong>' . esc_html($c['site']) . '</strong></a>';
        }
        $places = $only ? [$only] : ($c['places'] ?? []);
        foreach ($places as $place) {
            if (count($places) > 1 && !empty($place['hours'])) {
                $p[] = esc_html($place['addr'] . ' — ' . $place['hours']);
            } else {
                $p[] = esc_html($place['addr']);
                if (!empty($place['hours'])) {
                    $p[] = esc_html($place['hours']);
                }
            }
            if (!empty($place['phones'])) {
                $p[] = implode(', ', array_map([self::class, 'tel'], $place['phones']));
            }
        }
        if (!empty($c['hours'])) {
            $p[] = esc_html($c['hours']);
        }
        if (!empty($c['phones'])) {
            $p[] = implode(', ', array_map([self::class, 'tel'], $c['phones']));
        }
        return implode('', array_map(static fn ($s) => '<p>' . $s . '</p>', $p));
    }

    /* ------------------------------------------------------------------ */
    /* Сравнение                                                           */
    /* ------------------------------------------------------------------ */

    public static function norm(string $s): string
    {
        $s = html_entity_decode(wp_strip_all_tags($s), ENT_QUOTES, 'UTF-8');
        $s = str_replace(['«', '»', '“', '”', '„', '&quot;'], '"', $s);
        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $s)));
    }

    private static function text(string $html): string
    {
        $t = html_entity_decode(wp_strip_all_tags(str_replace(['<br', '</p>'], [' <br', ' </p>'], $html)), ENT_QUOTES, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $t));
    }

    /** Позиция и текст комментария блока acf/dealers в post_content. */
    private static function locateBlock(string $content): ?array
    {
        $start = strpos($content, '<!-- wp:acf/dealers ');
        if ($start === false || strpos($content, '<!-- wp:acf/dealers ', $start + 1) !== false) {
            return null;
        }
        $end = strpos($content, '/-->', $start);
        if ($end === false) {
            return null;
        }
        $raw = substr($content, $start, $end + 4 - $start);
        $parsed = parse_blocks($raw);
        if (($parsed[0]['blockName'] ?? '') !== 'acf/dealers') {
            return null;
        }
        return [$start, strlen($raw), $parsed[0]];
    }

    /* ------------------------------------------------------------------ */
    /* Карта MapPress                                                      */
    /* ------------------------------------------------------------------ */

    private static function mapTable(): string
    {
        global $wpdb;
        return $wpdb->prefix . 'mapp_maps';
    }

    private static function mapObj(): ?string
    {
        global $wpdb;
        $obj = $wpdb->get_var($wpdb->prepare('SELECT obj FROM ' . self::mapTable() . ' WHERE mapid = %d', self::MAP_ID));
        return is_string($obj) ? $obj : null;
    }

    private static function poi(string $title, string $address, string $body, array $point, $viewport = null): array
    {
        return [
            'address' => $address,
            'body' => $body,
            'data' => null,
            'iconid' => null,
            'images' => [],
            'kml' => null,
            'point' => $point,
            'poly' => null,
            'title' => $title,
            'type' => null,
            'viewport' => $viewport,
        ];
    }

    /* ------------------------------------------------------------------ */
    /* Прогон                                                              */
    /* ------------------------------------------------------------------ */

    /** $write = false — только проверка. Возвращает [log, ok, written]. */
    public static function run(bool $write): array
    {
        global $wpdb;
        $log = [];
        $bad = static function (string $m) use (&$log) {
            $log[] = [false, $m];
        };
        $plan = self::plan();
        if (count($plan) !== 4) {
            return [[[false, 'dealers-edit-2612.json не прочитан']], false, false];
        }

        $page = Regions::page();
        if (!$page) {
            return [[[false, 'Страница where-to-buy не найдена']], false, false];
        }
        $content = $page->post_content;
        $loc = self::locateBlock($content);
        if (!$loc) {
            return [[[false, 'Блок acf/dealers не найден (или их несколько)']], false, false];
        }
        [$pos, $len, $block] = $loc;
        $data = $block['attrs']['data'] ?? null;
        if (!is_array($data)) {
            return [[[false, 'У блока нет данных']], false, false];
        }
        $p = self::P;
        $nRegions = (int) ($data[$p] ?? 0);
        $new = $data;
        $touched = [];

        foreach ($plan as $regionName => $r) {
            $i = null;
            for ($k = 0; $k < $nRegions; $k++) {
                if (self::norm((string) ($data["{$p}_{$k}_region"] ?? '')) === self::norm($regionName)) {
                    $i = $k;
                }
            }
            if ($i === null) {
                $bad("{$regionName}: область не найдена в блоке");
                continue;
            }
            $touched[] = $i;
            $rows = (int) ($data["{$p}_{$i}_cyties"] ?? 0);

            // Подполя строк — только city и address, иначе схема другая.
            foreach (array_keys($data) as $key) {
                if (preg_match('/^' . $p . '_' . $i . '_cyties_\d+_(.+)$/', $key, $m) && !in_array($m[1], ['city', 'address'], true)) {
                    $bad("{$regionName}: неожиданное подполе «{$m[1]}»");
                }
            }
            $refCity = $data["_{$p}_{$i}_cyties_0_city"] ?? null;
            $refAddr = $data["_{$p}_{$i}_cyties_0_address"] ?? null;
            if (!$refCity || !$refAddr) {
                $bad("{$regionName}: нет ключей полей ACF у первой строки");
                continue;
            }

            // Сверка «до»
            $current = [];
            for ($j = 0; $j < $rows; $j++) {
                $current[] = (string) ($data["{$p}_{$i}_cyties_{$j}_city"] ?? '');
            }
            $expected = $r['before'];
            if (array_map([self::class, 'norm'], $current) !== array_map([self::class, 'norm'], $expected)) {
                $bad("{$regionName}: на сайте сейчас не тот список «до»: " . implode(' | ', array_map([self::class, 'norm'], $current)));
                continue;
            }
            $log[] = [true, "{$regionName}: сейчас " . count($current) . ' карточек — совпадает с ожидаемым «до»; станет ' . count($r['cards'])];

            // Новые строки
            foreach (array_keys($new) as $key) {
                if (preg_match('/^_?' . $p . '_' . $i . '_cyties_\d+_/', $key)) {
                    unset($new[$key]);
                }
            }
            foreach ($r['cards'] as $j => $card) {
                $html = self::cardHtml($card);
                $new["{$p}_{$i}_cyties_{$j}_city"] = $card['name'];
                $new["_{$p}_{$i}_cyties_{$j}_city"] = $refCity;
                $new["{$p}_{$i}_cyties_{$j}_address"] = $html;
                $new["_{$p}_{$i}_cyties_{$j}_address"] = $refAddr;
                $was = $j < $rows ? self::text((string) ($data["{$p}_{$i}_cyties_{$j}_address"] ?? '')) : '';
                $log[] = [true, "{$regionName} №" . ($j + 1) . ": {$card['name']} — " . self::text($html)
                    . ($j < $rows ? '   [было на этом месте: ' . $current[$j] . ' — ' . $was . ']' : '')];
            }
            $new["{$p}_{$i}_cyties"] = count($r['cards']);
        }

        // Остальные области и прочие поля блока не меняются
        $isTouched = static function (string $key) use ($p, $touched): bool {
            return (bool) preg_match('/^_?' . $p . '_(' . implode('|', $touched ?: [-1]) . ')_cyties/', $key);
        };
        $restOld = array_filter($data, static fn ($k) => !$isTouched($k), ARRAY_FILTER_USE_KEY);
        $restNew = array_filter($new, static fn ($k) => !$isTouched($k), ARRAY_FILTER_USE_KEY);
        if ($restOld !== $restNew) {
            $bad('Изменились бы поля вне трёх областей — отказ');
        } else {
            $log[] = [true, 'Остальные области (' . ($nRegions - count($touched)) . ') и английская версия блока не меняются'];
        }

        $block['attrs']['data'] = $new;
        $newContent = substr_replace($content, serialize_block($block), $pos, $len);
        $check = self::locateBlock($newContent);
        if (!$check || $check[2]['attrs']['data'] !== $new) {
            $bad('Пересобранный блок не разбирается обратно в те же данные');
        }

        // Карта
        $obj = self::mapObj();
        $map = $obj ? json_decode($obj, true) : null;
        $newObj = null;
        if (!is_array($map) || !isset($map['pois']) || !is_array($map['pois'])) {
            $bad('Карта MapPress mapid=' . self::MAP_ID . ' не найдена');
        } else {
            $byTitle = [];
            foreach ($map['pois'] as $idx => $poi) {
                $byTitle[self::norm((string) ($poi['title'] ?? ''))][] = $idx;
            }
            $remove = [];
            $added = [];
            foreach ($plan as $regionName => $r) {
                $titles = $r['drop_pois'];
                foreach ($r['cards'] as $card) {
                    foreach ($card['places'] ?? [] as $place) {
                        if (!empty($place['keep'])) {
                            $titles[] = $place['keep'];
                        }
                    }
                }
                foreach ($titles as $t) {
                    $hits = $byTitle[self::norm($t)] ?? [];
                    if (count($hits) !== 1) {
                        $bad("Карта: точка «{$t}» найдена " . count($hits) . ' раз, нужна 1');
                        continue;
                    }
                    $remove[$hits[0]] = $t;
                }
                foreach ($r['cards'] as $card) {
                    foreach ($card['places'] ?? [] as $place) {
                        $body = self::cardHtml($card, $place);
                        if (!empty($place['keep'])) {
                            $hits = $byTitle[self::norm($place['keep'])] ?? [];
                            if (count($hits) !== 1) {
                                continue;
                            }
                            $old = $map['pois'][$hits[0]];
                            $added[] = self::poi($card['name'], $place['addr'], $body, $old['point'], $old['viewport'] ?? null);
                            $log[] = [true, "Карта, {$regionName}: «{$place['keep']}» → «{$card['name']}», точка на месте, {$place['addr']}"];
                        } elseif (isset($place['lat'], $place['lng'])) {
                            $added[] = self::poi($card['name'], $place['addr'], $body, ['lat' => (string) $place['lat'], 'lng' => (string) $place['lng']]);
                            $log[] = [true, "Карта, {$regionName}: новая точка «{$card['name']}», {$place['addr']} ({$place['lat']}, {$place['lng']})"];
                        } else {
                            $bad("Карта: у «{$card['name']}», {$place['addr']} нет координат");
                        }
                    }
                }
            }
            $dropAll = array_merge(...array_values(array_column($plan, 'drop_pois')));
            foreach ($remove as $t) {
                if (in_array($t, $dropAll, true)) {
                    $log[] = [true, "Карта: точка «{$t}» убирается"];
                }
            }
            $before = count($map['pois']);
            $kept = array_values(array_diff_key($map['pois'], $remove));
            $map['pois'] = array_merge($kept, $added);
            $log[] = [true, "Карта: было {$before} точек, остаётся " . count($kept) . ' других областей, добавляется ' . count($added) . ' — станет ' . count($map['pois'])];
            $newObj = wp_json_encode($map);
        }

        $ok = !in_array(false, array_column($log, 0), true);
        if (!$write || !$ok) {
            return [$log, $ok, false];
        }
        if (get_option(self::BACKUP)) {
            return [array_merge($log, [[false, 'Правка уже применена — сначала «Откатить»']]), false, false];
        }

        update_option(self::BACKUP, ['page_id' => $page->ID, 'content' => $content, 'map' => $obj], false);
        wp_update_post(wp_slash(['ID' => $page->ID, 'post_content' => $newContent]));
        $wpdb->update(self::mapTable(), ['obj' => $newObj], ['mapid' => self::MAP_ID]);
        self::flushCaches();

        $saved = get_post($page->ID);
        if (!$saved || $saved->post_content !== $newContent) {
            $log[] = [false, 'После записи post_content отличается от ожидаемого — проверьте и при необходимости откатите'];
            return [$log, false, true];
        }
        return [$log, true, true];
    }

    public static function rollback(): string
    {
        global $wpdb;
        $b = get_option(self::BACKUP);
        if (!$b) {
            return 'Резервной копии нет.';
        }
        wp_update_post(wp_slash(['ID' => (int) $b['page_id'], 'post_content' => $b['content']]));
        if (is_string($b['map'])) {
            $wpdb->update(self::mapTable(), ['obj' => $b['map']], ['mapid' => self::MAP_ID]);
        }
        delete_option(self::BACKUP);
        self::flushCaches();
        return 'Откат выполнен: страница и карта как до правки, резервная копия удалена.';
    }

    private static function flushCaches(): void
    {
        if (function_exists('wpo_cache_flush')) {
            wpo_cache_flush();
        }
        if (function_exists('wp_cache_flush')) {
            wp_cache_flush();
        }
    }

    public static function page(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        $notice = '';
        $log = null;
        $ok = false;
        $written = false;
        $action = $_POST['gkb_action'] ?? '';
        if ($action && check_admin_referer('gkb_dealers_2612')) {
            if ($action === 'rollback') {
                $notice = self::rollback();
            } else {
                [$log, $ok, $written] = self::run($action === 'apply');
            }
        }
        $hasBackup = (bool) get_option(self::BACKUP);

        echo '<div class="wrap"><h1>Дилеры 12.2026 — области</h1>';
        echo '<p>Минская, Гомельская, Гродненская и Могилёвская области по таблице заказчика «ГДЕ КУПИТЬ (1).xlsx»: список на «Где купить?» и точки карты. «Проверить» ничего не записывает.</p>';
        if ($notice) {
            echo '<div class="notice notice-info"><p>' . esc_html($notice) . '</p></div>';
        }
        if ($log !== null) {
            $cls = $written ? ($ok ? 'notice-success' : 'notice-error') : ($ok ? 'notice-info' : 'notice-error');
            $msg = $written ? ($ok ? 'Правка записана, кеш сброшен.' : 'Записано, но проверка после записи не прошла.') : ($ok ? 'Все проверки прошли — можно применять.' : 'Есть ошибки — запись невозможна.');
            echo '<div class="notice ' . $cls . '"><p>' . esc_html($msg) . '</p></div>';
            echo '<table class="widefat striped" id="gkb-dealers-log"><tbody>';
            foreach ($log as [$good, $text]) {
                echo '<tr><td style="width:2em">' . ($good ? '✅' : '❌') . '</td><td>' . esc_html($text) . '</td></tr>';
            }
            echo '</tbody></table>';
        }
        echo '<form method="post" style="margin-top:16px;display:flex;gap:8px">';
        wp_nonce_field('gkb_dealers_2612');
        echo '<button class="button" name="gkb_action" value="check">Проверить</button>';
        if (!$hasBackup) {
            echo '<button class="button button-primary" name="gkb_action" value="apply" onclick="return confirm(\'Записать новый список дилеров и карту?\')">Применить</button>';
        } else {
            echo '<button class="button" name="gkb_action" value="rollback" onclick="return confirm(\'Вернуть список и карту как было?\')">Откатить</button>';
        }
        echo '</form>';
        if ($hasBackup) {
            echo '<p>Правка уже применена (есть резервная копия). Повторное применение заблокировано.</p>';
        }
        echo '</div>';
    }
}
