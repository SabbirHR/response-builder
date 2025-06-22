<?php

namespace Sabbir\ResponseBuilder\Http\Controllers;

use Illuminate\Http\Request;
use Sabbir\ResponseBuilder\Services\ResourceService;

class ResourceController
{
    protected $resourceService;

    public function __construct(ResourceService $resourceService)
    {
        $this->resourceService = $resourceService;
    }

    public function index(Request $request)
    {
        return $this->resourceService->index();
    }

    // Other CRUD methods can be added here (show, store, update, destroy)
}
