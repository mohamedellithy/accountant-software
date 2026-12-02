 <!-- Begin Page Content -->
 @extends('Theme_2.layouts.master')

 @section('content')
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
           {{--  <h1 class="h3 mb-0 text-gray-800">{{ $customerReturn->order_number }}</h1> --}}
        </div>
        <div class="row">
            <div class="col-lg-8">
                 <!-- Basic Card Example -->
                <div class="card mb-4" id="DivIdToPrint">
                    <div class="card-header py-3">
                        <div class="d-flex invoice-header" style="align-items: center; justify-content: space-between;">
                            <div class="d-flex align-items-center">
                                @if(get_setting('logo'))
                                    <div style="margin-left: 15px;">
                                        <img src="{{ get_setting('logo') }}" alt="Logo" style="max-height: 55px; max-width: 150px; object-fit: contain;">
                                    </div>
                                @endif
                                <div class="head">
                                    <strong style="font-size: 16px; display: block;">{{ get_setting('logo_pdf_title', env('logo_pdf_title')) }}</strong>
                                    <p style="margin: 3px 0 0 0;">(م/ت)  {{ get_setting('phone_number', env('phone_number')) }} @if(get_setting('telephone')) - {{ get_setting('telephone') }} @endif</p>
                                </div>
                            </div>
                            <div class="date d-flex">
                                <strong>تحرير في </strong>
                                <span>{{ date('Y/m/d',strtotime($customerReturn->created_at)) }}</span>
                            </div>
                        </div>
                        <p class="invoice-type-title mt-2 mb-1">
                            <strong>
                                {{ $customerReturn->type_return == 'sale' ? 'فاتورة مرتجع مبيعات' : 'فاتورة مرتجع مشتريات' }}
                            </strong>
                        </p>
                        <div class="d-flex custom" style="justify-content: space-between;">
                            <label>
                                <strong>
                                     المطلوب من السيد /
                                </strong>
                                {{ $customerReturn?->customer?->name }}
                            </label>
                            <label><strong class="customsce">فاتورة مرتجع رقم ({{ $customerReturn->order_number }})</strong></label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive text-nowrap">
                            <table class="table invoice-items-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>البيان</th>
                                        <th>الكمية</th>
                                        <th>السعر</th>
                                        <th>الاجمالى</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($customerReturn->returnitems as $return_item)
                                        <tr class="item-row">
                                            <td>{{ $return_item->product->name }}</td>
                                            <td>{{ $return_item->quantity }}</td>
                                            <td>{{ formate_price($return_item->price) }}</td>
                                            <td>{{ formate_price($return_item->price * $return_item->quantity) }}</td>
                                        </tr>
                                    @endforeach
                                    <tr class="summary-row summary-row-start summary-row-highlight" style="border-top:2px solid black">
                                        <td>اجمالى القيمة النهائية</td>
                                        <td colspan="3" class="invoice-summary-val">{{ formate_price($customerReturn->total_price) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex footer" style="justify-content: space-between;padding-top: 10px;">
                            <label>
                                <strong>
                                    المستلم /
                                </strong>
                                {{ $customerReturn?->customer?->name }}
                            </label>
                            <label>
                                <strong class="signature">
                                    التوقيع /
                                </strong>
                                ...........
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <!-- Basic Card Example -->
               <div class="card mb-4">
                   <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <p>فاتورة رقم</p>
                            <p class="text-dark" style="padding: 13px;background-color:#eee">{{ $customerReturn->order_number }}</p>
                        </h6>
                        <h6 class="m-0 font-weight-bold text-primary">
                            <p>اسم الزبون</p>
                            <p class="text-dark" style="padding: 13px;background-color:#eee">{{ $customerReturn?->customer?->name }}</p>
                        </h6>
                        <h6 class="m-0 font-weight-bold text-primary">
                            <p>رقم هاتف الزبون</p>
                            <p class="text-dark" style="padding: 13px;background-color:#eee">{{ $customerReturn?->customer?->phone }}</p>
                        </h6>
                   </div>
                    <div class="card-body">
                        <a href="{{ route('admin.purchasing-invoices.edit',$customerReturn->id) }}" class="btn btn-danger btn-sm">
                            تعديل الفاتورة
                        </a>
                        <div class="d-flex">
                            <button type='button' id='btn' value='Print' onclick='printDiv("DivIdToPrint");' class="btn btn-primary btn-sm mt-2">طباعة الفاتورة</button>&nbsp;&nbsp;
                        </div>
                   </div>

               </div>
           </div>
        </div>
    </div>
    <!-- /.container-fluid -->
 @endsection


 @push('style')
 <style>
     .table-light th{
        color: #566a7f !important;
        border-left: 1px solid lightgray;
    }
    .table tr{
        border : 1px solid gray
    }
    .table td{
        border: 1px solid #cac7c7;
        /* text-align: left; */
    }
    .invoice-summary-val{
        text-align: left;
        padding-left: 24px !important;
        font-weight: 600;
    }
    .invoice-header{
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }
    .invoice-header .date{
        align-items: center;
    }
    .invoice-header .date span{
        padding: 10px;
    }
    @media(max-width:1000px){
        .table:not(.table-dark) tr th:first-child,
        .table:not(.table-dark) tr th:nth-child(2){
            background-color:white !important;
        }
        .invoice-header .head{
            font-size: 10px;
        }
        .invoice-header .date{
            font-size: 8px;
        }
        .card-header .custom{
            font-size: 11px;
        }
    }
 </style>
 @endpush

@push('script')
@endpush
