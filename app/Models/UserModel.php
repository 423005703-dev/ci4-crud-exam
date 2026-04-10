<?php namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';       // pangalan ng table sa database
    protected $primaryKey = 'id';          // primary key column

    protected $allowedFields = [
        'name',
        'email',
        'password',
        'created_at'
    ];

    // optional: kung gusto mong automatic na maglagay ng timestamps
    protected $useTimestamps = false;
}
