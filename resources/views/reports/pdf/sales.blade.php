<!DOCTYPE html>
<html>

<head>
    <title>Sales Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            font-size: 14px;
            margin-bottom: 25px;
            color: #7f8c8d;
        }

        .header-box {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        table th {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            text-align: left;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .total-box {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
        }

        .badge {
            padding: 4px 8px;
            background: #27ae60;
            color: white;
            border-radius: 5px;
            font-size: 11px;
        }
    </style>

</head>

<body>

    <div class="header-box">
        <h1>SALES REPORT</h1>
        <div class="subtitle">
            Laporan Penjualan Sistem SCM<br>
            Generated: {{ date('d M Y H:i') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>SO Number</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>
                    <td>{{ $sale->so_number }}</td>
                    <td>
                        <span class="badge">{{ $sale->status }}</span>
                    </td>
                    <td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-box">
        Total Data: {{ $sales->count() }}
    </div>

</body>

</html>
