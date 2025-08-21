<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Parking Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            text-align: center;
        }

        .receipt {
            width: 300px;
            margin: 0 auto;
            border: 2px solid #333;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .header {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .info {
            font-size: 14px;
            color: #666;
        }

        .details {
            margin-top: 20px;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .total {
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">Car Parking Receipt</div>
        <div class="info">
            University of Southeastern Philippines<br>
            Apokon Road, Tagum City, Davao Del Norte, 8100<br>
            Phone: 0<br>
            Email:
        </div>
        <div class="details">
            <div class="detail">
                <span>Date:</span>
                <span>{{$out}}</span>
            </div>
            <div class="detail">
                <span>Receipt #:</span>
                <span>{{$rid}}</span>
            </div>
            <div class="detail">
                <span>Vehicle Plate:</span>
                <span>{{$plate}}</span>
            </div>
            <div class="detail">
                <span>Duration:</span>
                <span>{{$duration}} hours</span>
            </div>
            <div class="detail">
                <span>Parking Fee:</span>
                <span>P {{$charge}}.00 per hour</span>
            </div>
        </div>
        <div class="total">
            <span>Total:</span>
            <span>P {{$total}}.00</span>
        </div>
    </div>
</body>
</html>
