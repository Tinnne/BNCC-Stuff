<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Canteen;

class CanteenController extends Controller
{
    public function index(){
        $canteens = Canteen::all();
        return view('Canteen.index', ['canteens' => $canteens]);
    }
    public function create(){
        return view('Canteen.create');
    }
    public function store(Request $request){
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'required'
        ]);

        $newCanteen = Canteen::create($data);
        if($request->hasFile("image")){
            $request->file('image')->move('foodimage/', $request->fil('image')->getClientOriginalName());
            $newCanteen->image = $request->file('image')->getClientOriginalName();
            $newCanteen->save();
        }

        return redirect(route('canteen.index'));


    }
    public function edit(Canteen $canteen){
        return view('canteen.edit', ['canteen' => $canteen]);
    }
    public function update(Canteen $canteen, Request $request){
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'required'
        ]);

        $canteen->update($data);

        return redirect(route('canteen.index'))->with('success', 'Item Updated');
    }
    public function delete(Canteen $canteen){
        $canteen->delete();
        return redirect(route('canteen.index'))->with('success', 'Item Deleted');
    }
}
