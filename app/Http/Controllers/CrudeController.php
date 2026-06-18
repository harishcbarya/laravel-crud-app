<?php

namespace App\Http\Controllers;

use App\Models\Insertdata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CrudeController extends Controller
{

    public function index(){
        $data = Insertdata::all();
        return view('app.view' , compact('data')); 
    }

    public function view(){
        $data = Insertdata::all();
        return view('app.view' , compact('data')); 

    }

    public function delete($id){
        
        $data = Insertdata::findOrFail($id);
        if($data->picture && File::exists(public_path(asset('assets/images'. $data->picture)))){
            File::delete(public_patch('asset/images'.$data->picture));
        }
        $data->delete();
        return redirect()->back()->with('success','Data Deleted Successfully');
    }


    public function edit($id){
        $data = Insertdata::findOrFail($id);
        return view('app.edit', compact('data'));
    }

    public function update(Request $request , $id){

        $updateData = Insertdata::findOrFail($id);
    
        $request->validate([
        'first' => 'required',
        'last' => 'required',
        'cell' => 'required',
        'email' => 'required',
        'picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        // 'picture' => 'required'
        ]);
        
        if($request->hasFile('picture')){
            $file = $request->file('picture');
            $imageName = time() . '.' . $file->extension();
            $file->move(public_path('/assets/images'),$imageName);

        }

        else{
            $imageName = NULL;

        }


        $updateData->first = $request->first;
        $updateData->last = $request->last;
        $updateData->cell = $request->cell;
        $updateData->email = $request->email;
        $updateData->picture = $imageName;
        
        $updateData->save();
        
        return redirect()->to('/')->with('success','Data Insert Successfully');

    // dd($request);

    }


    public function insert(){
        return view('app.insert');
    }


    public function insertData(Request $request){

    $request->validate([
        'first' => 'required',
        'last' => 'required',
        'cell' => 'required',
        'email' => 'required',
        'picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);
    
    if($request->hasFile('picture')){
        $file = $request->file('picture');
        $imageName = time() . '.' . $file->extension();
        $file->move(public_path('/assets/images'),$imageName);

    }

    else{
        $imageName = NULL;

    }

    
    Insertdata::create([
        'first' => $request->first,
        'last' => $request->last,
        'cell' => $request->cell,
        'email' => $request->email,
        'picture' => $imageName,
    ]);

    return redirect()->back()->with('success','Data Insert Successfully');

    // dd($request);

    }
}
