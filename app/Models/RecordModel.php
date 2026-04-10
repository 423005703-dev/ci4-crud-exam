<?php

namespace App\Models;
use CodeIgniter\Model;

class RecordModel extends Model
{
    protected $table = 'records';
    protected $allowedFields = ['title','description','field1','field2','created_at','updated_at'];
    protected $useTimestamps = true;
}