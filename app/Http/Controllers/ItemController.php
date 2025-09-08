<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(){
        $items=Item::all();
        return view('index', compact('items'));
    }
    public function show($id){
        $item=Item::findOrFail($id);
        return view('show',compact('item'));
    }
    public function create(){
        return view ('create');
    }
    public function store(Request $request){
        $request->validate([
            'name'=>'required|string',
            'price'=>'required|numeric'
        ]);

        Item::create([
            'name'=>$request->name,
            'price'=>$request->price
        ]);

        return redirect()->route('items.index');
    }
    public function edit($id){
        $item=Item::findOrFail($id);
        return view ('edit', compact('item'));

    }
    public function update(Request $request, $id){
        $item=Item::findOrFail($id);
        $item->update($request->only('name', 'price'));
        return redirect()->route('items.index');
    }
    public function destroy($id){
        Item::destroy($id);
        return redirect()->route('items.index');
    }
}
