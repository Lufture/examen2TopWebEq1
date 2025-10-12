<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Film extends Model
{
    use HasFactory;

    protected $table = 'film';
    protected $primaryKey = 'film_id';
    public $timestamps = false; // Sakila usa last_update

    protected $fillable = [
        'title',
        'description',
        'release_year',
        'language_id',
        'original_language_id',
        'rental_duration',
        'rental_rate',
        'length',
        'replacement_cost',
        'rating',
        'special_features',
    ];

    protected $casts = [
        'release_year' => 'integer',
        'rental_duration' => 'integer',
        'rental_rate' => 'decimal:2',
        'length' => 'integer',
        'replacement_cost' => 'decimal:2',
        'last_update' => 'datetime',
    ];

    // Relaciones
    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id', 'language_id');
    }

    public function originalLanguage()
    {
        return $this->belongsTo(Language::class, 'original_language_id', 'language_id');
    }

    public function categories()
    {
        return $this->belongsToMany(
            Category::class, 
            'film_category', 
            'film_id', 
            'category_id'
        );
    }

    public function actors()
    {
        return $this->belongsToMany(
            Actor::class, 
            'film_actor', 
            'film_id', 
            'actor_id'
        );
    }

    public function inventory()
    {
        return $this->hasMany(Inventory::class, 'film_id', 'film_id');
    }

    // Scopes
    public function scopeByTitle($query, $title)
    {
        return $query->where('title', 'like', "%{$title}%");
    }

    public function scopeByYear($query, $year)
    {
        return $query->where('release_year', $year);
    }

    public function scopeByRating($query, $rating)
    {
        return $query->where('rating', $rating);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->whereHas('categories', function($q) use ($categoryId) {
            $q->where('category_id', $categoryId);
        });
    }

    public function scopeAvailable($query, $storeId = null)
    {
        return $query->whereHas('inventory', function($q) use ($storeId) {
            $q->available();
            if ($storeId) {
                $q->where('store_id', $storeId);
            }
        });
    }

    // Métodos auxiliares
    public function getFormattedRentalRateAttribute()
    {
        return '$' . number_format($this->rental_rate, 2);
    }

    public function getFormattedReplacementCostAttribute()
    {
        return '$' . number_format($this->replacement_cost, 2);
    }

    public function getFormattedLengthAttribute()
    {
        if (!$this->length) return 'N/A';
        
        $hours = intval($this->length / 60);
        $minutes = $this->length % 60;
        
        if ($hours > 0) {
            return sprintf('%dh %dm', $hours, $minutes);
        }
        
        return sprintf('%dm', $minutes);
    }

    public function isAvailable($storeId = null)
    {
        $query = $this->inventory()->available();
        if ($storeId) {
            $query->where('store_id', $storeId);
        }
        return $query->exists();
    }

    public function getAvailableCopies($storeId = null)
    {
        $query = $this->inventory()->available();
        if ($storeId) {
            $query->where('store_id', $storeId);
        }
        return $query->count();
    }

    public function getTotalCopies($storeId = null)
    {
        $query = $this->inventory();
        if ($storeId) {
            $query->where('store_id', $storeId);
        }
        return $query->count();
    }
}