<html>
	<head> 
		<link href="<?php echo public_path().'/css/bootstrap.css'; ?>" rel="stylesheet" type="text/css">
	</head>
	<body>
		<div class="container">
			<div class="row">
			<form action="<?php echo url('/employee-edit-store'); ?>" id="EmploymentApplication100" method="post" enctype="multipart/form-data">	
				<table border="0" cellpadding="5" cellspacing="0">
				<?php //print_r($employee);exit; ?>
				{{ csrf_field() }}
					<input name="id" type="hidden" maxlength="50"value="{{$employee->id}}" style="width: 260px" />
					<tr>
						<td style="width: 50%">
							<label for="Name"><b>Name *</b></label><br />
							<input name="name" type="text" maxlength="50"value="{{$employee->name}}" style="width: 260px" />
							@if($errors->has('name'))
								<span class="error">{{$errors->first('name')}}</span>
							@endif
						</td> 
						<td style="width: 50%">
							<label for="Father_Name"><b>Father Name*</b></label><br />
							<input name="father_name" type="text" value="{{$employee->father_name}}" maxlength="50" style="width: 260px" />
							@if($errors->has('father_name'))
								<span class="error">{{$errors->first('father_name')}}</span>
							@endif
						</td> 
					</tr>
					<tr> 
						<td colspan="2">
							<label for="Email"><b>Email *</b></label><br />
							<input name="email" type="text" value="{{$employee->email}}" maxlength="100" style="width: 535px" />
							@if($errors->has('email'))
								<span class="error">{{$errors->first('email')}}</span>
							@endif
						</td>
					</tr>
					<tr> 
						<td colspan="2">
							<label for="Aadhaar"><b>Aadhaar</b></label><br />
							<input name="aadhaar" type="text" maxlength="255" value="{{$employee->aadhaar}}" style="width: 535px" />
							@if($errors->has('aadhaar'))
								<span class="error">{{$errors->first('aadhaar')}}</span>
							@endif
						</td> 
					</tr>
					<tr> 
						<td colspan="2">
							<label for="Image"><b>Image *</b></label><br />
							<input name="image" type="file" maxlength="100" style="width: 535px" />
							<input name="hidden_image" type="hidden" value="{{$employee->image}}" maxlength="100" style="width: 535px" />
							@if($errors->has('image'))
								<span class="error">{{$errors->first('image')}}</span>
							@endif
						</td>
					</tr>
					<tr> 
						<td>
							<label for="Country"><b>Country</b></label><br />
							<input name="country" type="text" value="{{$employee->country}}" maxlength="50" style="width: 260px" />
							@if($errors->has('country'))
								<span class="error">{{$errors->first('country')}}</span>
							@endif
						</td>
						<td>
							<label for="DOB"><b>DOB</b></label><br />
							<input name="dob" type="date"value="{{$employee->dob}}" maxlength="50" style="width: 260px" />
							@if($errors->has('dob'))
								<span class="error">{{$errors->first('dob')}}</span>
							@endif
						</td>
					</tr> 
					<tr> 
						<td>
							<label for="Phone"><b>Phone *</b></label><br />
							<input name="phone" type="text" value="{{$employee->phone}}" maxlength="50" style="width: 260px" />
							@if($errors->has('phone'))
								<span class="error">{{$errors->first('phone')}}</span>
							@endif
						</td>
						<td>
							<label for="PAN"><b>PAN</b></label><br />
							<input name="pan" type="text" value="{{$employee->pan}}" maxlength="50" style="width: 260px" />
							@if($errors->has('pan'))
								<span class="error">{{$errors->first('pan')}}</span>
							@endif
						</td>
					</tr>
					<tr> 
						<td colspan="2">
							<label for="Address"><b>Address</b></label><br />
							<textarea name="address" value="{{$employee->address}}" rows="7" cols="40" style="width: 535px">{{$employee->address}}</textarea>
							@if($errors->has('address'))
								<span class="error">{{$errors->first('address')}}</span>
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