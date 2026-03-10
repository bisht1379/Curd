<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Validator;
use Auth;
use App\User;
use Hash;
use Illuminate\Support\Facades\Session;

class Upload_ctrl extends Controller
{

    public function upload_file(Request $request)
    {
		if($request->post()){

			$image = $request->file('file');
			$imageName = $image->getClientOriginalName();
			$image->move(public_path('images'),$imageName);
			
			return response()->json(['success'=>$imageName]);
		
		}
        return view('uploadfile1');
    } 
	public function file_delete(Request $request)
    {
		if($request->post()){
		
		$filename =  $request->get('filename');
        $path=public_path().'/images/'.$filename;
        if (file_exists($path)) {
            unlink($path);
        }
        return $filename;  
    }
		
		}
    
	
}
