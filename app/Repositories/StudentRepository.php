<?php

namespace App\Repositories;

use App\Models\Students;

class StudentRepository
{
    
    public function getStudents()
    {
        return Students::all();
    }

   
    public function createStudent($data)
    {
       
        return Students::create($data);
    }

    
    public function deleteStudent($id) {
    
        $student = Students::findOrFail($id);

        return $student->delete();
    }

    
    public function updateStudent($id, $data) {

         $student = Students::findOrFail($id);

        $student->update($data);
        
        return $student;
}
}