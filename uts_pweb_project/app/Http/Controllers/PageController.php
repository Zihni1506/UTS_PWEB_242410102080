<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
        $username = $request->input('username');
        return redirect()->route('dashboard', ['username' => $username]);
    }

    public function dashboard(Request $request)
    {
        $username = $request->query('username', 'Guest');
        return view('dashboard', compact('username'));
    }

    public function pengelolaan()
    {
        $items = [
            ['id' => 1, 'name' => 'Produk A', 'stock' => 12, 'price' => 125000],
            ['id' => 2, 'name' => 'Produk B', 'stock' => 5,  'price' => 85000],
            ['id' => 3, 'name' => 'Produk C', 'stock' => 20, 'price' => 45000],
            ['id' => 4, 'name' => 'Produk D', 'stock' => 0,  'price' => 200000],
        ];
        return view('pengelolaan', compact('items'));
    }

    public function profile(Request $request)
    {
        $username = $request->query('username', 'Guest');
        $profile = [
            'username' => $username,
            'email' => strtolower($username).'@example.com',
            'role' => 'Pengguna',
        ];
        return view('profile', compact('profile'));
    }
}
