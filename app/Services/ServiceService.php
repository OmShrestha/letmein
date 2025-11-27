<?php

namespace App\Services;

use App\Models\Scategory;
use App\Models\Service;
use App\Models\Tag;
use App\Models\Language;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;

readonly class ServiceService
{
    public const PAGE_LIMIT = 120;
    public int $langId;
    private int $pagination;

    public function __construct(
        public Service      $service,
        public Scategory $category,
        public Tag       $tag
    )
    {
        // if (session()->has('lang')) {
        //     print_r(session()->get('lang'));die('yes');
        // }else{
        //     die('no');
        // }
        // $this->langId     = getLang()?->id;
        $this->pagination = (request()->routeIs('*services*') || request()->routeIs('*tag*') || request()->routeIs('*category*'))
            ? 12 : self::PAGE_LIMIT;
    }

    /**
     * Get the latest services data
     */
    public function getLatestServices(int $limit = 0): Paginator
    {
        if(session()->has('lang')) {
          $this->langId = Language::where('code', session()->get('lang'))->first()->id;
        }else{
            $this->langId = Language::where('is_default', 1)->first()->id;
        }
        return $this->getServiceQuery()->orderByDesc('created_at')->simplePaginate($limit ?: $this->pagination);
    }

    /**
     * Get the popular services data
     */
    public function getPopularServices(int $limit = 0): Paginator
    {
        return $this->getServiceQuery()->orderByDesc('views_count')->simplePaginate($limit ?: $this->pagination);
    }

    /**
     * Get the breaking news data
     */
    public function getBreakingNews(int $limit = 0): Paginator
    {
        return $this->getServiceQuery()->where('feature', 1)->orderByDesc('created_at')->simplePaginate($limit ?: $this->pagination);
    }

    /**
     * Get services with category and tags, when category, tag or search is provided
     *
     * @param string|null $category
     * @param string|null $tag
     * @param string|null $search
     */
    public function getServicesBySearch(string $category = null, string $tag = null, string $search = null): Paginator
    {
        $query = $this->getServiceQuery();

        $query->when($category, fn($query, $category) => $query->whereHas('bcategory', function ($query) use ($category) {
            $query->where('slug', $category);
        }))
            ->when($tag, fn($query, $tag) => $query->whereHas('tags', function ($query) use ($tag) {
                $query->where('slug', $tag);
            }))
            ->when($search, fn($query, $search) => $query->search($search));

        return $query->latest()->simplePaginate($this->pagination);
    }

    /**
     * Get Category by slug
     * @param string $slug
     * @return Bcategory
     */
    public function getCategory()
    {
        return $this->category->where('status',1)->get(['name', 'slug']);
    }

    /**
     * Get Tag by slug
     * @param string $slug
     * @return Tag
     */
    public function getTag(string $slug): Tag
    {
        return $this->tag->query()
            ->where('slug', $slug)
            ->firstOrFail(['name', 'views_count', 'slug']);
    }

    /**
     * Get the featured services data
     */
    public function getFeaturedServices(): Paginator
    {
        return $this->getServiceQuery()->where('feature', 1)->orderByDesc('created_at')
            ->simplePaginate(self::PAGE_LIMIT);
    }
   

    /**
     * Get service by category and service slug
     *
     * @param string $category
     * @param string $service
     * @return Service
     */
    public function getService(string $service): Service
    {
        
        return $this->service->query()
            ->where('slug', $service)
            ->firstOrFail();
    }

    private function getServiceQuery(): Builder
    {

        return $this->service->query()
            ->with(['scategory:id,slug,name'])
            ->where('language_id', $this->langId)
            ->basic();
    }
}
