<?php

namespace App\Http\Controllers;

use App\Models\Cat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Cat::get();
        // dd($data);
        return view('cats.index')->with(['data' => $data]);
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // dd("dasd")
        return view('cats.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input= $request->except('_token');
        // dd($input['name']);
        // dd("asdas");
        $data = new Cat;

        $data->name=$input['name'];

        $data->save();

        return redirect()->route('cats.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cat $cat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cat $cat)
    {
        //dd($cat->name)
        $data = $cat;
        // dd("hollow edit id");
        return view('cats.edit') ->with(['data'=> $data]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cat $cat)
    {
        $input = $request->except('_token','_method');
        // $input = $request->all();
        // dd($input);
        $id = $cat ->id;
        // $data = Cat::find($id);
        $data = cat::where('id',$id)->first();
        // dd($data);
        $data->name = $input['name'];
        $data->save();
        return redirect()->route('cats.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cat $cat)
    {
        $id = $cat ->id;
        $data = cat::where('id',$id)->first();
        Cat:: where('id',$id)->first()->delete();
        //dd($id);
        //dd('del ok');
        return redirect()->route('cats.index');
    }
}