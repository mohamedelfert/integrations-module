<div class="kt-widget14__header kt-margin-b-0">
    <h4 class="">Customer Name: <span class="kt-font-bold">{{$installments->customer_name}}</span></h4>
    <h4 class="kt-margin-0">{{__('brokerinventory::broker_inventory.installments')}}: <span class="kt-font-bold">{{$installments->count}}</span></h4>
    <hr>
</div>
<table class="table table-striped">
    <thead>
        <tr>
        <th scope="col">{{__('brokerinventory::broker_inventory.number')}}</th>
        <th scope="col">{{__('brokerinventory::broker_inventory.due_date')}}</th>
        <th scope="col">{{__('brokerinventory::broker_inventory.due_amount')}}</th>
        <th scope="col">{{__('brokerinventory::broker_inventory.paid_amount')}}</th>
        <th scope="col">{{__('brokerinventory::broker_inventory.payment_date')}}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($installments->installments as $installment)
            <tr>
                <td>{{$installment['installment_no']}}</th>
                <th scope="row">{{$installment['due_date']}}</th>
                <td>{{$installment['due_amount']}}</th>
                <td>{{$installment['paid_amount']}}</th>
                <td>{{$installment['payment_date']}}</th>
            </tr>
        @endforeach
    </tbody>
</table>