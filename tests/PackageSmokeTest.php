<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Sabbir\ResponseBuilder\Services\ResourceService;
use Sabbir\ResponseBuilder\Contracts\ResourceServiceInterface;
use Sabbir\ResponseBuilder\Traits\ResponseHelperTrait;
use Sabbir\ResponseBuilder\Traits\FuzzySearchTrait;
use Sabbir\ResponseBuilder\Constants\ApiCodes;

class PackageSmokeTest extends TestCase
{
    public function test_service_implements_interface()
    {
        $this->assertInstanceOf(ResourceServiceInterface::class, new ResourceService());
    }

    public function test_service_has_crud_methods()
    {
        $service = new ResourceService();
        foreach (['index', 'store', 'show', 'update', 'destroy'] as $method) {
            $this->assertTrue(method_exists($service, $method));
        }
    }

    public function test_response_helper_trait_is_available()
    {
        $this->assertTrue(trait_exists(ResponseHelperTrait::class));
    }

    public function test_fuzzy_search_trait_is_available()
    {
        $this->assertTrue(trait_exists(FuzzySearchTrait::class));
    }

    public function test_api_codes_constants_exist()
    {
        $this->assertEquals(200, ApiCodes::OK);
        $this->assertEquals(201, ApiCodes::CREATED);
        $this->assertEquals(400, ApiCodes::BAD_REQUEST);
        $this->assertEquals(422, ApiCodes::UNPROCESSABLE_ENTITY);
    }
}
