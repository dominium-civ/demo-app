<?php

namespace Theme\Homzen\Http\Controllers;

use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Language\Facades\Language;
use Botble\Location\Models\City;
use Botble\Location\Repositories\Interfaces\CityInterface;
use Botble\RealEstate\Enums\PropertyTypeEnum;
use Botble\RealEstate\Facades\RealEstateHelper;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Botble\SeoHelper\Facades\SeoHelper;
use Botble\Theme\Facades\Theme;
use Botble\Theme\Http\Controllers\PublicController;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Theme\Homzen\Actions\GetProjectsAction;
use Theme\Homzen\Actions\GetPropertiesAction;
use Theme\Homzen\Http\Resources\ProjectResource;
use Theme\Homzen\Http\Resources\PropertyResource;

class HomzenController extends PublicController
{
    public function ajaxGetProperties(Request $request, GetPropertiesAction $getPropertiesAction): BaseHttpResponse
    {
        $request->validate([
            'type' => ['nullable', Rule::in(PropertyTypeEnum::values())],
            'limit' => ['required', 'integer'],
            'is_featured' => ['boolean'],
            'category_id' => ['nullable', 'string'],
            'category_ids' => ['nullable', 'array'],
        ]);

        $cacheKey = 'ajax_properties_' . md5(serialize($request->only([
            'type', 'limit', 'is_featured', 'category_id', 'category_ids',
        ])) . app()->getLocale());

        $html = Cache::remember($cacheKey, 600, function () use ($request, $getPropertiesAction) {
            $properties = $getPropertiesAction->handle(
                $request->integer('limit', 6),
                $request->input('category_id'),
                $request->string('type'),
                $request->boolean('is_featured'),
                (array) $request->input('category_ids', [])
            );

            return view(
                Theme::getThemeNamespace('views.real-estate.properties.index'),
                ['properties' => $properties, 'itemsPerRow' => 3]
            )->render();
        });

        return $this->httpResponse()->setData($html);
    }

    public function ajaxGetPropertiesForMap(Request $request): JsonResource
    {
        $validated = $request->validate([
            'k' => ['nullable', 'string'],
            'type' => ['nullable', Rule::in(PropertyTypeEnum::values())],
            'bedroom' => ['nullable'],
            'bathroom' => ['nullable'],
            'floor' => ['nullable'],
            'min_price' => ['nullable', 'numeric'],
            'max_price' => ['nullable', 'numeric'],
            'min_square' => ['nullable', 'numeric'],
            'max_square' => ['nullable', 'numeric'],
            'project' => ['nullable', 'string'],
            'category_id' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'city_id' => ['nullable', 'integer'],
            'state' => ['nullable', 'string'],
            'state_id' => ['nullable', 'integer'],
            'location' => ['nullable', 'string'],
        ]);

        $validated['keyword'] = $validated['k'] ?? null;

        $params = [
            'with' => RealEstateHelper::getPropertyRelationsQuery(),
            'paginate' => [
                'per_page' => 20,
                'current_paged' => $request->integer('page', 1),
            ],
        ];

        $properties = app(PropertyInterface::class)->getProperties($validated, $params);

        return $this
            ->httpResponse()
            ->setData(PropertyResource::collection($properties))
            ->toApiResponse();
    }

    public function ajaxGetProjects(Request $request, GetProjectsAction $getProjectsAction): BaseHttpResponse
    {
        if (! RealEstateHelper::isEnabledProjects()) {
            return $this->httpResponse()->setData([]);
        }

        $request->validate([
            'limit' => ['required', 'integer'],
            'is_featured' => ['boolean'],
            'category_id' => ['nullable', 'string'],
            'category_ids' => ['nullable', 'array'],
        ]);

        $cacheKey = 'ajax_projects_' . md5(serialize($request->only([
            'limit', 'is_featured', 'category_id', 'category_ids',
        ])) . app()->getLocale());

        $html = Cache::remember($cacheKey, 600, function () use ($request, $getProjectsAction) {
            $projects = $getProjectsAction->handle(
                $request->integer('limit', 6),
                $request->input('category_id'),
                $request->boolean('is_featured'),
                (array) $request->input('category_ids', [])
            );

            return view(
                Theme::getThemeNamespace('views.real-estate.projects.grid'),
                compact('projects')
            )->render();
        });

        return $this->httpResponse()->setData($html);
    }

    public function ajaxSearchProjects(Request $request): BaseHttpResponse
    {
        $request->validate([
            'k' => ['nullable', 'string'],
        ]);

        $projects = Project::query()
            ->when($request->filled('k'), function (Builder $query) use ($request): void {
                $keyword = $request->input('k');

                if (is_plugin_active('language') && is_plugin_active('language-advanced') && Language::getCurrentLocale() != Language::getDefaultLocale()) {
                    $query->whereHas('translations', function ($q) use ($keyword): void {
                        $q->where('name', 'LIKE', '%' . $keyword . '%');
                    });
                } else {
                    $query->where('name', 'LIKE', '%' . $keyword . '%');
                }
            })
            ->select(['id', 'name'])
            ->take(10)
            ->oldest('name')
            ->get();

        return $this
            ->httpResponse()
            ->setData(view(
                Theme::getThemeNamespace('views.real-estate.partials.filters.projects-suggestion'),
                compact('projects')
            )->render());
    }

    public function ajaxGetProjectsForMap(Request $request, ProjectInterface $projectRepository)
    {
        $filters = $request->input();
        $filters['keyword'] = $filters['k'] ?? null;

        $cacheKey = 'ajax_projects_map_' . md5(serialize($filters) . $request->integer('page', 1) . app()->getLocale());

        $data = Cache::remember($cacheKey, 300, function () use ($filters, $request, $projectRepository) {
            $params = [
                'with' => RealEstateHelper::getProjectRelationsQuery(),
                'paginate' => [
                    'per_page' => 20,
                    'current_paged' => $request->integer('page', 1),
                ],
            ];

            return ProjectResource::collection($projectRepository->getProjects($filters, $params));
        });

        return $this
            ->httpResponse()
            ->setData($data)
            ->toApiResponse();
    }

    public function ajaxGetAllPropertiesForMap(Request $request): BaseHttpResponse
    {
        $validated = $request->validate([
            'k' => ['nullable', 'string'],
            'type' => ['nullable', Rule::in(PropertyTypeEnum::values())],
            'bedroom' => ['nullable'],
            'bathroom' => ['nullable'],
            'floor' => ['nullable'],
            'min_price' => ['nullable', 'numeric'],
            'max_price' => ['nullable', 'numeric'],
            'min_square' => ['nullable', 'numeric'],
            'max_square' => ['nullable', 'numeric'],
            'project' => ['nullable', 'string'],
            'category_id' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'city_id' => ['nullable', 'integer'],
            'state' => ['nullable', 'string'],
            'state_id' => ['nullable', 'integer'],
            'location' => ['nullable', 'string'],
        ]);

        $validated['keyword'] = $validated['k'] ?? null;

        $hasFilters = collect($validated)->filter()->isNotEmpty();
        $cacheKey = 'map_all_properties_' . md5(serialize($validated) . app()->getLocale());
        $cacheTtl = $hasFilters ? 60 : 300;

        $data = Cache::remember($cacheKey, $cacheTtl, function () use ($validated) {
            $params = [
                'with' => RealEstateHelper::getPropertyRelationsQuery(),
                'paginate' => [
                    'per_page' => 10000,
                    'current_paged' => 1,
                ],
            ];

            return PropertyResource::collection(
                app(PropertyInterface::class)->getProperties($validated, $params)
            )->resolve();
        });

        return $this->httpResponse()->setData($data);
    }

    public function ajaxGetAllProjectsForMap(Request $request, ProjectInterface $projectRepository): BaseHttpResponse
    {
        $validated = $request->validate([
            'k' => ['nullable', 'string'],
            'category_id' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'city_id' => ['nullable', 'integer'],
            'state' => ['nullable', 'string'],
            'state_id' => ['nullable', 'integer'],
            'location' => ['nullable', 'string'],
        ]);

        $validated['keyword'] = $validated['k'] ?? null;

        $hasFilters = collect($validated)->filter()->isNotEmpty();
        $cacheKey = 'map_all_projects_' . md5(serialize($validated) . app()->getLocale());
        $cacheTtl = $hasFilters ? 60 : 300;

        $data = Cache::remember($cacheKey, $cacheTtl, function () use ($validated, $projectRepository) {
            $params = [
                'with' => RealEstateHelper::getProjectRelationsQuery(),
                'paginate' => [
                    'per_page' => 10000,
                    'current_paged' => 1,
                ],
            ];

            return ProjectResource::collection(
                $projectRepository->getProjects($validated, $params)
            )->resolve();
        });

        return $this->httpResponse()->setData($data);
    }

    public function ajaxGetCities(Request $request)
    {
        if (! is_plugin_active('location')) {
            return $this->httpResponse()->setData([]);
        }

        $request->validate([
            'location' => ['nullable', 'string'],
            'page' => ['nullable', 'integer'],
            'minimal' => ['nullable', 'boolean'],
        ]);

        $cacheKey = 'ajax_cities_' . md5(serialize($request->only([
            'location', 'page', 'minimal',
        ])) . app()->getLocale());

        if ($request->boolean('minimal')) {
            $data = Cache::remember($cacheKey, 86400, function () use ($request) {
                $page = $request->integer('page', 1);
                $perPage = (int) theme_option('number_of_cities_per_page', 10);

                $query = City::query()
                    ->wherePublished()
                    ->with('state')
                    ->orderBy('name');

                if ($request->input('location')) {
                    $query->where('name', 'LIKE', '%' . $request->input('location') . '%');
                }

                $cities = $query->paginate($perPage, ['*'], 'page', $page);

                $items = $cities->map(function ($city) {
                    return [
                        'id' => $city->id,
                        'text' => $city->name . ($city->state ? ', ' . $city->state->name : ''),
                    ];
                });

                return [
                    'items' => $items,
                    'has_more' => $cities->hasMorePages(),
                    'total' => $cities->total(),
                ];
            });

            return $this->httpResponse()->setData($data)->toApiResponse();
        }

        $html = Cache::remember($cacheKey, 86400, function () use ($request) {
            $cities = app(CityInterface::class)->filters($request->input('location'));

            return view(
                Theme::getThemeNamespace('views.real-estate.partials.filters.cities-suggestion'),
                compact('cities')
            )->render();
        });

        return $this->httpResponse()->setData($html);
    }

    public function getWishlist(Request $request, PropertyInterface $propertyRepository, ProjectInterface $projectRepository)
    {
        abort_unless(RealEstateHelper::isEnabledWishlist(), 404);

        SeoHelper::setTitle(__('Wishlist'))
            ->setDescription(__('Wishlist'));

        $propertyWishlist = isset($_COOKIE['wishlist']) ? explode(',', $_COOKIE['wishlist']) : [];
        $propertyWishlist = array_filter($propertyWishlist);
        $projectWishlist = isset($_COOKIE['project_wishlist']) ? explode(',', $_COOKIE['project_wishlist']) : [];
        $projectWishlist = array_filter($projectWishlist);

        $properties = collect();
        $projects = collect();

        if (! empty($propertyWishlist)) {
            $properties = $propertyRepository->advancedGet([
                'condition' => [
                    ['re_properties.id', 'IN', $propertyWishlist],
                ],
                'order_by' => [
                    're_properties.id' => 'DESC',
                ],
                'paginate' => [
                    'per_page' => (int) theme_option('number_of_properties_per_page', 12),
                    'current_paged' => $request->integer('page', 1),
                ],
                'with' => RealEstateHelper::getPropertyRelationsQuery(),
            ]);
        }

        if (! empty($projectWishlist)) {
            $projects = $projectRepository->advancedGet([
                'condition' => [
                    ['re_projects.id', 'IN', $projectWishlist],
                ],
                'order_by' => [
                    're_projects.id' => 'DESC',
                ],
                'paginate' => [
                    'per_page' => (int) theme_option('number_of_properties_per_page', 12),
                    'current_paged' => $request->integer('page', 1),
                ],
                'with' => RealEstateHelper::getProjectRelationsQuery(),
            ]);
        }

        Theme::breadcrumb()->add(__('Wishlist'));

        return Theme::scope('real-estate.wishlist', compact('properties', 'projects'))->render();
    }
}
