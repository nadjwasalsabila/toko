<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;

class PembelianController extends BaseController
{
    protected $transactionModel;
    protected $transactionDetailModel;

    public function __construct()
    {
        helper(['number', 'form']);
        $this->transactionModel = new TransactionModel();
        $this->transactionDetailModel = new TransactionDetailModel();
    }

    public function index()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/')->with('failed', 'Akses ditolak.');
        }

        $transactions = $this->transactionModel->findAll();
        $transactionIds = array_column($transactions, 'id');

        $products = [];
        if (!empty($transactionIds)) {
            $products = $this->transactionDetailModel->getProductsByTransactionIds($transactionIds);
        }

        $data = [
            'transactions' => $transactions,
            'products'     => $products
        ];

        return view('pembelian/index', $data);
    }

    public function status($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/');
        }

        $transaction = $this->transactionModel->find($id);
        if ($transaction) {
            $newStatus = ($transaction['status'] == 0) ? 1 : 0;
            $this->transactionModel->update($id, ['status' => $newStatus]);
            return redirect()->to('pembelian')->with('success', 'Status transaksi berhasil diubah.');
        }

        return redirect()->to('pembelian')->with('failed', 'Transaksi tidak ditemukan.');
    }
}
