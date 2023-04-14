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
    <!--Call History Controler get function-->
    @php
        $histories= App\Http\Controllers\HistoryController::get($user_id);
    @endphp

    @foreach($histories as $history) <!--Loop for history list -->
    
    <table style="width:100%"> <!--Table for each history listed-->

		<tr style="vertical-align: top; ">
			<td rowspan="2" style="width:10%;"><img 
            src="{{$history['item_image']}}"
            onerror="this.onerror=null; this.src='http://t3.gstatic.com/licensed-image?q=tbn:ANd9GcSha4w-Og_Rf-kuhnOTcO1gzq_C08a2HbYgeOygjXYowDAy7LIB3A49SBLAKZF3VfTq'"
             width="180" height="180"></td> <!--Display item image, if no image available, will show a default image, I just simple take an img from web, the default image may decide later on-->

			<td style="width:50%; padding-top:15px;font-weight:bold;"><p>{{$history['item_name']}}</p></td>
			<td style="width:10%; padding-top:15px;"><p class="right">x{{$history['quantity']}}</p></td>
			<td style="width:10%; padding-top:15px;"><p class="right">RM{{number_format($history['item_price'],2)}}</p></td>
		</tr>
		<tr style="vertical-align: bottom; padding:100px;">
			<td><p style="padding-bottom:10px;">{{$history['date']}}</p></td>
			<td><p class="right" style="padding-bottom:10px;">Total:</p></td>
			<td><p class="right" style="padding-bottom:10px;">RM{{number_format($history['item_price']*$history['quantity'],2)}}</p></td>
		</tr>
</table>
    <br>
    @endforeach
</body>
</html>    