<?php

namespace App\Http\Controllers;

use App\Models\Students;
use App\Models\Phone;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // dd("asd");
        $data =Students::with('phone')->get();
        //  dd($data);
        return view('student.index')->with(['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $input = $request->except('_token');
        $data = new students;
        $data->name = $input['name'];
        $data->save();
        
        $student_id = $data->id;

        $phoneData = new Phone;
        $phoneData ->student_id = $student_id;
        $phoneData ->name = $input['phone'];
        $phoneData ->save();

        return redirect()->route('student.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Students $students)
    {
        //
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Students $students)
    {
        //
        $data = $students;

        return view('student.edit')->with(['data'=>$data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Students $students)
    {
        //
        $input = $request->except('_token','_method');
        // $input = $request->all();
        // dd($input);
        $id = $students ->id;
        // $data = Cat::find($id);
        $data = Students::where('id',$id)->first();
        // dd($data);
        $data->name = $input['name'];
        $data->save();
        return redirect()->route('student.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Students $students)
    {
        //
        $id = $students ->id;
        // $data = Student::where('id',$id)->first();
        Students:: where('id',$id)->first()->delete();
        //dd($id);
        //dd('del ok');
        return redirect()->route('student.index');
    }
}
