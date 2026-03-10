<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
  font-family: Arial, Helvetica, sans-serif;
  background-color: black;
}

* {
  box-sizing: border-box;
}

/* Add padding to containers */
.container {
  padding: 16px;
  background-color: white;
}

/* Full-width input fields */
input[type=text], input[type=password] {
  width: 100%;
  padding: 15px;
  margin: 5px 0 22px 0;
  display: inline-block;
  border: none;
  background: #f1f1f1;
}

input[type=text]:focus, input[type=password]:focus {
  background-color: #ddd;
  outline: none;
}

/* Overwrite default styles of hr */
hr {
  border: 1px solid #f1f1f1;
  margin-bottom: 25px;
}

/* Set a style for the submit button */
.registerbtn {
  background-color: #4CAF50;
  color: white;
  padding: 16px 20px;
  margin: 8px 0;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
}

.registerbtn:hover {
  opacity: 1;
}

/* Add a blue text color to links */
a {
  color: dodgerblue;
}

/* Set a grey background color and center the text of the "sign in" section */
.signin {
  background-color: #f1f1f1;
  text-align: center;
}
</style>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
</head>
<body>
<div class="container">
<div class="row">
@if(isset(Auth::user()->email))
	<script>
     window.location.href= "<?php echo url('/user-dashboard'); ?>";
	</script>
@endif
 <center><h1>Registration Form</h1></center>
@if(Session::has('msg-success'))

	<p class="alert alert-success">
		<strong>Success!</strong> {{ Session::get('msg-success') }}
    </p>

@endif
<form action="{{url('/register')}}" method="post">
   
     @csrf
    <hr>

	<label for="email"><b>Name</b></label>
    <input type="text" placeholder="Enter Name" name="name" value="{{old('name')}}" required>
	@if($errors->has('name'))
		<span class="error" style="color:red;">{{$errors->first('name')}}</span></br>
	 @endif
    <label for="email"><b>Email</b></label>
    <input type="text" placeholder="Enter Email" name="email" value="{{old('email')}}" required>
	@if($errors->has('email'))
		<span class="error" style="color:red;">{{$errors->first('email')}}</span></br>
	 @endif
    <label for="psw"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="password" required>
	@if($errors->has('password'))
		<span class="error" style="color:red;">{{$errors->first('password')}}</span></br>
	 @endif
    <label for="confirm-password"><b>Confirm Password</b></label>
    <input type="password" placeholder="Confirm Password" name="confirm_password" required>
	@if($errors->has('confirm_password'))
		<span class="error" style="color:red;">{{$errors->first('confirm_password')}}</span></br>
	 @endif
    <hr>
    

    <button type="submit" class="registerbtn">Register</button>
  
  <div class="container signin">
    <p>Already have an account? <a href="{{url('/login')}}">Sign in</a>.</p>
  </div>
</form>
</div>
</div>
</body>
</html>
