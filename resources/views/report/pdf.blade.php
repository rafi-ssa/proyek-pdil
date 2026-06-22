<!DOCTYPE html>

<html>

<head>

    <style>
        body {

            font-family: DejaVu Sans;

            font-size: 12px;

        }

        table {

            width: 100%;

            border-collapse: collapse;

        }

        table,
        th,
        td {

            border: 1px solid black;

        }

        th {

            background: #ddd;

            padding: 5px;

        }

        td {

            padding: 5px;

        }
    </style>

</head>

<body>

    <h2 align="center">

        LAPORAN SPBU

    </h2>

    <h3>

        Data Stok BBM

    </h3>

    <table>

        <tr>

            <th>No</th>

            <th>Jenis</th>

            <th>Total</th>

            <th>Kapasitas</th>

        </tr>

        @foreach($stok as $s)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $s->jenis_bbm }}</td>

            <td>{{ $s->total_stok }}</td>

            <td>{{ $s->kapasitas_tangki }}</td>

        </tr>

        @endforeach

    </table>

</body>

</html>