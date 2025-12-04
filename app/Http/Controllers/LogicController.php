<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LogicController extends Controller
{
    public function index()
    {
        return view('logic.fibonacci');
    }

    public function calculate(Request $request)
    {
        // Validasi input
        $request->validate([
            'n1' => 'required|numeric|min:1',
            'n2' => 'required|numeric|min:1',
        ]);

        $n1 = $request->n1;
        $n2 = $request->n2;

        // Hitung nilai fibonacci masing-masing
        $fib1 = $this->getFibonacci($n1);
        $fib2 = $this->getFibonacci($n2);

        // Jumlahkan
        $total = $fib1 + $fib2;

        return back()->with([
            'success' => true,
            'n1' => $n1,
            'n2' => $n2,
            'fib1' => $fib1,
            'fib2' => $fib2,
            'total' => $total
        ]);
    }

    // Fungsi Logika Deret Fibonacci (Iterative)
    // Urutan: 1, 1, 2, 3, 5, 8, ...
    private function getFibonacci($n)
    {
        if ($n <= 0) return 0;
        if ($n == 1) return 1;

        $a = 0; // Mewakili F(n-2) awalnya 0
        $b = 1; // Mewakili F(n-1) awalnya 1

        for ($i = 2; $i <= $n; $i++) {
            $temp = $a + $b;
            $a = $b;
            $b = $temp;
        }

        return $b;
    }
}
