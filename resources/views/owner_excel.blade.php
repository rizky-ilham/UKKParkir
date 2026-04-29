<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
table {
    border-collapse: collapse;
    width: 100%;
}

th, td {
    border: 1px solid black;
    padding: 8px;
    text-align: center;
}

table th {
    background: #93c5fd;
    color: black;
}

.total {
    font-weight: bold;
    background: #f2f2f2;
}
</style>
</head>

<body>

<h3>Laporan Transaksi Parkir</h3>

<table>
    <thead>
        <tr>
            <th>ID Kartu</th>
            <th>Jam Masuk</th>
            <th>Jam Keluar</th>
            <th>Durasi</th>
            <th>Biaya</th>
        </tr>
    </thead>

    <tbody>
        @php $total = 0; @endphp

        @foreach($data as $d)
        <tr>
            <td style="mso-number-format:'\@'">{{ $d->card_id }}</td>
            <td>{{ \Carbon\Carbon::parse($d->checkin_time)->format('d/m/Y H:i') }}</td>
            <td>{{ \Carbon\Carbon::parse($d->checkout_time)->format('d/m/Y H:i') }}</td>
            <td>{{ $d->duration }} jam</td>
            <td>Rp {{ number_format($d->fee) }}</td>
        </tr>

        @php $total += $d->fee; @endphp
        @endforeach

        <!-- TOTAL -->
        <tr class="total">
            <td colspan="4">TOTAL</td>
            <td>Rp {{ number_format($total) }}</td>
        </tr>

    </tbody>
</table>

</body>
</html>