<?php

namespace App\Controllers;
use App\Models\RecordModel;

class RecordsController extends BaseController
{
    public function create()
    {
        return view('records/create');
    }

    public function store()
    {
        $rules = [
            'title' => 'required|min_length[3]',
            'description' => 'required',
            'field1' => 'required',
            'field2' => 'required'
        ];

        if (! $this->validate($rules)) {
            return view('records/create', [
                'validation' => $this->validator
            ]);
        }

        $model = new RecordModel();
        $model->save([
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'field1' => $this->request->getPost('field1'),
            'field2' => $this->request->getPost('field2'),
        ]);

        return redirect()->to('/records')->with('success', 'Record created successfully!');
    }
}