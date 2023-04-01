<head>
  <!--Styling are simple, I'm bad at styling(sad) and need to complie first-->
 <!--Insert this in view blade:  x-header data="session('username')" -->
<style>
.header {
  overflow: hidden;
  background-color: #f1f1f1;
}

.header a {
  float: left;
  color: black;
  text-align: center;
  padding: 15px;
  text-decoration: none;
  font-size: 30px; 
}


.header a.button:hover {
  color: grey;
}

.header a.button {
    text-align: center;
    padding-top: 50px;
}

.right {
  float: right;
  padding-right:50px;
}

.right a{
  text-decoration: underline;
  font-size: 20px;
  text-align: center;
  padding-top:50px;
  padding-right:30px;
}

.right a:hover{
    color:grey;
}


</style>
</head>
<body>

<div class="header">
    <a href="" class="logo"><img src="http://t3.gstatic.com/licensed-image?q=tbn:ANd9GcSha4w-Og_Rf-kuhnOTcO1gzq_C08a2HbYgeOygjXYowDAy7LIB3A49SBLAKZF3VfTq"
    width="100px" height="100px"/></a> <!-- temporary logo src -->
    <a href="#home" class="button">Home</a>
    <a href="#shop" class="button">Shop</a>
    <a href="#about" class="button">Cart</a>

    <!--If statement, diffrent display for guest and user-->
    @if (session()->has('user_id')) <!--If session is existed-->
    <div class="right">
	<a href="#profile" >Welcome, {{$username}}</a> <!--Show username-->
    <a href="#logout">Logout</a>  
    </div>
    @else
    <div class="right">
	<a href="#login" >Login</a>
    <a href="#register">Register</a>  
    </div>
    @endif
</div>
<!-- the link are set as #... temporary before compile-->

</body>



