<?php
// app/Models/Sakila/SakilaModel.php
namespace App\Models\Sakila;

use Illuminate\Database\Eloquent\Model;

abstract class SakilaModel extends Model
{
    protected $connection = 'mysql';
    public $timestamps = false;
    protected $guarded = [];
}
