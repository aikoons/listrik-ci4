<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Tagihan - <?= $tagihan['no_pelanggan'] ?></title>
    <style>
        * {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #fff;
            padding: 20px;
        }

        .invoice {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #1a1a2e;
            padding: 30px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #1a1a2e;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #1a1a2e;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .info-box {
            width: 48%;
        }

        .info-box h3 {
            background: #1a1a2e;
            color: #fff;
            padding: 8px 15px;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .info-box table {
            width: 100%;
        }

        .info-box td {
            padding: 5px 0;
            font-size: 13px;
        }

        .info-box td:first-child {
            width: 40%;
            color: #666;
        }

        .calculation {
            margin: 20px 0;
        }

        .calculation table {
            width: 100%;
            border-collapse: collapse;
        }

        .calculation th,
        .calculation td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        .calculation th {
            background: #f5f5f5;
            font-weight: 600;
        }

        .calculation .total-row {
            background: #1a1a2e;
            color: #fff;
            font-size: 16px;
        }

        .calculation .total-row td {
            border-color: #1a1a2e;
        }

        .status {
            text-align: center;
            padding: 20px;
            margin: 20px 0;
            border: 3px dashed;
        }

        .status.lunas {
            border-color: #48bb78;
            background: #f0fff4;
        }

        .status.belum {
            border-color: #ed8936;
            background: #fffaf0;
        }

        .status h2 {
            font-size: 24px;
        }

        .status.lunas h2 {
            color: #38a169;
        }

        .status.belum h2 {
            color: #dd6b20;
        }

        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }

        .footer-box {
            text-align: center;
            width: 45%;
        }

        .footer-box .sign-line {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 10px;
        }

        @media print {
            body {
                padding: 0;
            }

            .invoice {
                border: none;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="invoice">
        <div class="header">
            <h1>⚡ PLN PASCABAYAR</h1>
            <p>Sistem Pembayaran Listrik Pascabayar</p>
            <p>Jl. Listrik Raya No. 1, Jakarta</p>
        </div>

        <div class="info-row">
            <div class="info-box">
                <h3>DATA PELANGGAN</h3>
                <table>
                    <tr>
                        <td>No. Pelanggan</td>
                        <td><strong><?= $tagihan['no_pelanggan'] ?></strong></td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td><?= $tagihan['nama'] ?></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td><?= $tagihan['alamat'] ?></td>
                    </tr>
                    <tr>
                        <td>Daya</td>
                        <td><?= number_format($tagihan['daya_listrik']) ?> Watt</td>
                    </tr>
                </table>
            </div>

            <div class="info-box">
                <h3>DATA TAGIHAN</h3>
                <table>
                    <tr>
                        <td>ID Tagihan</td>
                        <td><strong>#<?= str_pad($tagihan['id_tagihan'], 6, '0', STR_PAD_LEFT) ?></strong></td>
                    </tr>
                    <tr>
                        <td>Periode</td>
                        <td>
                            <?php
                            $bulanNama = [
                                1 => 'Januari',
                                2 => 'Februari',
                                3 => 'Maret',
                                4 => 'April',
                                5 => 'Mei',
                                6 => 'Juni',
                                7 => 'Juli',
                                8 => 'Agustus',
                                9 => 'September',
                                10 => 'Oktober',
                                11 => 'November',
                                12 => 'Desember'
                            ];
                            ?>
                            <?= $bulanNama[$tagihan['bulan']] ?> <?= $tagihan['tahun'] ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Jatuh Tempo</td>
                        <td><?= date('d/m/Y', strtotime($tagihan['tanggal_jatuh_tempo'])) ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal Cetak</td>
                        <td><?= date('d/m/Y H:i') ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="calculation">
            <table>
                <thead>
                    <tr>
                        <th>Uraian</th>
                        <th style="text-align: right;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Meter Awal</td>
                        <td style="text-align: right;"><?= number_format($tagihan['meter_awal'], 0, ',', '.') ?> kWh</td>
                    </tr>
                    <tr>
                        <td>Meter Akhir</td>
                        <td style="text-align: right;"><?= number_format($tagihan['meter_akhir'], 0, ',', '.') ?> kWh</td>
                    </tr>
                    <tr>
                        <td>Pemakaian (kWh)</td>
                        <td style="text-align: right;"><?= number_format($tagihan['total_kwh'], 0, ',', '.') ?> kWh</td>
                    </tr>
                    <tr>
                        <td>Tarif per kWh</td>
                        <td style="text-align: right;">Rp <?= number_format($tagihan['tarif_per_kwh'], 0, ',', '.') ?></td>
                    </tr>
                    <tr class="total-row">
                        <td><strong>TOTAL TAGIHAN</strong></td>
                        <td style="text-align: right;"><strong>Rp <?= number_format($tagihan['jumlah_bayar'], 0, ',', '.') ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="status <?= $tagihan['status'] === 'LUNAS' ? 'lunas' : 'belum' ?>">
            <?php if ($tagihan['status'] === 'LUNAS'): ?>
                    <h2>✓ LUNAS</h2>
                    <p>Dibayar pada: <?= date('d/m/Y H:i', strtotime($tagihan['tanggal_bayar'])) ?></p>
            <?php else: ?>
                    <h2>⏳ BELUM BAYAR</h2>
                    <p>Harap segera melakukan pembayaran sebelum jatuh tempo</p>
            <?php endif; ?>
        </div>

        <div class="footer">
            <div class="footer-box">
                <p>Pelanggan,</p>
                <p class="sign-line"><?= $tagihan['nama'] ?></p>
            </div>
            <div class="footer-box">
                <p>Petugas,</p>
                <p class="sign-line">( __________________ )</p>
            </div>
        </div>
    </div>

    <div class="text-center no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()"
            style="padding: 10px 30px; font-size: 16px; cursor: pointer; background: #1a1a2e; color: #fff; border: none; border-radius: 5px;">
            🖨️ Cetak Tagihan
        </button>
        <button onclick="window.close()"
            style="padding: 10px 30px; font-size: 16px; cursor: pointer; background: #666; color: #fff; border: none; border-radius: 5px; margin-left: 10px;">
            ✕ Tutup
        </button>
    </div>
</body>

</html>
