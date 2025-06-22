<?php

namespace Sabbir\ResponseBuilder\Services;

use Illuminate\Support\Facades\Schema;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Sabbir\ResponseBuilder\Constants\ApiCodes;
use Sabbir\ResponseBuilder\Traits\ResponseHelperTrait;
use Sabbir\ResponseBuilder\Traits\FuzzySearchTrait;

class ResourceControllerService
{
    use ResponseHelperTrait, FuzzySearchTrait;

    protected $request;
    protected $table_name;
    protected $model;

    public function setvalue($request, $model)
    {
        $this->request = $request;
        $this->model = $model;
        $this->table_name = $model->getTable();
    }

    public function performIndex($object = null, $message = null)
    {
        $columns = Schema::getColumnListing($this->table_name);

        $query = QueryBuilder::for($object ?? $this->model::class)
            ->select("{$this->table_name}.*")
            ->allowedFields($this->model->allowedFields ?? $columns)
            ->allowedFilters($this->model->allowedFilters ?? $columns)
            ->allowedSorts($this->model->allowedSorts ?? $columns)
            ->allowedIncludes($this->model->allowedIncludes ?? []);

        if ($this->request->filled('search')) {
            $query = $this->applyFuzzySearch($query, $this->request->input('search'));
        }

        $perPage = $this->request->per_page == -1 ? $this->model->count() : ($this->request->per_page ?? 10);
        $data = $query->paginate($perPage);

        return $this->successResponse(
            $data,
            ApiCodes::OK,
            $message ?? ucfirst($this->table_name) . ' list get successfully'
        );
    }

    // Similar methods: performStore, performUpdate, performDestroy, etc.
    public function performCreate() {}
    public function performStore($request = null, $message = null,  $moreData = null)
    {
        $data = $moreData ?? $this->model::create($request ?? $this->request->toArray());
        return $this->successResponse(
            $data,
            ApiCodes::CREATED,
            $message ?? ucfirst($this->table_name) . ' store successfully',
            HttpResponse::HTTP_CREATED

        );
    }
    public function performShow($message = null, $data = null)
    {
        return $this->successResponse(
            $data,
            ApiCodes::OK,
            $message ?? ucfirst($this->table_name) . ' item view successfully'
        );
    }
    public function performEdit() {}
    public function performUpdate($request = null, $data = null, $message = null, $moreData = null)
    {
        $data = $moreData ?? $data->update($request ?? $this->request->toArray());
        return $this->successResponse(
            null,
            ApiCodes::OK,
            $message ?? ucfirst($this->table_name) . ' item updated successfully',
            HttpResponse::HTTP_OK

        );
    }
    public function performDestroy($data = null, $message = null)
    {
        isset($data) ? $data->delete() : null;
        return $this->successResponse(
            null,
            ApiCodes::OK,
            $message ?? ucfirst($this->table_name) . ' item deleted successfully',
            HttpResponse::HTTP_OK

        );
    }
}
