<!DOCTYPE html>
<html>
<head>
    <title>Struk Parkir</title>
    <style>
        body {
            font-family: monospace;
            background: white;
            margin: 0;
            padding: 0;
        }

        .box {
            width: 260px;
            margin: auto;
            padding: 12px;
        }

        h3 {
            margin: 8px 0;
            font-size: 18px;
            letter-spacing: 1px;
        }

        h4 {
            margin: 10px 0;
            font-size: 16px;
        }

        p {
            margin: 6px 0;
            font-size: 13px;
        }

        .center {
            text-align: center;
        }

        .row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin: 5px 0; 
        }

        hr {
            border: none;
            border-top: 1px dashed black;
            margin: 10px 0; 
        }

        .total {
            font-size: 15px;
            font-weight: bold;
            margin-top: 8px;
        }

        .footer {
            margin-top: 12px;
            font-size: 12px;
        }
    </style>
</head>

<body onload="window.print()">

<div class="box">

    <div class="center">
        <h3>SMART PARKING</h3>
        <p>Struk Parkir</p>
    </div>

    <hr>

    <div>
        <div class="row">
            <span>ID</span>
            <span>{{ $data->card_id }}</span>
        </div>

        <div class="row">
            <span>Masuk</span>
            <span>{{ $data->checkin_time }}</span>
        </div>

        <div class="row">
            <span>Keluar</span>
            <span>{{ $data->checkout_time }}</span>
        </div>

        <div class="row">
            <span>Durasi</span>
            <span>{{ $data->duration }} jam</span>
        </div>
    </div>

    <hr>

    <div class="row total">
        <span>Total</span>
        <span>Rp {{ number_format($data->fee) }}</span>
    </div>

    <hr>

    <div class="center footer">
        <p>Terima Kasih </p>
    </div>

</div>

</body>
</html>