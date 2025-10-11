<?php
// app/Models/Sakila/Film.php
namespace App\Models\Sakila;

class Film extends SakilaModel
{
    protected $table = 'film';
    protected $primaryKey = 'film_id';

    public function language()   { return $this->belongsTo(Language::class, 'language_id', 'language_id'); }
    public function categories() { return $this->belongsToMany(Category::class, 'film_category', 'film_id', 'category_id'); }
    public function actors()     { return $this->belongsToMany(Actor::class, 'film_actor', 'film_id', 'actor_id'); }
    public function inventories(){ return $this->hasMany(Inventory::class, 'film_id', 'film_id'); }
}
