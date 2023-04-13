<head>
  <!--Styling are simple, I'm bad at styling(sad) and need to complie first-->
   <!--Insert this in view blade: x-footer -->
<style>
.grid-container {
  display: grid;
  grid-template-columns: auto auto auto auto;
  background-color: #f1f1f1;
  bottom: 0;
  width: 100%;
  height: 300px;
}

.item1 {
  text-align: left;
  grid-column:  1/span 3;
   padding: 15px;
  font-size: 20px;
}
.item2 {
  text-align: right;
   padding: 20px;
   padding-right:30px;
  font-size: 16px;
  color:grey;
}

.item1  a{
  font-weight:bold;
}
</style>
</head>
<body>

<span style="font-size:99px"><br></span>

<div class="grid-container">
  <div class="item1">
    <a href="{{url('/aboutus')}}">About us</a><br><br>
    <a href="{{url('/faq')}}">FAQ</a><br><br>
    <a href="{{url('/help')}}">Help Center</a><br><br>
    <a href="{{url('/contactus')}}">Contact us</a><br><br>
    <a href="{{url('/followus')}}">Follow us</a>

    <!--path replace #...-->
  </div>
  <div class="item2">
  <img src="http://t3.gstatic.com/licensed-image?q=tbn:ANd9GcSha4w-Og_Rf-kuhnOTcO1gzq_C08a2HbYgeOygjXYowDAy7LIB3A49SBLAKZF3VfTq"
    width="200px" height="200px"/><br>
    <p >© Easy Sales Charity (2023). All rights served.</p>
  </div>
  

</div>

</body>