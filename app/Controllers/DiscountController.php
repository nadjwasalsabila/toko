<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DiscountModel;

class DiscountController extends BaseController
{
    protected $discountModel;

    public function __construct()
    {
        helper('form');
        $this->discountModel = new DiscountModel();
    }

    public function index()
    {
        // Only accessible by admin, this can also be handled by a specific filter or within the view
        if (session()->get('role') != 'admin') {
            return redirect()->to('/')->with('failed', 'Akses ditolak.');
        }

        return view('diskon/index', [
            'discounts' => $this->discountModel->findAll()
        ]);
    }

    public function create()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/');

        $rules = [
            'tanggal' => [
                'rules'  => 'required|is_unique[discount.tanggal]',
                'errors' => [
                    'required'  => 'Tanggal harus diisi.',
                    'is_unique' => 'Diskon untuk tanggal ini sudah ada.'
                ]
            ],
            'nominal' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Nominal harus diisi.',
                    'numeric'  => 'Nominal harus berupa angka.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            $validation = \Config\Services::validation();
            return redirect()->back()->withInput()->with('failed', $validation->listErrors());
        }

        $dataForm = [
            'tanggal' => $this->request->getPost('tanggal'),
            'nominal' => $this->request->getPost('nominal')
        ];

        $this->discountModel->insert($dataForm);

        return redirect()->to('diskon')->with('success', 'Data Diskon Berhasil Ditambah');
    }

    public function edit($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/');

        $rules = [
            'nominal' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Nominal harus diisi.',
                    'numeric'  => 'Nominal harus berupa angka.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            $validation = \Config\Services::validation();
            return redirect()->back()->withInput()->with('failed', $validation->listErrors());
        }

        $dataForm = [
            // tanggal is readonly so we don't update it, or we simply don't take from POST to prevent tampering
            'nominal' => $this->request->getPost('nominal')
        ];

        $this->discountModel->update($id, $dataForm);

        return redirect()->to('diskon')->with('success', 'Data Diskon Berhasil Diubah');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/');
        
        $this->discountModel->delete($id);

        return redirect()->to('diskon')->with('success', 'Data Diskon Berhasil Dihapus');
    }
}
