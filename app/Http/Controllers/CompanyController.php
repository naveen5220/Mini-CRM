<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Http\Requests\CompanyRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $companies = Company::select(['id', 'name', 'email', 'logo', 'website']);
            return \Yajra\DataTables\DataTables::of($companies)
                ->addColumn('logo', function($row) {
                    return $row->logo ? '<img src="'.Storage::url($row->logo).'" width="50" />' : '';
                })
                ->addColumn('actions', function($row) {
                    $edit = '<a href="'.route('companies.edit', $row->id).'" class="btn btn-sm btn-warning">Edit</a>';
                    $delete = '<a onclick="commonDelete(\'' . route('companies.destroy', $row->id) . '\')" class="btn btn-danger btn-sm m-1">Delete</a>';
                    return $edit.' '.$delete;
                })
                ->rawColumns(['logo', 'actions'])
                ->make(true);
        }
        return view('companies.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    return view('companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = app(CompanyRequest::class)->validated();
        if ($request->hasFile('logo')) {
            $logoPath = Storage::putFile('company/logos', $request->file('logo'));
            $validated['logo'] = $logoPath;
        }

        Company::create($validated);
        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    $company = Company::findOrFail($id);
    return view('companies.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    $company = Company::findOrFail($id);
    return view('companies.create', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $company = Company::findOrFail($id);
        $validated = app(CompanyRequest::class)->validated();
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            $logoPath = Storage::putFile('company/logos', $request->file('logo'));
            $validated['logo'] = $logoPath;
            if ($company->logo) {
                Storage::delete($company->logo);
            }
        }
        $company->update($validated);
        return redirect()->route('companies.index')->with('success', 'Company updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $company = Company::findOrFail($id);
        if ($company->logo) {
            Storage::delete(str_replace('storage/', 'public/', $company->logo));
        }
        $company->delete();
        return response(['status' => 'success', 'message' => 'Company deleted Successfully!']);
    }
}
