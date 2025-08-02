<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Phone_number;
use APP\Models\Companie;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $users = User::with('Companie')->with('PhoneNumber')->get();
        // show the single user data
        // $users = User::with('Companie')->with('PhoneNumber')->find(2);
        // return $users;
        // $users = User::with('Companie')->with('PhoneNumber')->find(2);
        // return $users;
        // echo $users->name . "<br/>";
        // echo $users->Companie->company_name . "<br/>";
        // echo $users->PhoneNumber->number . "<br/>";
        $users = User::with('Companie')->with('PhoneNumber')->get();
        foreach ($users as $user) {
            echo $user->name . "<br/>";
            echo $user->Companie->company_name . "<br/>";
            echo $user->PhoneNumber->number . "<br/>";
            echo "<hr/>";
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
