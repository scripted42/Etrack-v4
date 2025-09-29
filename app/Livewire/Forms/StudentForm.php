<?php

namespace App\Livewire\Forms;

use App\Models\Student;
use Livewire\Attributes\Rule;
use Livewire\Form;

class StudentForm extends Form
{
    public ?Student $student = null;

    #[Rule('required|string|max:255')]
    public string $name = '';

    #[Rule('required|string|max:255|unique:students,nis')]
    public string $nis = '';

    #[Rule('required|email|max:255|unique:students,email')]
    public string $email = '';

    #[Rule('nullable|string|max:20')]
    public string $phone = '';

    #[Rule('required|in:male,female')]
    public string $gender = '';

    #[Rule('nullable|date')]
    public string $birth_date = '';

    #[Rule('nullable|string|max:255')]
    public string $birth_place = '';

    #[Rule('nullable|string|max:255')]
    public string $address = '';

    #[Rule('nullable|string|max:255')]
    public string $city = '';

    #[Rule('required|in:VII,VIII,IX')]
    public string $class_name = '';

    #[Rule('required|string|max:10')]
    public string $class_number = '';

    #[Rule('nullable|string|max:255')]
    public string $parent_name = '';

    #[Rule('nullable|string|max:20')]
    public string $parent_phone = '';

    #[Rule('nullable|email|max:255')]
    public string $parent_email = '';

    #[Rule('required|in:active,inactive,graduated,transferred')]
    public string $status = 'active';

    public function setStudent(Student $student)
    {
        $this->student = $student;
        $this->name = $student->name;
        $this->nis = $student->nis;
        $this->email = $student->email;
        $this->phone = $student->phone;
        $this->gender = $student->gender;
        $this->birth_date = $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('Y-m-d') : '';
        $this->birth_place = $student->birth_place ?? '';
        $this->address = $student->address ?? '';
        $this->city = $student->city ?? '';
        $this->class_name = $student->class_name;
        $this->class_number = $student->class_number;
        $this->parent_name = $student->parent_name ?? '';
        $this->parent_phone = $student->parent_phone ?? '';
        $this->parent_email = $student->parent_email ?? '';
        $this->status = $student->status;
    }

    public function store()
    {
        $this->validate();

        Student::create([
            'name' => $this->name,
            'nis' => $this->nis,
            'email' => $this->email,
            'phone' => $this->phone ?: '',
            'gender' => $this->gender,
            'birth_date' => $this->birth_date ?: null,
            'birth_place' => $this->birth_place,
            'address' => $this->address ?: '',
            'city' => $this->city ?: '',
            'class_name' => $this->class_name,
            'class_number' => $this->class_number,
            'parent_name' => $this->parent_name,
            'parent_phone' => $this->parent_phone,
            'parent_email' => $this->parent_email,
            'academic_year' => '2024/2025',
            'status' => $this->status,
        ]);
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|max:255|unique:students,nis,' . $this->student->id,
            'email' => 'required|email|max:255|unique:students,email,' . $this->student->id,
            'phone' => 'nullable|string|max:20',
            'gender' => 'required|in:male,female',
            'birth_date' => 'nullable|date',
            'birth_place' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'class_name' => 'required|in:VII,VIII,IX',
            'class_number' => 'required|string|max:10',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'parent_email' => 'nullable|email|max:255',
            'status' => 'required|in:active,inactive,graduated,transferred',
        ]);

        $this->student->update([
            'name' => $this->name,
            'nis' => $this->nis,
            'email' => $this->email,
            'phone' => $this->phone ?: '',
            'gender' => $this->gender,
            'birth_date' => $this->birth_date ?: null,
            'birth_place' => $this->birth_place,
            'address' => $this->address ?: '',
            'city' => $this->city ?: '',
            'class_name' => $this->class_name,
            'class_number' => $this->class_number,
            'parent_name' => $this->parent_name,
            'parent_phone' => $this->parent_phone,
            'parent_email' => $this->parent_email,
            'academic_year' => '2024/2025',
            'status' => $this->status,
        ]);
    }

    public function delete()
    {
        $this->student->delete();
    }
}
