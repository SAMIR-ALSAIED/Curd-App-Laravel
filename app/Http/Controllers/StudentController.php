<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Termwind\Components\Raw;

class StudentController extends Controller
{
    public function index(){
    
        $students= Student::all();

    return view('students.index',compact('students'));
    
    }

    // add student

    public function create(){
        return view('students.create');
    }

    public function store(Request $request){

        $validatd=$request->validate([

            'name'=> 'required|string|min:3',
            'phone'=> 'required|string|max:11|min:6',
            'address'=> 'required|string|max:20'

        ]);

        

        $student= new Student();

        $student->name=$request->name;
        $student->phone=$request->phone;
        $student->address=$request->address;
        $student->save();

        // return redirect()->with('success','تم اضافة الطالب بناجح')->route('student.index');

        return redirect()->route('student.index')->with('success', 'تم إضافة الطالب بنجاح');

    }

    // get your form edit student


    public function edit($id){

        $student=Student::findOrFail($id);

        return view('students.update',compact('student'));
        

    }

    // update student


    public function update(Request $request ,$id){

        $validatd=$request->validate([

            'name'=> 'required|string|min:3',
            'phone'=> 'required|string|max:11|min:6',
            'address'=> 'required|string|max:20',

        ]);

        $student=Student::findOrFail($id);

    $student->update($validatd);

    return redirect()->route('student.index')->with('success', 'تم تعديل بيانات الطالب بنجاح');



    }

    // delete student

    public function destory($id){

        $student=Student::findOrFail($id);

        $student->delete();

        return back()->with('delete', 'تم حذف الطالب بنجاح');


    }


}
