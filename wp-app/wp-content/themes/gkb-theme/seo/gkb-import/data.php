<?php
/**
 * Данные импорта электрокотла GKB9 (openspec/changes/add-gkb-electric-boiler).
 * Источник: «Руководство по установке, использованию и обслуживанию.
 * Электрический котел GKB9» (табл. 1 и 2, разделы 1, 4, 5, 7, 13).
 * Удаляется из темы вместе с GkbImport.php после приёмки.
 */

namespace seo\GkbImportData;

/** HTML-таблица. Строка: [подпись, значение, ...]. */
function table(?array $head, array $rows): string
{
    $h = '<table><tbody>';
    if ($head) {
        $h .= '<tr>';
        foreach ($head as $c) {
            $h .= '<td><strong>' . $c . '</strong></td>';
        }
        $h .= '</tr>';
    }
    foreach ($rows as $r) {
        $h .= '<tr>';
        foreach ($r as $v) {
            $h .= '<td>' . $v . '</td>';
        }
        $h .= '</tr>';
    }
    return $h . '</tbody></table>';
}

function ul(array $items): string
{
    return '<ul><li>' . implode('</li><li>', $items) . '</li></ul>';
}

function p(string ...$ps): string
{
    return '<p>' . implode('</p><p>', $ps) . '</p>';
}

/* ---------------------------------------------------------------------- */
/* GKB9: таблица 2 руководства                                             */
/* ---------------------------------------------------------------------- */

function specs(bool $isEn): string
{
    $rows = $isEn ? [
        ['Voltage', '220 V~ / 380 V~'],
        ['Frequency', '50 Hz'],
        ['Power steps', '3, 6, 9 kW'],
        ['Maximum power', '9 kW'],
        ['Rated current, single-phase connection (220 V~)', '40.91 A'],
        ['Copper cable cross-section, single-phase connection', 'at least 6 mm²'],
        ['Rated current, three-phase connection (380 V~)', '13.63 A'],
        ['Copper cable cross-section, three-phase connection', 'at least 2.5 mm²'],
        ['Heat transfer fluid', 'water (Langelier index −0.2 to +0.2 or Ryznar index 5.8–6.5), distilled water, certified antifreeze based on ethylene or propylene glycol'],
        ['Minimum pressure', '0.05 MPa'],
        ['Operating pressure', '0.05–0.3 MPa'],
        ['Maximum pressure', '0.3 MPa'],
        ['Temperature, radiator heating', '30–80 °C'],
        ['Temperature, underfloor heating', '25–60 °C'],
        ['Reheat temperature difference (default)', '15 °C'],
        ['Dimensions', '400 × 280 × 150 mm'],
        ['Net weight', '7.5 kg ± 5 %'],
        ['Heated area', 'up to 90 m²'],
        ['Heating connection', 'G ¾″'],
        ['Dust and moisture protection', 'IPX1'],
        ['Electrical protection class', 'I'],
        ['Room thermostat connection', 'yes'],
        ['Warranty', '1 year, heating element — 2 years'],
    ] : [
        ['Напряжение', '220 В~ / 380 В~'],
        ['Частота', '50 Гц'],
        ['Ступени мощности', '3, 6, 9 кВт'],
        ['Максимальная мощность', '9 кВт'],
        ['Номинальный ток при однофазном подключении (220 В~)', '40,91 А'],
        ['Сечение медного кабеля при однофазном подключении', 'не менее 6 мм²'],
        ['Номинальный ток при трёхфазном подключении (380 В~)', '13,63 А'],
        ['Сечение медного кабеля при трёхфазном подключении', 'не менее 2,5 мм²'],
        ['Теплоноситель', 'вода (индекс Ланжелье от −0,2 до +0,2 или индекс Ризнера 5,8–6,5), дистиллированная вода, сертифицированный незамерзающий теплоноситель на основе этилен- или пропиленгликоля'],
        ['Минимальное давление', '0,05 МПа'],
        ['Рабочее давление', '0,05–0,3 МПа'],
        ['Максимальное давление', '0,3 МПа'],
        ['Температура, радиаторное отопление', '30–80 °C'],
        ['Температура, напольное отопление', '25–60 °C'],
        ['Разница температур для повторного нагрева (по умолчанию)', '15 °C'],
        ['Размеры', '400 × 280 × 150 мм'],
        ['Масса нетто', '7,5 кг ± 5 %'],
        ['Площадь обогрева', 'до 90 м²'],
        ['Присоединение к системе отопления', 'G ¾″'],
        ['Защита от пыли и влаги', 'IPX1'],
        ['Класс электрической защиты', 'I'],
        ['Подключение комнатного термостата', 'да'],
        ['Гарантия', '1 год, на нагревательный элемент — 2 года'],
    ];
    return table(null, $rows);
}

function equipment(bool $isEn): string
{
    $rows = $isEn ? [
        ['Electric boiler', '1 pc.'],
        ['Manual', '1 pc.'],
        ['Mounting kit', '1 pc.'],
        ['Thermostat connection cable, 3 m', '1 pc.'],
    ] : [
        ['Электрический котёл', '1 шт.'],
        ['Руководство по эксплуатации', '1 шт.'],
        ['Комплект для установки', '1 шт.'],
        ['Кабель подключения термостата длиной 3 м', '1 шт.'],
    ];
    return table([$isEn ? 'Item' : 'Наименование', $isEn ? 'Qty' : 'Кол-во'], $rows);
}

function features(bool $isEn): string
{
    if ($isEn) {
        return p('GKB9 is a wall-mounted electric boiler for heating a house of up to 90 m². It works in sealed heating systems with forced circulation and can also supply hot water through an indirect cylinder — a three-way valve is required for this.')
            . ul([
                '<strong>Three power steps.</strong> The power button switches the output between 3, 6 and 9 kW (L1–L3 on the display), so the boiler can be matched to the house and to the available supply.',
                '<strong>220 V or 380 V.</strong> Single-phase connection — rated current 40.91 A, copper cable at least 6 mm²; three-phase — 13.63 A, cable at least 2.5 mm².',
                '<strong>Two heating modes.</strong> Radiators — 30–80 °C, underfloor heating — 25–60 °C. The temperature is set with the buttons in 1 °C steps; reheating starts when the water cools by 15 °C (adjustable 5–20 °C).',
                '<strong>Built-in circulation pump.</strong> After heating the pump keeps circulating for a set time (10 minutes by default, 0–60 min) and then runs periodically to keep the heat even; continuous operation can also be selected.',
                '<strong>Two-level frost protection.</strong> At 6–8 °C at the outlet the pump starts; below 0 °C the boiler stops with error E8 and restarts itself at 3–5 °C.',
                '<strong>Protection.</strong> Thermal fuses at 100 °C and 120 °C, temperature sensor, water pressure sensor. Faults are shown on the display as error codes with blinking indicators and a sound signal.',
                '<strong>Restart after a power cut.</strong> When the supply returns, the boiler resumes work in the previously selected mode.',
                '<strong>Room thermostat.</strong> A wired NC or NO room thermostat or an OpenTherm thermostat can be connected; a 3 m cable is included.',
                '<strong>Domestic hot water.</strong> Through a three-way valve and an indirect cylinder: while hot water is being heated, the heating circuit pauses, then the boiler returns to heating.',
            ])
            . p('<strong>Installation requirements:</strong> the boiler is installed by a qualified specialist on a wall, with reliable earthing and a residual current device (RCD), using a cable of the cross-section given in the specifications. A strainer on the return line is required. Do not install the boiler in a bathroom, outdoors or in damp rooms.')
            . p('GKB is the own trademark of GazKotelBel LLC: manufactured in China with quality control and to the company’s technical specifications. Warranty — 1 year on the boiler and 2 years on the heating element from the date of sale.');
    }
    return p('GKB9 — настенный электрический котёл для отопления дома площадью до 90 м². Он работает в закрытых системах отопления с принудительной циркуляцией и может греть воду для ГВС через бойлер косвенного нагрева — для этого обязательна установка трёхходового клапана.')
        . ul([
            '<strong>Три ступени мощности.</strong> Кнопкой мощности котёл переключается между 3, 6 и 9 кВт (L1–L3 на дисплее) — мощность подбирается под дом и под выделенную электрическую мощность.',
            '<strong>220 В или 380 В.</strong> Однофазное подключение — номинальный ток 40,91 А, медный кабель не менее 6 мм²; трёхфазное — 13,63 А, кабель не менее 2,5 мм².',
            '<strong>Два режима отопления.</strong> Радиаторы — 30–80 °C, тёплый пол — 25–60 °C. Температура задаётся кнопками с шагом 1 °C, повторный нагрев включается, когда вода остыла на 15 °C (настраивается от 5 до 20 °C).',
            '<strong>Встроенный циркуляционный насос.</strong> После нагрева насос продолжает циркуляцию заданное время (по умолчанию 10 минут, от 0 до 60 мин) и затем включается периодически, чтобы тепло распределялось равномерно; можно выбрать и непрерывную работу.',
            '<strong>Двухуровневая защита от замерзания.</strong> При 6–8 °C на выходе включается насос, ниже 0 °C котёл останавливается с ошибкой E8 и сам возобновляет работу при 3–5 °C.',
            '<strong>Защиты.</strong> Термопредохранители на 100 °C и 120 °C, датчик температуры, датчик давления воды. Неисправности выводятся на дисплей кодами ошибок с миганием индикаторов и звуковым сигналом.',
            '<strong>Перезапуск после отключения света.</strong> Когда питание восстанавливается, котёл продолжает работу в ранее выбранном режиме.',
            '<strong>Комнатный термостат.</strong> Подключается проводной термостат с контактами NC или NO либо термостат OpenTherm, кабель длиной 3 м в комплекте.',
            '<strong>Горячая вода.</strong> Через трёхходовой клапан и бойлер косвенного нагрева: пока греется вода для ГВС, отопление приостанавливается, затем котёл снова работает на систему отопления.',
        ])
        . p('<strong>Требования к установке:</strong> котёл монтирует квалифицированный специалист на стену, с надёжным заземлением и устройством защитного отключения (УЗО), кабелем сечения не меньше указанного в характеристиках. На обратной линии обязателен сетчатый фильтр. Нельзя устанавливать котёл в ванной комнате, на улице и в помещениях с высокой влажностью.')
        . p('GKB — собственная торговая марка ООО «ГазКотелБел»: производство в Китае с контролем качества и по техническим условиям компании. Гарантия — 1 год на котёл и 2 года на нагревательный элемент со дня продажи.');
}

/* ---------------------------------------------------------------------- */
/* Итоговые данные                                                         */
/* ---------------------------------------------------------------------- */

function terms(): array
{
    return [
        'electric-boilers' => [
            'name' => 'Электрокотлы',
            'name_en' => 'Electric boilers',
            'seo_brand' => 'GKB',
            'seo_description' => 'Электрокотлы GKB для отопления дома до 90 м²: GKB9 на 3, 6 и 9 кВт, сеть 220 или 380 В, радиаторы и тёплый пол, защита от замерзания. Гарантия на ТЭН 2 года.',
            'intro_text' => p(
                'Электрокотлы GKB — настенные электрические котлы собственной торговой марки ООО «ГазКотелБел». Они подходят там, где нет магистрального газа, а также как резервный источник тепла рядом с газовым или твердотопливным котлом.',
                '<a href="/products/gkb9/">GKB9</a> отапливает дом площадью до 90 м². Мощность переключается ступенями 3, 6 и 9 кВт, подключение — к однофазной сети 220 В или к трёхфазной 380 В. Котёл работает с радиаторами (30–80 °C) и с тёплым полом (25–60 °C), в нём есть циркуляционный насос, двухуровневая защита от замерзания и вход для комнатного термостата. Горячую воду он может греть через трёхходовой клапан и бойлер косвенного нагрева.',
                'Монтаж и подключение выполняет специалист: котлу нужны заземление, УЗО и кабель нужного сечения. Гарантия — 1 год на котёл и 2 года на нагревательный элемент.'
            ),
            'faq' => [
                ['Какую площадь отапливает электрокотёл GKB9?', p('До 90 м². Мощность переключается ступенями 3, 6 и 9 кВт, так что в межсезонье и в утеплённом доме котёл может работать на меньшей ступени.')],
                ['Можно ли подключить GKB9 к сети 220 В?', p('Да. Котёл подключается к однофазной сети 220 В или к трёхфазной 380 В. При 220 В номинальный ток — 40,91 А, нужен медный кабель сечением не менее 6 мм²; при 380 В — 13,63 А и кабель не менее 2,5 мм².')],
                ['Греет ли электрокотёл воду для душа и кухни?', p('Да, но только через бойлер косвенного нагрева и трёхходовой клапан — его установка обязательна. Встроенного второго контура у GKB9 нет. Пока греется вода, отопление приостанавливается.')],
                ['Подходит ли GKB9 для тёплого пола?', p('Да. В котле два режима: радиаторный (30–80 °C) и напольный (25–60 °C), режим выбирается в настройках.')],
            ],
        ],
    ];
}

function products(): array
{
    return [
        'gkb9' => [
            'term' => 'electric-boilers',
            'post_title' => 'GKB9',
            'modifications' => [['code' => 'GKB9', 'power_kw' => 9, 'area_m2' => 90]],
            'images' => ['gkb9-1.jpg', 'gkb9-2.jpg', 'gkb9-scheme.jpg', 'gkb9-panel.jpg'],
            'documentation' => ['file' => 'gkb9-manual.pdf', 'ru' => 'Руководство по эксплуатации электрокотла GKB9', 'en' => 'GKB9 electric boiler manual'],
            'seo_description' => 'Электрокотёл GKB9: 3, 6 и 9 кВт, сеть 220 или 380 В, отопление до 90 м², радиаторы и тёплый пол, встроенный насос. Характеристики и руководство.',
            'faq' => [
                ['Какой кабель нужен для подключения GKB9?', p('Медный кабель сечением не менее 6 мм² при подключении к однофазной сети 220 В (номинальный ток 40,91 А) и не менее 2,5 мм² — к трёхфазной 380 В (13,63 А). Нужны заземление и УЗО.')],
                ['Как переключить мощность котла?', p('Удерживайте кнопку мощности 3 секунды и выберите ступень: 3, 6 или 9 кВт. Текущая ступень показывается индикаторами L1, L2, L3.')],
                ['Что будет, если отключат свет?', p('Котёл остановится, а после восстановления питания сам продолжит работу в ранее выбранном режиме.')],
                ['Какая гарантия на электрокотёл?', p('1 год на котёл и 2 года на нагревательный элемент со дня продажи.')],
            ],
            'ru' => [
                'title' => 'GKB9',
                'subtitle' => 'Электрический котёл 3 / 6 / 9 кВт, 220 / 380 В',
                'description_catalog' => 'Электрокотёл 3–9 кВт, до 90 м²',
                'description' => p('GKB9 — настенный электрический котёл торговой марки GKB для отопления дома до 90 м². Мощность переключается ступенями 3, 6 и 9 кВт, подключение — к сети 220 В или 380 В. Котёл работает с радиаторами и тёплым полом, в нём есть циркуляционный насос, защита от замерзания и вход для комнатного термостата. Горячую воду он греет через трёхходовой клапан и бойлер косвенного нагрева.'),
                'features_and_benefits' => features(false),
                'specifications' => specs(false),
                'equipment' => equipment(false),
            ],
            'en' => [
                'title' => 'GKB9',
                'subtitle' => 'Electric boiler 3 / 6 / 9 kW, 220 / 380 V',
                'description_catalog' => 'Electric boiler 3–9 kW, up to 90 m²',
                'description' => p('GKB9 is a wall-mounted GKB electric boiler for heating a house of up to 90 m². Its output switches in steps of 3, 6 and 9 kW, and it connects to a 220 V or 380 V supply. The boiler works with radiators and underfloor heating and has a circulation pump, frost protection and a room thermostat input. It heats domestic water through a three-way valve and an indirect cylinder.'),
                'features_and_benefits' => features(true),
                'specifications' => specs(true),
                'equipment' => equipment(true),
            ],
        ],
    ];
}
