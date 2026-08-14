<?php

namespace App\Http\Controllers;
use App\Models\Student; 
use App\Models\Phone;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Student::with('phone')->get();
        // dd($data); 
        
        return view('student.index')->with(['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->except('_token');
        
        
        $data = new Student();
        $data->name = $input['name'];
        $data->save();
        
        $student_id = $data->id;

      
        $phoneData = new Phone();
        $phoneData->student_id = $student_id;
        $phoneData->name = $input['phone'];
        $phoneData->save();

        return redirect()->route('student.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student) // 🌟 核心修正 4：參數同步改為複數
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student) // 🌟 核心修正 5：參數同步改為複數
    {
        $data = $student;
        return view('student.edit')->with(['data' => $data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student) // 🌟 核心修正 6：參數同步改為複數
    {
        $input = $request->except('_token', '_method');
        
        $id = $student->id;
        
        $data = Student::where('id', $id)->first();
        
        $data->name = $input['name'];
        $data->save();
        return redirect()->route('student.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student) // 🌟 核心修正 8：參數同步改為複數
    {
        $id = $student->id;
       
        Student::where('id', $id)->first()->delete();
        
        return redirect()->route('student.index');
    }
}
