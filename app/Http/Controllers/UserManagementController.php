<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class UserManagementController extends Controller
{
    public function index()
    {
        $users = [
            [
                'nama' => 'Ahmad Akbar Hanif',
                'npm' => '2317058061',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'S1 Ilmu Komputer'
            ],
                [
                'nama' => 'Fazrika',
                'npm' => '2317051051',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'S1 Ilmu Komputer'
            ],
                [
                'nama' => 'Allwer',
                'npm' => '2317051091',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'S1 Ilmu Komputer'
            ],
                [
                'nama' => 'Doni',
                'npm' => '2317451061',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'S1 Ilmu Komputer'
            ],
                [
                'nama' => 'Fudzan Ahzim',
                'npm' => '2317801061',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'S1 Ilmu Komputer'
            ]
        ];
        return view('user-management', compact('users'))
        ;
    }
}