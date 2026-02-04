<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::orderBy('created_at', 'desc')->get();

        $income = Transaction::where('type', 'income')->sum('amount');
        $expense = Transaction::where('type', 'expense')->sum('amount');
        $balance = $income - $expense;

        return view('transactions.index', compact(
            'transactions',
            'income',
            'expense',
            'balance'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'amount' => 'required|numeric',
            'type' => 'required',
        ]);

        Transaction::create(
            $request->only('title', 'amount', 'type')
        );

        return redirect()->back()->with('success', 'เพิ่มรายการเรียบร้อยแล้ว');
    }

    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'amount' => 'required|numeric',
            'type' => 'required',
        ]);

        Transaction::findOrFail($id)->update(
            $request->only('title', 'amount', 'type')
        );

        return redirect('/')->with('success', 'แก้ไขรายการเรียบร้อยแล้ว');
    }

    public function destroy($id)
    {
        Transaction::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'ลบรายการเรียบร้อยแล้ว');
    }
}
