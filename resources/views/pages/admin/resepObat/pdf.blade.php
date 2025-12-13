<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Resep Obat</title>
    <style>
        :root {
            /* Warna Utama */
            --color-blue-primary: #1e40af;
            /* Blue 800 */
            --color-blue-accent: #3b82f6;
            /* Blue 600 */
            --color-neutral-dark: #1f2937;
            /* Gray 800 (for titles) */
            --color-neutral-medium: #6b7280;
            /* Gray 500 (for labels/ID) */
            --color-text: #374151;
            /* Gray 700 (for body text) */
            --color-gray-900: #111827;
            /* Gray 900 (for bold values) */

            /* Warna Aksen */
            --color-red: #dc2626;
            /* Red 600 */
            --color-green: #10b981;
            /* Green 600 */
            --color-yellow: #f59e0b;
            /* Yellow 600 */
            --color-indigo-600: #4f46e5;
            --color-indigo-700: #4338ca;
        }

        /* ---------------------------------- */
        /* 1. KARTU UTAMA (detail-card) */
        /* ---------------------------------- */
        .detail-card {
            max-width: 42rem;
            /* max-w-2xl */
            margin-left: auto;
            margin-right: auto;
            background-color: #ffffff;
            border-radius: 1rem;
            /* rounded-2xl */
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            /* shadow-2xl */
            overflow: hidden;
            padding: 1.75rem;
            /* p-7 */
            border: 1px solid #f3f4f6;
            /* border border-gray-100 */
        }

        @media (min-width: 1024px) {
            .detail-card {
                padding: 2rem;
                /* lg:p-8 */
            }
        }

        /* Header */
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
            /* border-b border-gray-200 */
        }

        .header-title {
            font-size: 1.25rem;
            /* text-xl */
            font-weight: 700;
            /* font-bold */
            color: var(--color-neutral-dark);
            letter-spacing: 0.05em;
            /* tracking-wide */
        }

        .header-id {
            font-size: 0.875rem;
            /* text-sm */
            color: var(--color-neutral-medium);
            /* text-gray-500 */
        }

        /* ---------------------------------- */
        /* 2. RINGKASAN ANTRIAN DAN STATUS */
        /* ---------------------------------- */
        .antrian-highlight-container {
            margin-bottom: 2rem;
            /* mb-8 */
            padding: 1.25rem;
            /* p-5 */
            background-color: #eff6ff;
            /* bg-blue-50 */
            border-radius: 0.75rem;
            /* rounded-xl */
            border: 1px solid #bfdbfe;
            /* border border-blue-200 */
        }

        .antrian-flex-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
            /* mb-4 */
        }

        .antrian-label {
            font-size: 0.875rem;
            /* text-sm */
            font-weight: 500;
            color: var(--color-blue-accent);
            /* text-blue-600 */
        }

        .antrian-number {
            font-size: 2.25rem;
            /* text-4xl */
            font-weight: 800;
            /* font-extrabold */
            color: var(--color-blue-primary);
            /* text-blue-800 */
            line-height: 1;
            /* leading-none */
        }

        .status-right {
            text-align: right;
        }

        .antrian-label-status {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--color-neutral-medium);
            margin-bottom: 0.25rem;
            /* mb-1 */
        }

        /* Status Label Umum */
        .status-label {
            padding: 0.25rem 1rem;
            border-radius: 9999px;
            /* rounded-full */
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        /* Status: Processed (Green) - text-green-500, bg-green-800/20 */
        .status-processed {
            background-color: rgba(4, 120, 87, 0.2);
            color: var(--color-green);
        }

        /* Status: Pending (Yellow) - text-yellow-800, bg-yellow-500/30 */
        .status-pending {

            background-color: rgba(250, 204, 21, 0.3);
            color: #92400e;
            /* Yellow 800 */
        }

        /* Status: Lainnya (Red/Cancelled) - text-red-500, bg-red-600/30 */
        .status-cancelled {
            background-color: rgba(220, 38, 38, 0.3);
            color: var(--color-red);
        }

        .antrian-detail-footer {
            /* space-y-2 text-sm pt-4 border-t border-blue-200 */
            padding-top: 1rem;
            border-top: 1px solid #bfdbfe;
            font-size: 0.875rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .detail-row {
            /* flex justify-between */
            display: flex;
            justify-content: space-between;
        }

        .detail-label {
            font-weight: 600;
            /* font-semibold */
            color: var(--color-text);
            /* text-gray-700 */
        }

        .detail-value {
            color: var(--color-gray-900);
            /* text-gray-900 */
            font-weight: 500;
            /* font-medium */
        }

        .detail-date {
            color: #4b5563;
            /* text-gray-600 */
        }

        /* ---------------------------------- */
        /* 3. DETAIL RESEP OBAT */
        /* ---------------------------------- */
        .resep-section {
            padding-top: 0.5rem;
            /* pt-2 */
        }

        .resep-header {
            font-size: 1.125rem;
            /* text-lg */
            font-weight: 700;
            color: var(--color-neutral-dark);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }

        .resep-list-container {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            /* space-y-6 */
        }

        .obat-item {
            /* p-4 bg-gray-50 rounded-lg border border-gray-200 */
            padding: 1rem;
            background-color: #f9fafb;
            border-radius: 0.5rem;
            border: 1px solid #e5e7eb;
        }

        .obat-name {
            /* text-base font-extrabold text-red-600 mb-2 truncate */
            font-size: 1rem;
            font-weight: 800;
            color: var(--color-red);
            margin-bottom: 0.5rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .obat-grid-detail {
            /* grid grid-cols-2 gap-x-4 gap-y-2 text-sm */
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
            font-size: 0.875rem;
        }

        .grid-item {
            /* col-span-1 (default) */
            grid-column: span 1 / span 1;
        }

        .full-width {
            /* col-span-2 */
            grid-column: span 2 / span 2;
        }

        .item-label {
            font-weight: 500;
            color: var(--color-neutral-medium);
            /* text-gray-500 */
        }

        .item-value {
            font-weight: 700;
            color: var(--color-gray-900);
            /* text-gray-900 */
        }

        .expire-date {
            color: var(--color-green);
            /* text-green-600 */
        }

        /* Instruksi Box */
        .instruction-box {
            /* col-span-2 mt-2 pt-2 border-t border-gray-300 */
            margin-top: 0.5rem;
            padding-top: 0.5rem;
            border-top: 1px solid #d1d5db;
            /* border-t border-gray-300 */
        }

        .instruction-label {
            font-weight: 500;
            color: #4b5563;
            /* text-gray-600 */
        }

        .instruction-text {
            /* italic text-gray-700 mt-1 */
            font-style: italic;
            color: var(--color-text);
            margin-top: 0.25rem;
        }

        /* ---------------------------------- */
        /* 4. FOOTER AKSI (CTA) */
        /* ---------------------------------- */
        .card-footer {
            /* pt-6 mt-6 border-t border-gray-200 */
            padding-top: 1.5rem;
            margin-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        .cta-link {
            /* text-center inline-block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 rounded-lg text-base transition duration-300 shadow-md */
            display: inline-block;
            text-align: center;
            width: 100%;
            background-color: var(--color-indigo-600);
            color: #ffffff;
            font-weight: 500;
            padding: 0.625rem 1rem;
            /* py-2.5 */
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: background-color 0.3s;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            cursor: pointer;
        }

        .cta-link:hover {
            background-color: var(--color-indigo-700);
        }
    </style>
</head>

<body>
    <div class="detail-card">

        <div class="card-header">
            <h2 class="header-title">
                Detail Konsultasi & Resep Obat
            </h2>
            <span class="header-id">ID</span>
        </div>

        <div class="antrian-highlight-container">
            <div class="antrian-flex-top">
                <div>
                    <p class="antrian-label">Nomor Antrian</p>
                    <p class="antrian-number">
                        {{ str_pad($resep->nomor_antrian, 3, '0', STR_PAD_LEFT) }}
                    </p>
                </div>

                <div class="status-right">
                    <p class="antrian-label-status">Status Antrian</p>
                    {{-- Logika status PHP tetap ada di sini untuk menentukan kelas CSS yang benar --}}
                    @if ($resep->status == 'processed')
                    <div class="status-label status-processed">
                        {{ strtoupper($resep->status) }}
                    </div>
                    @elseif($resep->status == 'pending')
                    <div class="status-label status-pending">
                        {{ strtoupper($resep->status) }}
                    </div>
                    @else
                    <div class="status-label status-cancelled">
                        {{ strtoupper($resep->status) }}
                    </div>
                    @endif
                </div>
            </div>

            <div class="antrian-detail-footer">
                <div class="detail-row">
                    <span class="detail-label">Dokter Konsultasi:</span>
                    <span class="detail-value">Dr. {{ auth()->user()->name }}, Sp.PD</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Tanggal Dibuat: </span>
                    <span class="detail-date">{{ $resep->created_at->format('d F Y') }}</span>
                </div>
            </div>
        </div>

        <div class="resep-section">
            <h4 class="resep-header">
                💊 Detail Resep Obat
            </h4>

            <div class="resep-list-container">
                <div class="obat-item">
                    <p class="obat-name">
                        {{ $resep->medicine_name }}
                    </p>

                    <div class="obat-grid-detail">

                        <div class="grid-item">
                            <span class="item-label">Jumlah Obat:</span>
                            <span class="item-value"> {{ $resep->quantity }}</span>
                        </div>
                        <div class="grid-item">
                            <span class="item-label">Dosis:</span>
                            <span class="item-value"> {{ $resep->dosis }}</span>
                        </div>

                        <div class="grid-item full-width">
                            <span class="item-label">Kadaluarsa:</span>
                            <span class="item-value expire-date"> {{ date('d F Y',strtotime($resep->expiration_date))
                                }}</span>
                        </div>

                        <div class="grid-item full-width instruction-box">
                            <span class="instruction-label">Instruksi Dokter:</span>
                            <p class="instruction-text">
                                "{{ $resep->instructions }}"
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <a href="{{ route('dokter.resepObat.pdf', ['id' => Crypt::encrypt($resep->id)]) }}" class="cta-link">
                Cetak Resep
            </a>
        </div>
    </div>
</body>

</html>