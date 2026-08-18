<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Mini Cashflow Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            color: #172033;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 35px 20px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            color: #6b7280;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
        }

        .card-title {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .card-value {
            font-size: 24px;
            font-weight: bold;
        }

        .income {
            color: #15803d;
        }

        .expense {
            color: #dc2626;
        }

        .balance {
            color: #2563eb;
        }

        .content {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
        }

        .panel h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        .form-control:focus {
            border-color: #2563eb;
        }

        .error {
            margin-top: 5px;
            color: #dc2626;
            font-size: 13px;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 11px 18px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-primary {
            width: 100%;
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .filter {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            align-items: end;
        }

        .filter-group {
            flex: 1;
        }

        .filter label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .btn-filter {
            background: #111827;
            color: white;
        }

        .btn-reset {
            background: #e5e7eb;
            color: #111827;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 14px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            text-align: left;
            padding: 13px;
            font-size: 13px;
            color: #475569;
        }

        td {
            padding: 13px;
            border-top: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .row-masuk {
            background: #ecfdf5;
        }

        .row-keluar {
            background: #fef2f2;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-masuk {
            background: #bbf7d0;
            color: #166534;
        }

        .badge-keluar {
            background: #fecaca;
            color: #991b1b;
        }

        .btn-delete {
            background: #ef4444;
            color: white;
            padding: 7px 10px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #6b7280;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .filter {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- HEADER --}}
    <div class="header">
        <h1>Mini Cashflow Dashboard</h1>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- SUMMARY --}}
    <div class="cards">

        <div class="card">
            <div class="card-title">
                Total Masuk
            </div>

            <div class="card-value income">
                Rp {{ number_format($totalMasuk, 0, ',', '.') }}
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                Total Keluar
            </div>

            <div class="card-value expense">
                Rp {{ number_format($totalKeluar, 0, ',', '.') }}
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                Saldo Akhir
            </div>

            <div class="card-value balance">
                Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
            </div>
        </div>

    </div>


    <div class="content">

        {{-- FORM INPUT --}}
        <div class="panel">

            <h2>Tambah Transaksi</h2>

            <form action="{{ route('transaksi.store') }}"
                  method="POST">

                @csrf

                <div class="form-group">

                    <label>
                        Nama Transaksi
                    </label>

                    <input
                        type="text"
                        name="nama_transaksi"
                        class="form-control"
                        placeholder="Contoh: Gaji Bulanan"
                        value="{{ old('nama_transaksi') }}"
                    >

                    @error('nama_transaksi')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>
                        Jenis Transaksi
                    </label>

                    <select
                        name="jenis"
                        class="form-control"
                    >

                        <option value="">
                            -- Pilih Jenis --
                        </option>

                        <option
                            value="masuk"
                            {{ old('jenis') == 'masuk' ? 'selected' : '' }}
                        >
                            Uang Masuk
                        </option>

                        <option
                            value="keluar"
                            {{ old('jenis') == 'keluar' ? 'selected' : '' }}
                        >
                            Uang Keluar
                        </option>

                    </select>

                    @error('jenis')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>
                        Nominal
                    </label>

                    <input
                        type="number"
                        name="nominal"
                        class="form-control"
                        placeholder="Contoh: 50000"
                        min="1"
                        value="{{ old('nominal') }}"
                    >

                    @error('nominal')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="{{ old('tanggal', date('Y-m-d')) }}"
                    >

                    @error('tanggal')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    + Tambah Transaksi
                </button>

            </form>

        </div>


        {{-- RIWAYAT --}}
        <div class="panel">

            <h2>Riwayat Transaksi</h2>

            {{-- FILTER --}}
            <form
                action="{{ route('transaksi.index') }}"
                method="GET"
                class="filter"
            >

                <div class="filter-group">

                    <label>
                        Bulan
                    </label>

                    <select
                        name="bulan"
                        class="form-control"
                    >

                        <option value="">
                            Semua Bulan
                        </option>

                        @for($i = 1; $i <= 12; $i++)

                            <option
                                value="{{ $i }}"
                                {{ $bulan == $i ? 'selected' : '' }}
                            >
                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                            </option>

                        @endfor

                    </select>

                </div>


                <div class="filter-group">

                    <label>
                        Tahun
                    </label>

                    <input
                        type="number"
                        name="tahun"
                        class="form-control"
                        placeholder="Contoh: 2026"
                        value="{{ $tahun }}"
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-filter"
                >
                    Filter
                </button>

                <a
                    href="{{ route('transaksi.index') }}"
                    class="btn-reset"
                >
                    Reset
                </a>

            </form>


            {{-- TABLE --}}
            <div class="table-wrapper">

                <table>

                    <thead>

                    <tr>
                        <th>No</th>
                        <th>Nama Transaksi</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>

                    </thead>

                    <tbody>

                    @forelse($transaksi as $item)

                        <tr class="{{ $item->jenis == 'masuk' ? 'row-masuk' : 'row-keluar' }}">

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $item->nama_transaksi }}
                            </td>

                            <td>

                                @if($item->jenis == 'masuk')

                                    <span class="badge badge-masuk">
                                        Masuk
                                    </span>

                                @else

                                    <span class="badge badge-keluar">
                                        Keluar
                                    </span>

                                @endif

                            </td>

                            <td>
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $item->tanggal->format('d/m/Y') }}
                            </td>

                            <td>

                                <form
                                    action="{{ route('transaksi.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="empty"
                            >
                                Belum ada transaksi.
                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>

</html>