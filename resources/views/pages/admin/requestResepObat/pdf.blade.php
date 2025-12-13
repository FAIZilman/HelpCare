<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <style>
        body {
            font-family: sans-serif;
            color: #333;
            font-size: 12px;
        }

        .title {
            font-size: 26px;
            font-weight: 300;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 11px;
            color: #888;
            margin-bottom: 8px;
        }

        .section {
            border: 1px solid #eee;
            padding: 12px;
            border-radius: 9px;
            margin-bottom: 18px;
        }

        .badge {
            padding: 6px 10px;
            font-size: 12px;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
        }

        .status-green {
            background: #e0f8f1;
            color: #0a8f6a;
            border: 1px solid #b5e6d8;
        }

        .status-red {
            background: #ffe4e4;
            color: #c93030;
            border: 1px solid #ffb5b5;
        }

        .badge-blue {
            background: #e6f3ff;
            color: #1976d2;
            border: 1px solid #c5e1ff;
        }

        .item-obat {
            border: 1px solid #e6e6e6;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .block {
            margin-bottom: 14px;
        }

        .label {
            font-size: 11px;
            color: #777;
        }

        .value {
            font-size: 13px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
    </style>

    <div>
        <div class="subtitle">Dashboard / Resep / <b>Request #{{ $request->id }}</b></div>
        <div class="header">
            <div class="title">Detail Request</div>
            <div class="label">Diajukan: <b>{{ $request->created_at->format('d M Y') }}</b></div>
        </div>

        <!-- STATUS -->
        <div class="section">
            <div class="header">
                <div class="label">Status Request</div>
                <div class="label">Update: {{ $request->updated_at->format('H:i') }} WITA</div>
            </div>

            <div class="badge badge-blue">
                {{ strtoupper($request->status) }}
            </div>

            <div class="block" style="margin-top:10px;">
                <div class="label">Dokter Penanggung Jawab</div>
                <div class="value">{{ $request->dokter->nama ?? '-' }}</div>
            </div>
        </div>

        <!-- INSTRUKSI -->
        <div class="section">
            <div class="title" style="font-size:17px;">Instruksi Medis</div>
            <div class="value" style="margin-bottom:7px;">DIAGNOSA: {{ $request->diagnosa }}</div>
            <blockquote style="background:#fafafa; padding:8px; border-left:3px solid #ccc; font-style:italic;">
                <b>Catatan:</b> {{ $request->catatan }}
            </blockquote>
        </div>

        <!-- OBAT -->
        {{-- <div class="section">
            <div class="title" style="font-size:17px; margin-bottom:6px;">Daftar Obat</div>

            @foreach($request->obat as $o)
            <div class="item-obat">
                <div style="display:flex; justify-content:space-between;">
                    <div>
                        <b>{{ $o->nama_obat }}</b> <br>
                        <span class="label">{{ $o->aturan_pakai }}</span>
                    </div>
                    <div style="text-align:right;">
                        <span class="value">{{ $o->jumlah }} {{ $o->satuan }}</span><br>
                        @if($o->stok > 0)
                        <span class="label" style="color:green;">Stok Aman</span>
                        @else
                        <span class="label" style="color:red;">Stok Kosong</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div> --}}

        <!-- PASIEN + DETAIL REQUEST (DUA KOLOM) -->
        <table>
            <tr>
                <td width="50%">
                    <div class="section">
                        <div class="title" style="font-size:16px;">Data Pasien</div>
                        <div class="block"><span class="label">Nama</span><br><span class="value">{{
                                $request->pasien->name }}</span></div>
                        <div class="block"><span class="label">Email</span><br><span class="value">{{
                                $request->pasien->email }}</span></div>
                        <div class="block"><span class="label">ID Pasien</span><br><span class="value">PSN-{{
                                $request->pasien->id }}</span></div>
                    </div>
                </td>

                <td width="50%">
                    <div class="section">
                        <div class="title" style="font-size:16px;">Detail Request</div>
                        <div class="block"><span class="label">Keluhan Utama</span>
                            <blockquote
                                style="background:#fff0f0; padding:8px; border:1px solid #ffc7c7; border-radius:6px;">
                                {{ $request->keluhan }}
                            </blockquote>
                        </div>
                        <div class="block"><span class="label">Alasan Request</span>
                            <blockquote
                                style="background:#fafafa; padding:8px; border:1px solid #dedede; border-radius:6px;">
                                {{ $request->alasan }}
                            </blockquote>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

</body>

</html>