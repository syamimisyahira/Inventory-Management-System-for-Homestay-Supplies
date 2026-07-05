<!DOCTYPE html>
<html>
<head>
    <title>{{ $type }}</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: black;
        }

        .report-header{
            width: 100%;
            margin-bottom: 30px;
        }

        .logo{
            width: 90px;
        }

        .report-title{
            text-align: center;
            margin-top: -50px;
        }

        .report-title h1{
            margin: 0;
            font-size: 28px;
        }

        .report-date{
            width: 100%;
            margin-top: 40px;
            margin-bottom: 20px;
        }

        .left-date{
            float: left;
        }

        .right-date{
            float: right;
            text-align: right;
            line-height: 1.8;
        }

        .clear{
            clear: both;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td{
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th{
            background: #e5e5e5;
        }

        .summary-section{
            margin-top: 30px;
        }

        .summary-section h3{
            margin-bottom: 15px;
        }

        .summary-section p{
            margin: 8px 0;
        }

        .footer-section{
            margin-top: 40px;
            padding-top: 10px;
            border-top: 1px solid black;
        }

        hr{
            margin: 20px 0;
        }
    </style>
</head>

<body>

<div class="report-header">
    <img src="{{ public_path('images/logo.jpeg') }}" class="logo">
    <div class="report-title">
        <h1>{{ $type }}</h1>
    </div>
</div>


<div class="report-date">
    <div class="left-date">
        {{ request('month') ? date('F', mktime(0,0,0,request('month'),1)) : 'All Months' }}
        {{ request('year') }}
    </div>

    <div class="right-date">
        Date:<br>

        From:
        1/{{ request('month') }}/{{ request('year') }}<br>

        To:
        {{ date('t', strtotime(request('year').'-'.request('month').'-01')) }}/{{ request('month') }}/{{ request('year') }}
    </div>
</div>

<div class="clear"></div>

@if($records->count() > 0)
<table>
    <thead>
        <tr>
            @if($type == 'Inventory Report')
                <th>Item ID</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Minimum Quantity</th>
            @endif

            @if($type == 'Purchase Report')
                <th>Purchase ID</th>
                <th>Item Name</th>
                <th>Quantity</th>
                <th>Cost (RM)</th>
                <th>Date</th>
                <th>Supplier</th>
            @endif

            @if($type == 'Stock In Report')
                <th>Stock In ID</th>
                <th>Item Name</th>
                <th>Quantity Added</th>
                <th>Date</th>
                <th>Supplier</th>
                <th>Recorded By</th>
            @endif

            @if($type == 'Stock Out Report')
                <th>Stock Out ID</th>
                <th>Item Name</th>
                <th>Quantity Used</th>
                <th>Homestay Unit</th>
                <th>Date</th>
                <th>Recorded By</th>
            @endif

            @if($type == 'Damage/Missing Report')
                <th>Report ID</th>
                <th>Item Name</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Date</th>
                <th>Reported By</th>
            @endif
        </tr>
    </thead>

    <tbody>
        @foreach($records as $record)
        <tr>
            @if($type == 'Inventory Report')
                <td>{{ $record->item_id }}</td>
                <td>{{ $record->item_name }}</td>
                <td>{{ $record->category }}</td>
                <td>{{ $record->quantity }}</td>
                <td>{{ $record->minimum_quantity }}</td>
            @endif

            @if($type == 'Purchase Report')
                <td>{{ $record->purchase_id }}</td>
                <td>{{ $record->item_name }}</td>
                <td>{{ $record->quantity_purchased }}</td>
                <td>{{ $record->purchase_cost }}</td>
                <td>{{ $record->purchase_date }}</td>
                <td>{{ $record->supplier_name }}</td>
            @endif

            @if($type == 'Stock In Report')
                <td>{{ $record->stock_in_id }}</td>
                <td>{{ $record->inventory->item_name ?? '-' }}</td>
                <td>{{ $record->quantity_added }}</td>
                <td>{{ $record->stock_in_date }}</td>
                <td>{{ $record->supplier->supplier_name ?? '-' }}</td>
                <td>{{ $record->recorded_by }}</td>
            @endif

            @if($type == 'Stock Out Report')
                <td>{{ $record->stock_out_id }}</td>
                <td>{{ $record->inventory->item_name ?? '-' }}</td>
                <td>{{ $record->quantity_used }}</td>
                <td>{{ $record->homestay->unit_name ?? '-' }}</td>
                <td>{{ $record->stock_out_date }}</td>
                <td>{{ $record->recorded_by }}</td>
            @endif

            @if($type == 'Damage/Missing Report')
                <td>{{ $record->damage_report_id }}</td>
                <td>{{ $record->item_name }}</td>
                <td>{{ $record->report_type }}</td>
                <td>{{ $record->quantity }}</td>
                <td>{{ $record->report_date }}</td>
                <td>{{ $record->reported_by }}</td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>

<div class="summary-section">
    @include('components.report-summary-pdf')
</div>

@else

<p>No records found.</p>

@endif


<div class="footer-section">
    <p><strong>Reported By:</strong> {{ session('user_name') }}</p>
</div>

</body>
</html>