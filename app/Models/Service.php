<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
  public $timestamps = false;

  public function scategory()
  {
    return $this->belongsTo('App\Models\Scategory');
  }

  public function portfolios()
  {
    return $this->hasMany('App\Portfolio');
  }

  public function faqs(): HasMany
  {
      return $this->hasMany(ServiceFaq::class);
  }

  public function language()
  {
    return $this->belongsTo('App\Models\Language');
  }

  /**
     * Scope a query to search blog by title or content.
     *
     * @param  $query
     * @param string $search
     * @return Builder
     */
    public function scopeSearch($query, string $search): Builder
    {
        return $query->where('title', 'like', '%' . $search . '%');
    }

    /**
     * Scope a query to only include specific columns.
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeBasic(Builder $query): Builder
    {
        return $query->select('slug', 'title', 'main_image','icon', 'content','summary' ,'views_count', 'scategory_id', 'feature',
                'meta_keywords', 'meta_description', 'created_at', 'updated_at'
            );
    }

    /**
     * Scope a query to only include breaking news blogs.
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeBreakingNews(Builder $query): Builder
    {
        return $query->where('breaking_news', 1);
    }

    /**
     * Scope popular blogs.
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopePopular(Builder $query): Builder
    {
        return $query->orderByDesc('views_count');
    }
}
