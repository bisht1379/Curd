<!DOCTYPE html>
<html>
<head>
		<link href="<?php echo public_path().'/css/bootstrap.css'; ?>" rel="stylesheet" type="text/css">
	
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {font-family: Arial, Helvetica, sans-serif;}
form {border: 3px solid #f1f1f1;}

input[type=text], input[type=password], input[type=email] {
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  box-sizing: border-box;
}

button {
  background-color: #4CAF50;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  cursor: pointer;
  width: 100%;
}

button:hover {
  opacity: 0.8;
}

.cancelbtn {
  width: auto;
  padding: 10px 18px;
  background-color: #f44336;
}

.imgcontainer {
  text-align: center;
  margin: 24px 0 12px 0;
}


.container {
  padding: 16px;
}

span.psw {
  float: right;
  padding-top: 16px;
}

/* Change styles for span and cancel button on extra small screens */
@media screen and (max-width: 300px) {
  span.psw {
     display: block;
     float: none;
  }
  .cancelbtn {
     width: 100%;
  }
  
}

</style>
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
</head>
<body>
<div class="container">
<div class="row">
<div class="col-md-6">

@if(isset(Auth::user()->email))
	<script>
     window.location.href= "<?php echo url('/user-dashboard'); ?>";
	</script>
@endif
<center><h2>Login Form</h2></center>

@if(Session::has('msg-error'))

	<p class="alert alert-danger">
		<strong>Success!</strong> {{ Session::get('msg-error') }}
    </p>

@endif
<form action="{{url('/login')}}" method="post">
 @csrf

    <label for="email"><b>Email</b></label>
    <input type="email" placeholder="Enter Email" name="email" value="{{old('email')}}" required>
     @if($errors->has('email'))
		<span class="error" style="color:red;">{{$errors->first('email')}}</span></br>
	 @endif
    <label for="psw"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="password" required>

	 @if($errors->has('password'))
		<span class="error" style="color:red;">{{$errors->first('password')}}</span>
	 @endif
        
    <button type="submit">Login</button>
     <div class="container signin">
    <p>Create New Account? <a href="{{url('/register')}}">Sign up</a>.</p> 
</form>
</div>
</div>
</div>
</body>
</html>
