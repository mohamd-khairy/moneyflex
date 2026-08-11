<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexServiceRequest;
use App\Http\Requests\Api\V1\StoreServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Customer;
use App\Support\ServiceCache;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group Services
 *
 * Services scoped to a single customer: /api/v1/customers/{customer}/services.
 */
class CustomerServiceController extends Controller
{
    public function __construct(private readonly ServiceCache $cache) {}

    /**
     * View the services of a customer
     *
     * Same filters as "List all services", minus customer_id, which the URL already fixes.
     * Cached per customer.
     *
     * @urlParam customer_id integer required The id of the customer. Example: 1
     *
     * @apiResourceCollection App\Http\Resources\ServiceResource
     *
     * @apiResourceModel App\Models\Service with=customer paginate=15
     *
     * @response 404 scenario="Customer not found" {"message": "Resource not found."}
     */
    public function index(IndexServiceRequest $request, Customer $customer): JsonResponse
    {
        $payload = $this->cache->remember(
            $request->cacheKey("customer:{$customer->getKey()}:index"),
            fn () => ServiceResource::collection(
                $customer->services()
                    ->with('customer')
                    ->search($request->searchTerm())
                    ->ofStatus($request->status())
                    ->sorted($request->sortColumn(), $request->sortDirection())
                    ->paginate($request->perPage())
                    ->withQueryString()
            )->response()->getData(true)
        );

        return response()->json($payload);
    }

    /**
     * Create a service for a customer
     *
     * The owner comes from the URL. Sending customer_id in the body is rejected with 422 rather
     * than ignored, so a mismatch can never pass silently.
     *
     * @urlParam customer_id integer required The id of the customer. Example: 1
     *
     * @apiResource status=201 App\Http\Resources\ServiceResource
     *
     * @apiResourceModel App\Models\Service with=customer
     *
     * @response 404 scenario="Customer not found" {"message": "Resource not found."}
     */
    public function store(StoreServiceRequest $request, Customer $customer): JsonResponse
    {
        $service = $customer->services()->create($request->validated());

        return ServiceResource::make($service->load('customer'))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
