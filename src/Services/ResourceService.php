<?php

namespace Sabbir\ResponseBuilder\Services;

use Sabbir\ResponseBuilder\Contracts\ResourceServiceInterface;

class ResourceService implements ResourceServiceInterface
{
    public function index()
    {
        return ['message' => 'Index from ResourceService'];
    }

    public function show($id)
    {
        return ['message' => "Show item $id"];
    }

    public function store(array $data)
    {
        return ['message' => 'Stored', 'data' => $data];
    }

    public function update($id, array $data)
    {
        return ['message' => "Updated item $id", 'data' => $data];
    }

    public function destroy($id)
    {
        return ['message' => "Deleted item $id"];
    }
}
