@if($type == 'Inventory Report')

<h3>Inventory Summary</h3>
<hr>
@php
    $categories = ['Cleaning','Food Supplies','Kitchen','Linen','Toiletries'];
@endphp

@foreach($categories as $category)
    <p><strong>{{ $category }}:</strong> {{ $records->where('category', $category)->sum('quantity') }} item(s)</p>
@endforeach

<hr>
<p><strong>Total Items:</strong> {{ $records->sum('quantity') }}</p>
<hr>
<p><strong>Total Inventory Record:</strong> {{ $records->count() }}</p>

@endif


@if($type == 'Purchase Report')

<h3>Purchase Summary</h3>
<hr>
@foreach($suppliers as $supplier)
    <p>
        <strong>{{ $supplier->supplier_name }}:</strong>
        {{ $records->where('supplier_id', $supplier->supplier_id)->sum('quantity_purchased') }} item(s)
    </p>
@endforeach
<hr>
<p><strong>Total Quantity Purchased:</strong> {{ $records->sum('quantity_purchased') }} item(s)</p>
<p><strong>Total Purchase Cost:</strong> RM {{ number_format($records->sum('purchase_cost'),2) }}</p>
<hr>
<p><strong>Total Purchases:</strong> {{ $records->count() }}</p>
@endif


@if($type == 'Stock In Report')

<h3>Stock In Summary</h3>
<hr>
@foreach($suppliers as $supplier)
    <p>
        <strong>{{ $supplier->supplier_name }}:</strong>
        {{ $records->where('supplier_id', $supplier->supplier_id)->sum('quantity_added') }} item(s)
    </p>
@endforeach
<hr>
<p><strong>Total Quantity Added:</strong> {{ $records->sum('quantity_added') }}</p>
<hr>
<p><strong>Total Stock In Transactions:</strong> {{ $records->count() }}</p>
@endif


@if($type == 'Stock Out Report')

<h3>Stock Out Summary</h3>
<hr>
@if(request('unit') == 'All')
    @foreach($homestays as $homestay)
        <p><strong>{{ $homestay->unit_name }}:</strong> {{ $records->where('homestay_unit_id', $homestay->homestay_unit_id)->sum('quantity_used') }} item(s)</p>
    @endforeach
    <hr>
    <p><strong>Total Quantity Used:</strong> {{ $records->sum('quantity_used') }}</p>
    <hr>
    <p><strong>Total Stock Out:</strong> {{ $records->count() }}</p>
@else
    @php
        $selectedUnit = $homestays->where('homestay_unit_id', request('unit'))->first();
    @endphp
    <p><strong>Total Quantity Used for Unit {{ $selectedUnit->unit_name }}:</strong> {{ $records->sum('quantity_used') }} item(s)</p>
    <hr>
    <p><strong>Total Stock Out:</strong> {{ $records->count() }}</p>
@endif

@endif


@if($type == 'Damage/Missing Report')

<h3>Damage & Missing Summary</h3>
<hr>
<p><strong>Damaged:</strong> {{ $records->where('report_type','Damaged')->sum('quantity') }} item(s)</p>
<p><strong>Missing:</strong> {{ $records->where('report_type','Missing')->sum('quantity') }} item(s)</p>
<hr>
<p><strong>Total Damaged/Missing:</strong> {{ $records->sum('quantity') }} item(s)</p>
<hr>
<p><strong>Total Report:</strong> {{ $records->count() }}</p>
@endif