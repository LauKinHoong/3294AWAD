<!-- Blade of history, inner view in user profile page
 Important: add "@ include('history',['user_id'=>session('user_id')])" in user profile page to link this view
 -->
 <html>
<head>
    <!--styling-->
    <style>
        table, th, td {

            border-collapse: collapse;
            background-color:#f1f1f1;
            font-size:24px;
        }
            
        .right{
            text-align:right;
            padding-right:10px; 
        }
    </style>
</head>

<body>

    <h2>Purchase History</h2>
    <table style="width:100%"> 
    <thead>
              <tr>
                <th class="col-md-2 thead_view">Item ID #</th>
                <th class="col-md-2 thead_view">Name</th>
                <th class="col-md-2 thead_view">Quantity</th>
                <th class="col-md-2 thead_view">Price (RM)</th>
                <th class="col-md-2 thead_view">Total (RM)</th>
              </tr>
    </thead>
    </table>
    <!--Call History Controler get function-->
    @php
        $histories= App\Http\Controllers\HistoryController::get($user_id);
    @endphp

    @foreach($histories as $history) <!--Loop for history list -->
    
    <table style="width:100%"> <!--Table for each history listed-->
       
		<tr style="vertical-align: top; ">
        <td style="width: 22%; padding-left:15px; padding-top:15px;font-weight:bold;"><p>{{$history['item_id']}}</p></td>
             
			<td style=" padding-top:15px; padding-right:10px; font-weight:bold;"><p>{{$history['item_name']}}</p></td>
			<td style=" padding-top:15px; padding-right:30px;  "><p>x{{$history['quantity']}}</p></td>
			<td style=" padding-top:15px;  "><p>RM{{number_format($history['item_price'],2)}}</p></td>
            <td><p style="width:10%; padding-top:15px;">RM{{number_format($history['item_price']*$history['quantity'],2)}}</p></td>
        </tr>
		<tr style="vertical-align: bottom; padding:100px;">
			
			
			
		</tr>
</table>
    <br>
    @endforeach
</body>
</html>    