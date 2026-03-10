<html>
	<head> 
		<link href="<?php echo public_path().'/css/bootstrap.css'; ?>" rel="stylesheet" type="text/css">
		<style>
		table {
		  font-family: arial, sans-serif;
		  border-collapse: collapse;
		  width: 100%;
		}

		td, th {
		  border: 1px solid #dddddd;
		  text-align: left;
		  padding: 8px;
		}

		tr:nth-child(even) {
		  background-color: #dddddd;
		}
		</style>
	</head>
	<body>
		<div class="container">
			<div class="row">
			<?php //print_r($employee); ?>

			<center><h2>Employee List</h2></center>
			<h2><a href="<?php echo url('/employee-add'); ?>">Add New</a></h2>
			<table>
			  <tr>
				<th>Sr No.</th>
				<th>Image</th>
				<th>Name</th>
				<th>Email</th>
				<th>Country</th>
				<th>Phone</th>
				<th>Action</th>
			  </tr>
			  
			  <?php 
			  if(isset($employee) && !empty($employee)){ $i=1;
			  foreach($employee as $emp){  //echo "<pre>";print_r($emp);exit; ?>
			  <tr>
				<td>{{$i}}</td>
				<td><img src="{{url('/').'/'.$emp->image}}" height="100px" width="100px"> </td>
				<td>{{$emp->name}}</td>
				<td>{{$emp->email}}</td>
				<td>{{$emp->country}}</td>
				<td>{{$emp->phone}}</td>
				
				<td><a href="<?php echo url('/').'/employee-edit?id='.$emp->id; ?>">Edit</a>  <a href="<?php echo url('/').'/employee-delete?id='.$emp->id; ?>" onclick="return MyFunction();">Delete</a></td>
			  </tr>
			  <?php  $i++; } } ?>
			 
			</table>		
		</div>
		</div>
	</body>
	<script>
	 function MyFunction(){
		var checkstr =  confirm('are you sure you want to delete this?');
			if(checkstr == true){
			  return true
			}else{
		return false;
}
	 }
	</script>
</html>