<!DOCTYPE html>
<html>
	<head>
		<link href="<?php echo public_path().'/css/bootstrap.css'; ?>" rel="stylesheet" type="text/css">	
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
	</head>
	<body>
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<center>
					<h2>User Dashboard</h2>
					
					<hr>
					<h4><a href="{{url('/employee-list')}}">Employee</a>.</h4> 
					@if(Session::has('msg-error'))
					<div class="col-sm-6">	
						<p class="alert alert-danger">
							<strong>Success!</strong> {{ Session::get('msg-error') }}
						</p>
					 </div> 
					@endif
					</br>
					<h3><strong>User Name:</strong>{{Auth::user()->name}}</h3>
					<h3><strong>User Email:</strong>{{Auth::user()->email}}</h3>

					<h4><a href="{{url('/logout')}}" style="color:red;">Logout</a></h4>
					</center>
				</div>
			</div>
		</div>
	</body>
</html>
