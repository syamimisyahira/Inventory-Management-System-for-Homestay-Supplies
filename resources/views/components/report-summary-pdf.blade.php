@if($type == 'Inventory Report')

<h3>Inventory Summary</h3>
@php
    $categories = ['Cleaning','Food Supplies','Kitchen','Linen','Toiletries'];
@endphp

@foreach($categories as $category)
    <p>{{ $category }}: {{ $records->where('category', $category)->sum('quantity') }} item(s)</p>
@endforeach
<hr>
<p>Total Items: {{ $records->sum('quantity') }}</p>
<p>Total Inventory Record: {{ $records->count() }}</p>

@endif


@if($type == 'Purchase Report')

<h3>Purchase Summary</h3>
@foreach($suppliers as $supplier)
    <p>{{ $supplier->supplier_name }}: {{ $records->where('supplier_id', $supplier->supplier_id)->sum('quantity_purchased') }} item(s)</p>
@endforeach
<hr>
<p>Total Quantity Purchased: {{ $records->sum('quantity_purchased') }} item(s)</p>
<p>Total Purchase Cost: RM {{ number_format($records->sum('purchase_cost'),2) }}</p>
<p>Total Purchases: {{ $records->count() }}</p>
@endif


@if($type == 'Stock In Report')

<h3>Stock In Summary</h3>
@foreach($suppliers as $supplier)
    <p>{{ $supplier->supplier_name }}: {{ $records->where('supplier_id', $supplier->supplier_id)->sum('quantity_added') }} item(s)</p>
@endforeach
<hr>
<p>Total Quantity Added: {{ $records->sum('quantity_added') }}</p>
<p>Total Stock In Transactions: {{ $records->count() }}</p>

@endif


@if($type == 'Stock Out Report')

<h3>Stock Out Summary</h3>
@if(request('unit') == 'All')
    @foreach($homestays as $homestay)
        <p>{{ $homestay->unit_name }}: {{ $records->where('homestay_unit_id', $homestay->homestay_unit_id)->sum('quantity_used') }} item(s)</p>
    @endforeach
    <hr>
    <p>Total Quantity Used: {{ $records->sum('quantity_used') }}</p>
    <p>Total Stock Out: {{ $records->count() }}</p>
@else
    @php
        $selectedUnit = $homestays->where('homestay_unit_id', request('unit'))->first();
    @endphp
    <p>Total Quantity Used for Unit {{ $selectedUnit->unit_name }}: {{ $records->sum('quantity_used') }} item(s)</p>
    <p>Total Stock Out: {{ $records->count() }}</p>
@endif

@endif


@if($type == 'Damage/Missing Report')

<h3>Damage & Missing Summary</h3>

<p>Damaged: {{ $records->where('report_type','Damaged')->sum('quantity') }} item(s)</p>
<p>Missing: {{ $records->where('report_type','Missing')->sum('quantity') }} item(s)</p>
<hr>
<p>Total Damaged/Missing: {{ $records->sum('quantity') }} item(s)</p>
<p>Total Report: {{ $records->count() }}</p>

@endif