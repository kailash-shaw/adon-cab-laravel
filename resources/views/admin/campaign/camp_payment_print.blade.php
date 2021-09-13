 @php

 $sum=0;
 @endphp

 <!doctype html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport"
         content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
     <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

 </head>

 <body>


     <title>{{  $camp->name }} Payment List</title>
     <table width="100%" cellspacing="0" cellpadding="0" border="0">
         <thead>
             <tr role="row" class="heading" style="background-color: turquoise;">

                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Campagin Name
                 </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Assign Date
                 </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> End Date </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> File Upload Duration
                 </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Rate </th>


             </tr>
         </thead>
         <tbody>

             @if(!empty($camp))

             <tr>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12ch;">
                     {{ $camp->name }}</td>

                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $camp->start_date }}</td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $camp->end_date }}</td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $camp->upload_interval }}</td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $camp->rate }}</td>
             </tr>


             @else
             <tr>
                 <td colspan="5" align="center" style="text-align: center;">No user found.</td>
             </tr>
             @endif
         </tbody>
     </table>





     {{-- <title> Kailash Reports</title> --}}
     <table width="100%" cellspacing="0" cellpadding="0" border="0">
         <thead>
             <tr role="row" class="heading" style="background-color: turquoise;">
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> SL No.</th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;">name
                 </th>

                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Phone Number </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Vehicle Name </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> No. of vehicle </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;">Vehicle Required</th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Toto/Loto ID no.
                 </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> License No.
                 </th>

                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> District </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Area </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Pincode </th>


                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Ac. No </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Bank Name </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> IFSC Code </th>


                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Unit price </th>
                 <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Total</th>

             </tr>
         </thead>
         <tbody>
             @php
             $i=1;
             $sum=0;
             @endphp
             @if(!empty($users))
             @foreach($users as $key => $item)
             <tr>


                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">{{ $i }}</td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $item->first_name }} {{ $item->last_name }}
                 </td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $item->phone }}
                 </td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $item->register_vehicle }}

                     @foreach ($item->vehicleTypeWithName as $key=>$type)
                     @if ($type->pivot->vehicle_number>0)
                     {{ ($key!=0)?'':'' }}{{ucfirst($type->name) }}
                     @endif
                     @endforeach
                 </td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     @php
                     $totalVehicle=0;
                     @endphp
                     @foreach ($item->vehicleTypeWithName as $key=>$type)
                     @php
                     $totalVehicle +=$type->pivot->vehicle_number;
                     @endphp
                     {{-- {{ ($key!=0)?'+':'' }}{{ $type->pivot->vehicle_number  }} = --}}
                     @endforeach
                     @if (count($item->vehicleTypeWithName))

                     {{  $totalVehicle??0 }}
                     @endif
                 </td>

                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     @php
                     $totalVehicleReq=0;
                     @endphp
                     @foreach ($item->getAssingedCamplaignList as $key=>$type)
                     @php
                     $totalVehicleReq +=$type->pivot->vehicle_req;
                     @endphp

                     @endforeach
                     @if (count($item->getAssingedCamplaignList))

                     {{  $totalVehicleReq }}
                     @endif
                 </td>


                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $item->vehicle_id??'N/A' }}
                 </td>


                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $item->license_no??'N/A' }}
                 </td>

                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $item->address }}
                 </td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $item->district }}
                 </td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $item->account_number }}
                 </td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $item->account_holder_name }}
                 </td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $item->bank_name }}
                 </td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $item->ifsc_code }}
                 </td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     {{ $camp->rate}}
                 </td>
                 <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                     @php
                     $totalPayment=0;
                     @endphp
                     @foreach ($item->getCampaignPaymentList as $key=>$amount)
                     @php
                     $totalPayment +=$amount->amount;
                     @endphp

                     @endforeach
                     @if (count($item->getCampaignPaymentList))

                     {{  $totalPayment??0.00 }}
                     @php
                     $sum+=$totalPayment;
                     @endphp
                     @endif
                 </td>



             </tr>
             @php
             $i++;

             @endphp
             @endforeach
             @else
             <tr>
                 <td colspan="5" align="center" style="text-align: center;">No records found.</td>
             </tr>
             @endif

             @if ($sum>0)
             <tr>
                 <td colspan="15" align="right" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;">Total
                     Amount</td>
                 <td align="center" style="text-align: center;">{{ $sum }}</td>
             </tr>
             @endif
         </tbody>
     </table>

 </body>

 </html>
