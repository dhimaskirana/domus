<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 15px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
        }

        .header h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }

        .header h3 {
            margin: 3px 0;
            font-size: 13px;
            font-weight: normal;
        }

        .info-table {
            width: 100%;
            margin-bottom: 15px;
            font-size: 11px;
        }

        .info-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 11px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            text-align: left;
        }

        .data-table th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            width: 100%;
        }

        .footer td {
            text-align: center;
            vertical-align: top;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>

    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.print()" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; background: #0d6efd; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            <?= icon('printer', 'w-4 h-4') ?> Cetak Dokumen (Print)
        </button>
    </div>

    <div class="header">
        <h2>KARTU KELUARGA KATOLIK (KKK)</h2>
        <h3><?= esc(strtoupper(setting('nama_paroki', 'PAROKI GEREJA KATOLIK'))) ?></h3>
        <?php if (setting('keuskupan')) : ?>
            <p style="margin: 2px 0 0; font-size: 11px;"><?= esc(setting('keuskupan')) ?></p>
        <?php endif; ?>
        <?php if (setting('alamat_paroki')) : ?>
            <p style="margin: 2px 0 0; font-size: 10px; color: #333;"><?= esc(setting('alamat_paroki')) ?></p>
        <?php endif; ?>
    </div>

    <?php $head = $anggota[0]; ?>
    <table class="info-table">
        <tr>
            <td width="15%"><strong>NO. KK</strong></td>
            <td width="35%">: <?= esc($no_kk) ?></td>
            <td width="15%"><strong>LINGKUNGAN</strong></td>
            <td width="35%">: <?= esc($head['nama_lingkungan']) ?></td>
        </tr>
        <tr>
            <td><strong>ALAMAT</strong></td>
            <td>: <?= esc($head['alamat'] ?: '-') ?></td>
            <td><strong>WILAYAH</strong></td>
            <td>: <?= esc($head['nama_wilayah']) ?></td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="3%">No</th>
                <th>Nama Lengkap</th>
                <th>NIK</th>
                <th>L/P</th>
                <th>Tempat, Tgl Lahir</th>
                <th>Hubungan</th>
                <th>Baptis</th>
                <th>Komuni</th>
                <th>Krisma</th>
                <th>Menikah</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($anggota as $idx => $u) : ?>
                <tr>
                    <td class="text-center"><?= $idx + 1 ?></td>
                    <td><strong><?= esc($u['nama']) ?></strong></td>
                    <td><?= esc($u['nik']) ?></td>
                    <td class="text-center"><?= esc($u['jenis_kelamin'] == 'Laki-laki' ? 'L' : 'P') ?></td>
                    <td><?= esc($u['tempat_lahir'] ?: '-') ?>, <?= $u['tanggal_lahir'] ? date('d/m/Y', strtotime($u['tanggal_lahir'])) : '-' ?></td>
                    <td><?= esc($u['hubungan_keluarga'] ?: '-') ?></td>
                    <td class="text-center"><?= $u['sakramen_map']['Baptis'] ?? '-' ?></td>
                    <td class="text-center"><?= $u['sakramen_map']['Komuni Pertama'] ?? '-' ?></td>
                    <td class="text-center"><?= $u['sakramen_map']['Krisma'] ?? '-' ?></td>
                    <td class="text-center"><?= $u['sakramen_map']['Perkawinan'] ?? '-' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php
    $kotaCetak = setting('kota_paroki');
    $namaRomo  = setting('nama_romo_paroki');
    ?>
    <table class="footer">
        <tr>
            <td width="33%">
                <p>Mengetahui,<br>Ketua Lingkungan</p>
                <br><br><br>
                <p>( .................................... )</p>
            </td>
            <td width="33%"></td>
            <td width="33%">
                <p><?= $kotaCetak ? esc($kotaCetak) . ', ' : 'Dicetak Tanggal: ' ?><?= date('d F Y') ?><br>Pastor Paroki</p>
                <br><br><br>
                <p><?= $namaRomo ? '( <strong>' . esc($namaRomo) . '</strong> )' : '( .................................... )' ?></p>
            </td>
        </tr>
    </table>

</body>

</html>