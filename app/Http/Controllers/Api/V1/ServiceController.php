<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexServiceRequest;
use App\Http\Requests\Api\V1\StoreServiceRequest;
use App\Http\Requests\Api\V1\UpdateServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Support\ServiceCache;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group Services
 *
 * Services sold to a customer. Reads are cached; writes invalidate the cache immediately.
 */
class ServiceController extends Controller
{
    public function __construct(private readonly ServiceCache $cache) {}

    /**
     * List all services
     *
     * Repeated calls with the same query string are served from the cache until a service or
     * customer changes. Each service carries its customer.
     *
     * @apiResourceCollection App\Http\Resources\ServiceResource
     *
     * @apiResourceModel App\Models\Service with=customer paginate=15
     */
    public function index(IndexServiceRequest $request): JsonResponse
    {
        $payload = $this->cache->remember(
            $request->cacheKey('index'),
            fn () => ServiceResource::collection(
                Service::query()
                    ->with('customer')
                    ->search($request->searchTerm())
                    ->ofStatus($request->status())
                    ->forCustomer($request->customerId())
                    ->sorted($request->sortColumn(), $request->sortDirection())
                    ->paginate($request->perPage())
                    ->withQueryString()
            )->response()->getData(true)
        );

        return response()->json($payload);
    }

    /**
     * Create a service
     *
     * customer_id is required here. To create a service for a customer you already have, use
     * POST /customers/{customer}/services instead.
     *
     * @apiResource status=201 App\Http\Resources\ServiceResource
     *
     * @apiResourceModel App\Models\Service with=customer
     */
    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = Service::create($request->validated());

        return ServiceResource::make($service->load('customer'))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * View a service
     *
     * Cached until the service or its customer changes.
     *
     * The model is looked up inside the cache callback rather than through route model binding,
     * so a cache hit costs no database query at all. The route constrains {service} to digits.
     *
     * @urlParam id integer required The id of the service. Example: 1
     *
     * @apiResource App\Http\Resources\ServiceResource
     *
     * @apiResourceModel App\Models\Service with=customer
     *
     * @response 404 scenario="Service not found" {"message": "Resource not found."}
     */
    public function show(int $service): JsonResponse
    {
        $payload = $this->cache->remember(
            "show:{$service}",
            fn () => ServiceResource::make(
                Service::with('customer')->findOrFail($service)
            )->response()->getData(true)
        );

        return response()->json($payload);
    }

    /**
     * Update a service
     *
     * Send only the fields you want to change; PUT and PATCH behave identically. Passing
     * customer_id moves the service to another customer.
     *
     * @urlParam id integer required The id of the service. Example: 1
     *
     * @apiResource App\Http\Resources\ServiceResource
     *
     * @apiResourceModel App\Models\Service with=customer
     *
     * @response 404 scenario="Service not found" {"message": "Resource not found."}
     */
    public function update(UpdateServiceRequest $request, Service $service): ServiceResource
    {
        $service->update($request->validated());

        return ServiceResource::make($service->load('customer'));
    }

    /**
     * Delete a service
     *
     * @urlParam id integer required The id of the service. Example: 1
     *
     * @response 200 {"message": "Service deleted."}
     * @response 404 scenario="Service not found" {"message": "Resource not found."}
     */
    public function destroy(Service $service): JsonResponse
    {
        $service->delete();

        return response()->json(['message' => 'Service deleted.']);
    }
}
