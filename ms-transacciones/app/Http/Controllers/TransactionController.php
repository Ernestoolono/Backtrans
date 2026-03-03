<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        // 🔥 Trae la transacción junto con su categoría
        return response()->json(
            Transaction::with('category')->get()
        );
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'user_id' => 'required|exists:users,id',
        'amount' => 'required|numeric',
        'type' => 'required|in:ingreso,gasto',
        'description' => 'nullable|string',
        'category_id' => 'required|exists:categories,id',
        'transaction_date' => 'required|date',
        'payment_method' => 'required|string',
        'status' => 'nullable|in:pendiente,pagado,cancelado',
        'notes' => 'nullable|string',
    ]);

    $transaction = Transaction::create($data);

    return response()->json($transaction, 201);
}
}