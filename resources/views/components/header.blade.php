<head>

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
    <a href="{{route('home')}}" class="logo"><img src="http://t3.gstatic.com/licensed-image?q=tbn:ANd9GcSha4w-Og_Rf-kuhnOTcO1gzq_C08a2HbYgeOygjXYowDAy7LIB3A49SBLAKZF3VfTq"
    width="100px" height="100px"/></a> <!-- temporary logo src -->
    <a href="{{route('home')}}" class="button">OCAS</a>
    <a href="{{url('/computer')}}" class="button">Shop</a>
    <a href="{{url('/cart')}}" class="button">Cart</a>
    
    <!--If statement, diffrent display for guest and user-->
    @if (session()->has('username'))
    <div class="right">
      @can('isUser')
      <a href="{{route('view_profile', ['id' => session('user_id')]) }}" >Welcome, {{session('username')}}</a> <!--Show username-->
      @else
      <a href="{{route('view_profile', ['id' => session('user_id')]) }}" >Admin profile</a>
      @endcan
      <a href="{{route('logout')}}">Logout</a>  
    </div>
    @else
    <div class="right">
	<a href="{{url('/login')}}" >Login</a>
    <a href="{{url('/register')}}">Register</a>  
    </div>
    @endif
</div>

</body>



