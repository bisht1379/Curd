<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use DB;
use Validator;
use Auth;

class Employee extends BaseController
{
   public function employee_add(Request $request){
	   if($request->post()){
			  
		 $validator = \Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|unique:employee|max:50',
            'father_name' => 'required|max:50',
            'aadhaar' => 'required|max:12|min:12|regex:/^[0-9]+$/',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'country' => 'required|max:25',
            'phone' => 'required|max:15|regex:/^[0-9]+$/',
            'pan' => 'required|max:10',
            'address' => 'max:500',
			]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }


			$file_for_save ='';
			if ($request->hasFile('image')) {
					$extension = $request->image->extension();
				    $name =date('m-d-Y').uniqid(rand(), true).'.'.strtolower($extension);
					//print_r($name);exit;
				    $path='image';
				    
					if($request->image->move($path,$name)){
						$file_for_save= $path.'/'.$name;
					}	
				}
				$data=[
				 'name'=>$request->name,
				 'father_name'=>$request->father_name,
				 'email'=>$request->email,
				 'aadhaar'=>$request->aadhaar,
				 'image'=>$file_for_save,
				 'country'=>$request->country,
				 'dob'=>$request->dob,
				 'phone'=>$request->phone,
				 'pan'=>$request->pan,
				 'address'=>$request->address,
				];
				DB::table('employee')->insert($data);
		   return redirect('/employee-list');
	   }
	   return view('employee.add');
   }
    public function employee_list(Request $request){
		$value = Auth::user();
		if($value != null){
			
		$data['employee'] = DB::table('employee')->get(); 
		
	    return view('employee.list',$data);
		}
		return redirect('/login');
   }
    public function employee_edit(Request $request){	
	   $emp_id= $request->id;
	   
	   if(!empty($emp_id)){
	   $data['employee'] = DB::table('employee')->where('id','=',$emp_id)->first(); 
	   return view('employee.edit',$data);
	   }else{
		  return redirect('/employee-list');
	   }
   }
   public function employee_edit_store(Request $request){
	   
		 if($request->post()){
			 
				 $validator = \Validator::make($request->all(), [
				'name' => 'required',
				'email' => 'required|max:50|unique:employee,email,'.$request->id,
				'father_name' => 'required|max:50',
				'aadhaar' => 'required|max:12|min:12|regex:/^[0-9]+$/',
				'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
				'country' => 'required|max:25',
				'phone' => 'required|max:15|regex:/^[0-9]+$/',
				'pan' => 'required|max:10',
				'address' => 'max:500',
				]);

				if ($validator->fails()) {
					return redirect()->back()
					->withErrors($validator)
					->withInput();
				}
	
			if ($request->hasFile('image')) {
					$extension = $request->image->extension();
				    $name =date('m-d-Y').uniqid(rand(), true).'.'.strtolower($extension);
					//print_r($name);exit;
				    $path='image';
				    
					if($request->image->move($path,$name)){
						$file_for_save= $path.'/'.$name;
					}	
				}else{
					$file_for_save = $request->hidden_image;
					
				}
				$data=[
				 'name'=>$request->name,
				 'father_name'=>$request->father_name,
				 'email'=>$request->email,
				 'aadhaar'=>$request->aadhaar,
				 'image'=>$file_for_save,
				 'country'=>$request->country,
				 'dob'=>$request->dob,
				 'phone'=>$request->phone,
				 'pan'=>$request->pan,
				 'address'=>$request->address,
				];
				DB::table('employee')->where('id','=',$request->id)->update($data);
		        return redirect('/employee-list');
	   }
   }
    public function employee_detete(Request $request){
	
	   $emp_id= $request->id;
	   
	   if(!empty($emp_id)){
		$data['employee'] = DB::table('employee')->where('id',$emp_id)->delete(); 
	   
		  return redirect('/employee-list');
	   }
	      return redirect('/employee-list');
   }
}
