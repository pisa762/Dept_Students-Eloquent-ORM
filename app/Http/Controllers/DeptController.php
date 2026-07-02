<?php

namespace App\Http\Controllers;

use App\Models\Dept;
use Illuminate\Http\Request;

class DeptController extends Controller
{
    
    public function create()
    {
        return view('Dept.create');
    }

   
    public function store(Request $request)
    {
$data = $request->validate([
            'name' => 'required',
        ]);

        Dept::create($data);

        return redirect()->route('students.index'); 
       }   


    public function edit(Dept $dept)
    {
        return view('Dept.edit', compact('dept'));
    }

   
    public function update(Request $request, Dept $dept)
    {
        $data = $request->validate([
            'name' => 'required',
        ]);

        $dept->update($data);

        return redirect()->route('students.index');
    }
    
   }