<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function getAllEmp(){
        return Employee::all();
    }

    public function getOneEmp($id){
        $emp = Employee::findorfail($id);
        return $emp;
    }

    public function InsertEmp($name){
        $emp = new employee();
        $emp->name = "$name";
        $emp->save(); 
        return "Employee Inserted Successfully";
    }

    public function deleteemp($id){
        $emp = Employee::findorfail($id);
        $emp->delete();
        return "Employee Deleted Successfully";
    }

    public function updateemp($id){
        $emp = Employee::findorfail($id);
        $emp->name = "Shams";
        $emp->update();
        return "Employee Updated Successfully";
    }
}
