<?php
// app/Models/Sakila/Rental.php
namespace App\Models\Sakila;

class Rental extends SakilaModel
{
    protected $table = 'rental';
    protected $primaryKey = 'rental_id';
}
