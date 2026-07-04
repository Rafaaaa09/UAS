<?php

namespace App\Models;

use CodeIgniter\Model;

class GaleriModel extends Model
{
    protected $table = 'galeri'; // pastikan table di DB bernama galeri
    protected $primaryKey = 'id';
    protected $allowedFields = ['judul', 'foto', 'deskripsi'];
}