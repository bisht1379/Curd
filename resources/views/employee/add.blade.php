<html>
	<head> 
		<link href="<?php echo public_path().'/css/bootstrap.css'; ?>" rel="stylesheet" type="text/css">
	</head>
	<body>
		<div class="container">
			<div class="row">
			<h2>Employee Add</h2>
			<form action="<?php echo url('/employee-add'); ?>" id="EmploymentApplication100" method="post" enctype="multipart/form-data">	
				<table border="0" cellpadding="5" cellspacing="0">
				{{ csrf_field() }}
					<tr>
						<td style="width: 50%">
						<label for="Name"><b>Name *</b></label><br />
						<input name="name" value="{{old('name')}}" type="text" maxlength="50" style="width: 260px" />	
						@if($errors->has('name'))
							<span class="error" style="color:red;">{{$errors->first('name')}}</span>
						@endif
						</td>	
						<td style="width: 50%">
						<label for="Father_Name"><b>Father Name*</b></label><br />	
						<input name="father_name" value="{{old('father_name')}}" type="text" maxlength="50" style="width: 260px" />
						@if($errors->has('father_name'))
							<span class="error" style="color:red;">{{$errors->first('father_name')}}</span>
						@endif
						</td> 
						
					</tr>
					<tr> 
						<td colspan="2">
						<label for="Email"><b>Email *</b></label><br />		
						<input name="email" type="text" value="{{old('email')}}" maxlength="100" style="width: 535px" />
						@if($errors->has('email'))
							<span class="error" style="color:red;">{{$errors->first('email')}}</span>
						@endif
						</td>	
					</tr>
					<tr>
						<td colspan="2">
						<label for="Aadhaar"><b>Aadhaar</b></label><br />
						<input name="aadhaar" type="text" value="{{old('aadhaar')}}" maxlength="255" value="" style="width: 535px" />
						@if($errors->has('aadhaar'))
							<span class="error" style="color:red;">{{$errors->first('aadhaar')}}</span>
						@endif
						</td> 
					</tr> 
					<tr>
						<td colspan="2">
						<label for="Image"><b>Image *</b></label><br />
						<input name="image" type="file" maxlength="100" style="width: 535px" />
						@if($errors->has('image'))
							<span class="error" style="color:red;">{{$errors->first('image')}}</span>
						@endif
						</td> 
					</tr> 
					<tr>
						<td>
						<label for="Country"><b>Country</b></label><br />
						<input name="country" type="text" value="{{old('country')}}" maxlength="50" style="width: 260px" />
						@if($errors->has('country'))
							<span class="error" style="color:red;">{{$errors->first('country')}}</span>
						@endif
						</td>
						<td>
						<label for="DOB"><b>DOB</b></label><br />
						<input name="dob" type="date" value="{{old('dob')}}" maxlength="50" style="width: 260px" />
						@if($errors->has('dob'))
							<span class="error" style="color:red;">{{$errors->first('dob')}}</span>
						@endif
						</td>
					</tr> 
					<tr>
						<td>
						<label for="Phone"><b>Phone *</b></label><br />
						<input name="phone" type="text" value="{{old('phone')}}" maxlength="50" style="width: 260px" />
						@if($errors->has('phone'))
							<span class="error" style="color:red;">{{$errors->first('phone')}}</span>
						@endif
						</td>
						<td>
						<label for="PAN"><b>PAN</b></label><br />
						<input name="pan" type="text" value="{{old('pan')}}" maxlength="50" style="width: 260px" />
						@if($errors->has('pan'))
							<span class="error" style="color:red;">{{$errors->first('pan')}}</span>
						@endif
						</td> 
					</tr> 
					<tr> 
						<td colspan="2">
						<label for="Address"><b>Address</b></label><br />
						<textarea name="address" value="{{old('address')}}" rows="7" cols="40" style="width: 535px"></textarea>
						@if($errors->has('address'))
							<span class="error" style="color:red;">{{$errors->first('address')}}</span>
						@endif
						</td>
					</tr>
					<tr> 
						<td colspan="2" style="text-align: center;">				
						<input name="skip_submit" type="submit" value="Send Application" />
						</td>
					</tr>
				</table>
			</form>
		</div>
		</div>
	</body>
</html>