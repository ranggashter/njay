<?php
/**
 * dokumentasi/buat_diagram.php  (tool sekali-pakai, bukan bagian aplikasi)
 * Menghasilkan diagram UML/flowchart yang cocok dengan implementasi kode:
 *   - format editable .drawio
 *   - ekspor .png
 * Jalankan (butuh PHP + GD):
 *   php -d extension_dir=C:\xampp\php\ext -d extension=gd dokumentasi/buat_diagram.php
 * (di Linux/XAMPP biasa cukup `php dokumentasi/buat_diagram.php` bila GD aktif)
 */

$FONT = 'C:\Windows\Fonts\arial.ttf';
$outDir = __DIR__;

/* ================= diagram data ================= */

// ---- A. Use Case Diagram ----
$usecase = [
    'title' => 'Use Case Diagram - PPDB Online',
    'nodes' => [
        ['id'=>'actor','x'=>40,'y'=>180,'w'=>90,'h'=>110,'text'=>'Calon Siswa','shape'=>'actor'],
        ['id'=>'uc1','x'=>320,'y'=>40,'w'=>210,'h'=>56,'text'=>'Melihat informasi PPDB','shape'=>'ellipse'],
        ['id'=>'uc2','x'=>320,'y'=>110,'w'=>210,'h'=>56,'text'=>'Membuka formulir','shape'=>'ellipse'],
        ['id'=>'uc3','x'=>320,'y'=>180,'w'=>210,'h'=>56,'text'=>'Mengisi data','shape'=>'ellipse'],
        ['id'=>'uc4','x'=>320,'y'=>250,'w'=>210,'h'=>56,'text'=>'Memvalidasi data','shape'=>'ellipse'],
        ['id'=>'uc5','x'=>320,'y'=>320,'w'=>210,'h'=>56,'text'=>'Melihat konfirmasi','shape'=>'ellipse'],
        ['id'=>'uc6','x'=>320,'y'=>390,'w'=>210,'h'=>56,'text'=>'Mengirim pendaftaran','shape'=>'ellipse'],
        ['id'=>'uc7','x'=>320,'y'=>460,'w'=>210,'h'=>56,'text'=>'Melihat hasil pendaftaran','shape'=>'ellipse'],
    ],
    'edges' => [],
    'w'=>580,'h'=>560,
];
foreach (['uc1','uc2','uc3','uc4','uc5','uc6','uc7'] as $t) {
    $usecase['edges'][] = ['from'=>'actor','to'=>$t];
}

// ---- B. Activity Diagram ----
$activity = [
    'title' => 'Activity Diagram - Alur Pendaftaran',
    'nodes' => [
        ['id'=>'start','x'=>300,'y'=>30,'w'=>110,'h'=>40,'text'=>'Mulai','shape'=>'terminator'],
        ['id'=>'a1','x'=>250,'y'=>110,'w'=>200,'h'=>50,'text'=>'Membuka halaman utama','shape'=>'rect'],
        ['id'=>'a2','x'=>250,'y'=>200,'w'=>200,'h'=>50,'text'=>'Memilih daftar','shape'=>'rect'],
        ['id'=>'a3','x'=>250,'y'=>290,'w'=>200,'h'=>50,'text'=>'Mengisi formulir','shape'=>'rect'],
        ['id'=>'a4','x'=>250,'y'=>380,'w'=>200,'h'=>50,'text'=>'Validasi data','shape'=>'rect'],
        ['id'=>'d1','x'=>280,'y'=>470,'w'=>140,'h'=>90,'text'=>'Data valid?','shape'=>'diamond'],
        ['id'=>'fix','x'=>520,'y'=>475,'w'=>190,'h'=>50,'text'=>'Kembali memperbaiki formulir','shape'=>'rect'],
        ['id'=>'a5','x'=>250,'y'=>600,'w'=>200,'h'=>50,'text'=>'Tampilkan konfirmasi','shape'=>'rect'],
        ['id'=>'d2','x'=>280,'y'=>690,'w'=>140,'h'=>90,'text'=>'Setuju?','shape'=>'diamond'],
        ['id'=>'back','x'=>520,'y'=>695,'w'=>190,'h'=>50,'text'=>'Kembali ke formulir','shape'=>'rect'],
        ['id'=>'save','x'=>250,'y'=>820,'w'=>200,'h'=>50,'text'=>'Simpan ke database','shape'=>'rect'],
        ['id'=>'a6','x'=>250,'y'=>910,'w'=>200,'h'=>50,'text'=>'Tampilkan hasil','shape'=>'rect'],
        ['id'=>'end','x'=>300,'y'=>1000,'w'=>110,'h'=>40,'text'=>'Selesai','shape'=>'terminator'],
    ],
    'edges' => [
        ['from'=>'start','to'=>'a1'],
        ['from'=>'a1','to'=>'a2'],
        ['from'=>'a2','to'=>'a3'],
        ['from'=>'a3','to'=>'a4'],
        ['from'=>'a4','to'=>'d1'],
        ['from'=>'d1','to'=>'a5','label'=>'valid'],
        ['from'=>'d1','to'=>'fix','label'=>'tidak valid'],
        ['from'=>'fix','to'=>'a3'],
        ['from'=>'a5','to'=>'d2'],
        ['from'=>'d2','to'=>'save','label'=>'setuju'],
        ['from'=>'d2','to'=>'back','label'=>'batal'],
        ['from'=>'back','to'=>'a3'],
        ['from'=>'save','to'=>'a6'],
        ['from'=>'a6','to'=>'end'],
    ],
    'w'=>760,'h'=>1080,
];

// ---- C. Flowchart ----
$flowchart = [
    'title' => 'Flowchart - Validasi dan Penyimpanan',
    'nodes' => [
        ['id'=>'start','x'=>300,'y'=>30,'w'=>120,'h'=>44,'text'=>'Mulai','shape'=>'terminator'],
        ['id'=>'io_in','x'=>240,'y'=>120,'w'=>240,'h'=>50,'text'=>'Input data formulir','shape'=>'parallelogram'],
        ['id'=>'p_val','x'=>250,'y'=>210,'w'=>220,'h'=>50,'text'=>'Validasi data (server)','shape'=>'rect'],
        ['id'=>'d_val','x'=>285,'y'=>300,'w'=>150,'h'=>90,'text'=>'Data valid?','shape'=>'diamond'],
        ['id'=>'io_err','x'=>520,'y'=>305,'w'=>210,'h'=>50,'text'=>'Tampilkan pesan kesalahan','shape'=>'parallelogram'],
        ['id'=>'p_dup','x'=>250,'y'=>430,'w'=>220,'h'=>50,'text'=>'Periksa NISN duplikat','shape'=>'rect'],
        ['id'=>'d_dup','x'=>285,'y'=>520,'w'=>150,'h'=>90,'text'=>'NISN duplikat?','shape'=>'diamond'],
        ['id'=>'io_dup','x'=>520,'y'=>525,'w'=>210,'h'=>50,'text'=>'NISN sudah digunakan','shape'=>'parallelogram'],
        ['id'=>'p_save','x'=>250,'y'=>650,'w'=>220,'h'=>50,'text'=>'Simpan ke database (INSERT)','shape'=>'rect'],
        ['id'=>'io_out','x'=>240,'y'=>740,'w'=>240,'h'=>50,'text'=>'Tampilkan halaman hasil','shape'=>'parallelogram'],
        ['id'=>'end','x'=>300,'y'=>830,'w'=>120,'h'=>44,'text'=>'Selesai','shape'=>'terminator'],
    ],
    'edges' => [
        ['from'=>'start','to'=>'io_in'],
        ['from'=>'io_in','to'=>'p_val'],
        ['from'=>'p_val','to'=>'d_val'],
        ['from'=>'d_val','to'=>'io_err','label'=>'tidak'],
        ['from'=>'io_err','to'=>'io_in'],
        ['from'=>'d_val','to'=>'p_dup','label'=>'ya'],
        ['from'=>'p_dup','to'=>'d_dup'],
        ['from'=>'d_dup','to'=>'io_dup','label'=>'ya'],
        ['from'=>'io_dup','to'=>'io_in'],
        ['from'=>'d_dup','to'=>'p_save','label'=>'tidak'],
        ['from'=>'p_save','to'=>'io_out'],
        ['from'=>'io_out','to'=>'end'],
    ],
    'w'=>800,'h'=>920,
];

/* ================= renderers ================= */

function nodeById(array $nodes, string $id): ?array {
    foreach ($nodes as $n) { if ($n['id'] === $id) return $n; }
    return null;
}

/* ---------- DRAWIO ---------- */
function drawioStyle(string $shape): string {
    switch ($shape) {
        case 'ellipse': return 'ellipse;whiteSpace=wrap;html=1;fillColor=#EAF1FE;strokeColor=#1D4ED8;';
        case 'terminator': return 'rounded=1;whiteSpace=wrap;html=1;arcSize=50;fillColor=#0B1F3A;fontColor=#FFFFFF;strokeColor=#0B1F3A;';
        case 'diamond': return 'rhombus;whiteSpace=wrap;html=1;fillColor=#FEF3C7;strokeColor=#B45309;';
        case 'parallelogram': return 'shape=parallelogram;whiteSpace=wrap;html=1;fillColor=#ECFDF5;strokeColor=#1B7F3B;';
        case 'actor': return 'shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;strokeColor=#0B1F3A;';
        default: return 'rounded=0;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#0B1F3A;';
    }
}

function toDrawio(array $d, string $name): string {
    $cells = '<mxCell id="0"/><mxCell id="1" parent="0"/>';
    foreach ($d['nodes'] as $n) {
        $label = htmlspecialchars($n['text'], ENT_QUOTES, 'UTF-8');
        $style = drawioStyle($n['shape']);
        $cells .= sprintf(
            '<mxCell id="%s" value="%s" style="%s" vertex="1" parent="1"><mxGeometry x="%d" y="%d" width="%d" height="%d" as="geometry"/></mxCell>',
            htmlspecialchars($n['id'], ENT_QUOTES, 'UTF-8'), $label, $style, $n['x'], $n['y'], $n['w'], $n['h']
        );
    }
    $i = 0;
    foreach ($d['edges'] as $e) {
        $i++;
        $label = isset($e['label']) ? htmlspecialchars($e['label'], ENT_QUOTES, 'UTF-8') : '';
        $cells .= sprintf(
            '<mxCell id="e%d" value="%s" style="edgeStyle=orthogonalEdgeStyle;rounded=0;html=1;strokeColor=#5B6573;endArrow=block;" edge="1" parent="1" source="%s" target="%s"><mxGeometry relative="1" as="geometry"/></mxCell>',
            $i, $label, htmlspecialchars($e['from'], ENT_QUOTES, 'UTF-8'), htmlspecialchars($e['to'], ENT_QUOTES, 'UTF-8')
        );
    }
    return '<mxfile host="app.diagrams.net"><diagram name="' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '" id="' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '">'
        . '<mxGraphModel dx="800" dy="600" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="827" pageHeight="1169" math="0" shadow="0">'
        . '<root>' . $cells . '</root></mxGraphModel></diagram></mxfile>';
}

/* ---------- PNG (GD) ---------- */
function renderPng(array $d, string $file, string $font): void {
    if (!extension_loaded('gd')) { fwrite(STDERR, "GD tidak aktif. Jalankan dengan -d extension=gd\n"); return; }
    $w = $d['w']; $h = $d['h'];
    $im = imagecreatetruecolor($w, $h);
    $white = imagecolorallocate($im, 255, 255, 255);
    $navy = imagecolorallocate($im, 11, 31, 58);
    $accent = imagecolorallocate($im, 29, 78, 216);
    $light = imagecolorallocate($im, 234, 241, 254);
    $amber = imagecolorallocate($im, 254, 243, 199);
    $amberS = imagecolorallocate($im, 180, 83, 9);
    $green = imagecolorallocate($im, 236, 253, 245);
    $greenS = imagecolorallocate($im, 27, 127, 59);
    $gray = imagecolorallocate($im, 91, 101, 115);
    imagefill($im, 0, 0, $white);

    // title
    drawText($im, $d['title'], 16, 8, 16, $navy, $font, 'left');

    // edges (simple center-to-center lines + arrowhead), drawn first
    foreach ($d['edges'] as $e) {
        $a = nodeById($d['nodes'], $e['from']); $b = nodeById($d['nodes'], $e['to']);
        if (!$a || !$b) continue;
        $ax = $a['x'] + $a['w']/2; $ay = $a['y'] + $a['h']/2;
        $bx = $b['x'] + $b['w']/2; $by = $b['y'] + $b['h']/2;
        // pick border points
        [$x1,$y1] = borderPoint($a, $bx, $by);
        [$x2,$y2] = borderPoint($b, $ax, $ay);
        imageline($im, (int)$x1, (int)$y1, (int)$x2, (int)$y2, $gray);
        arrowHead($im, $x1, $y1, $x2, $y2, $gray);
        if (isset($e['label']) && $e['label'] !== '') {
            $mx = ($x1 + $x2) / 2; $my = ($y1 + $y2) / 2;
            drawText($im, $e['label'], 10, (int)$mx + 4, (int)$my - 6, $gray, $font);
        }
    }

    // nodes
    foreach ($d['nodes'] as $n) {
        $x = $n['x']; $y = $n['y'] + 24; $w2 = $n['w']; $h2 = $n['h']; // +24 for title space
        $shape = $n['shape'];
        if ($shape === 'actor') {
            drawActor($im, $x + $w2/2, $y + 10, $navy);
            drawText($im, $n['text'], 11, $x + $w2/2, $y + $h2 - 4, $navy, $font);
            continue;
        }
        if ($shape === 'ellipse') {
            imagefilledellipse($im, (int)($x + $w2/2), (int)($y + $h2/2), (int)$w2, (int)$h2, $light);
            imageellipse($im, (int)($x + $w2/2), (int)($y + $h2/2), (int)$w2, (int)$h2, $accent);
        } elseif ($shape === 'terminator') {
            imagefilledrectangle($im, (int)$x + 18, (int)$y, (int)($x + $w2 - 18), (int)($y + $h2), $navy);
            imagefilledrectangle($im, (int)$x, (int)$y + 18, (int)($x + $w2), (int)($y + $h2 - 18), $navy);
            imagefilledellipse($im, (int)$x + 18, (int)$y + 18, 36, (int)$h2, $navy);
            imagefilledellipse($im, (int)($x + $w2 - 18), (int)$y + 18, 36, (int)$h2, $navy);
            $c = imagecolorallocate($im, 255, 255, 255);
            drawText($im, $n['text'], 11, $x + $w2/2, $y + $h2/2 + 4, $c, $font);
            continue;
        } elseif ($shape === 'diamond') {
            $cx = $x + $w2/2; $cy = $y + $h2/2;
            $pts = [(int)$cx,(int)$y, (int)($x+$w2),(int)$cy, (int)$cx,(int)($y+$h2), (int)$x,(int)$cy];
            imagefilledpolygon($im, $pts, $amber);
            imagepolygon($im, $pts, $amberS);
            drawText($im, $n['text'], 10, $cx, $cy + 3, $navy, $font);
            continue;
        } elseif ($shape === 'parallelogram') {
            $off = 18;
            $pts = [(int)($x+$off),(int)$y, (int)($x+$w2),(int)$y, (int)($x+$w2-$off),(int)($y+$h2), (int)$x,(int)($y+$h2)];
            imagefilledpolygon($im, $pts, $green);
            imagepolygon($im, $pts, $greenS);
            drawText($im, $n['text'], 11, $x + $w2/2, $y + $h2/2 + 4, $navy, $font);
            continue;
        } else {
            imagefilledrectangle($im, (int)$x, (int)$y, (int)($x + $w2), (int)($y + $h2), $white);
            imagerectangle($im, (int)$x, (int)$y, (int)($x + $w2), (int)($y + $h2), $navy);
        }
        drawText($im, $n['text'], 11, $x + $w2/2, $y + $h2/2 + 4, $navy, $font);
    }

    imagepng($im, $file);
    imagedestroy($im);
}

function borderPoint(array $n, float $tx, float $ty): array {
    $cx = $n['x'] + $n['w']/2; $cy = $n['y'] + 24 + $n['h']/2;
    $dx = $tx - $cx; $dy = $ty - $cy;
    if ($dx === 0.0 && $dy === 0.0) return [$cx, $cy];
    $hw = $n['w']/2; $hh = $n['h']/2 + 12;
    $sx = $dx != 0 ? $hw / abs($dx) : INF;
    $sy = $dy != 0 ? $hh / abs($dy) : INF;
    $s = min($sx, $sy);
    return [$cx + $dx * $s, $cy + $dy * $s];
}

function arrowHead($im, float $x1, float $y1, float $x2, float $y2, int $color): void {
    $ang = atan2($y2 - $y1, $x2 - $x1);
    $len = 9;
    $a1 = $ang + M_PI - 0.4; $a2 = $ang + M_PI + 0.4;
    $pts = [(int)$x2,(int)$y2, (int)($x2 + $len*cos($a1)),(int)($y2 + $len*sin($a1)), (int)($x2 + $len*cos($a2)),(int)($y2 + $len*sin($a2))];
    imagefilledpolygon($im, $pts, $color);
}

function drawText($im, string $text, int $size, float $cx, float $cy, int $color, string $font, string $align = 'center'): void {
    // bungkus teks panjang sederhana
    $lines = wordwrap($text, 24, "\n", true);
    $lines = explode("\n", $lines);
    $lh = $size + 4;
    $startY = $cy - (count($lines) - 1) * $lh / 2;
    foreach ($lines as $i => $line) {
        $y = $startY + $i * $lh;
        if (is_file($font)) {
            $bbox = imagettfbbox($size, 0, $font, $line);
            $tw = $bbox ? ($bbox[2] - $bbox[0]) : strlen($line) * $size / 2;
            $x = $align === 'left' ? $cx : $cx - $tw / 2;
            imagettftext($im, $size, 0, (int)$x, (int)$y, $color, $font, $line);
        } else {
            $tw = strlen($line) * imagefontwidth(3);
            $x = $align === 'left' ? $cx : $cx - $tw / 2;
            imagestring($im, 3, (int)$x, (int)($y - 7), $line, $color);
        }
    }
}

function drawActor($im, float $cx, float $cy, int $color): void {
    imagefilledellipse($im, (int)$cx, (int)$cy, 16, 16, $color);      // kepala
    imageline($im, (int)$cx, (int)($cy + 8), (int)$cx, (int)($cy + 30), $color);  // badan
    imageline($im, (int)($cx - 12), (int)($cy + 16), (int)($cx + 12), (int)($cy + 16), $color); // tangan
    imageline($im, (int)$cx, (int)($cy + 30), (int)($cx - 11), (int)($cy + 44), $color);  // kaki
    imageline($im, (int)$cx, (int)($cy + 30), (int)($cx + 11), (int)($cy + 44), $color);
}

/* ================= generate ================= */
$jobs = [
    ['key'=>'usecase',   'data'=>$usecase,   'name'=>'Use Case Diagram'],
    ['key'=>'activity',  'data'=>$activity,  'name'=>'Activity Diagram'],
    ['key'=>'flowchart', 'data'=>$flowchart, 'name'=>'Flowchart'],
];
foreach ($jobs as $job) {
    file_put_contents($outDir . '/' . $job['key'] . '.drawio', toDrawio($job['data'], $job['name']));
    renderPng($job['data'], $outDir . '/' . $job['key'] . '.png', $FONT);
    echo "dibuat: {$job['key']}.drawio + {$job['key']}.png\n";
}
echo "selesai\n";
