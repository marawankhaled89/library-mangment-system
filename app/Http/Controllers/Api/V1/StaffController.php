<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\StaffService;
use Illuminate\Http\Request;

class StaffController extends Controller
{
public function __construct(private StaffService $staffService){}

public function storeLibrarian(Request $request)
{
    $data = $request->only(['name', 'email', 'password', 'preferred_locale']);
    $staff = $this->staffService->createLibrarian($data);

    return response()->json(['message' => 'Librarian created successfully.', 'staff' => $staff], 201);

}
public function storeAdmin(Request $request)
{
    $data = $request->only(['name', 'email', 'password', 'preferred_locale']);
    $staff = $this->staffService->createAdmin($data);

    return response()->json(['message' => 'Admin created successfully.', 'staff' => $staff], 201);

}
}
