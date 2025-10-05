<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Company;
use App\Http\Requests\EmployeeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
    if ($request->ajax()) {
            $query = Employee::with('company');
            return datatables()->of($query)
                ->addColumn('company', function($employee) {
                    return $employee->company ? $employee->company->name : '';
                })
                ->addColumn('actions', function($row) {
                    $edit = '<a href="'.route('employees.edit', $row->id).'" class="btn btn-sm btn-warning">Edit</a>';
                    $delete = '<a onclick="commonDelete(\'' . route('employees.destroy', $row->id) . '\')" class="btn btn-danger btn-sm m-1">Delete</a>';
                    return $edit.' '.$delete;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        return view('employees.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $companies = Company::all();
    return view('employees.create', compact('companies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $validated = app(EmployeeRequest::class)->validated();
    if ($request->hasFile('screenshot')) {
        $screenshotPath = Storage::putFile('employee/screenshot', $request->file('screenshot'));
        $validated['screenshot'] = $screenshotPath;
    }

    if ($request->hasFile('document')) {
        $documentPath = Storage::putFile('employee/documents', $request->file('document'));
        $validated['document'] = $documentPath;
    }
    Employee::create($validated);
    return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    $employee = Employee::with('company')->findOrFail($id);
    return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    $employee = Employee::findOrFail($id);
    $companies = Company::all();
    return view('employees.create', compact('employee', 'companies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);
        $validated = app(EmployeeRequest::class)->validated();
        if ($request->hasFile('screenshot')) {
            if ($employee->screenshot) {
                Storage::delete($employee->screenshot);
            }
            $screenshotPath = Storage::putFile('employee/screenshot', $request->file('screenshot'));
            $validated['screenshot'] = $screenshotPath;
        }
        if ($request->hasFile('document')) {
            if ($employee->document) {
                Storage::delete($employee->document);
            }
            $documentPath = Storage::putFile('employee/documents', $request->file('document'));
            $validated['document'] = $documentPath;
        }
        $employee->update($validated);
        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
        return response(['status' => 'success', 'message' => 'Employee deleted Successfully!']);
    }
}
