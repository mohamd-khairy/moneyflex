<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexCustomerRequest;
use App\Http\Requests\Api\V1\StoreCustomerRequest;
use App\Http\Requests\Api\V1\UpdateCustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group Customers
 *
 * Create, read, update and delete customers.
 */
class CustomerController extends Controller
{
    /**
     * List customers
     *
     * Newest first. Unknown filter values are rejected with 422 rather than ignored, and blank
     * values ("?status=") mean "no filter". Results tie-break on id desc so paging stays stable
     * when the sorted column repeats.
     *
     * @apiResourceCollection App\Http\Resources\CustomerResource
     *
     * @apiResourceModel App\Models\Customer paginate=15
     */
    public function index(IndexCustomerRequest $request): AnonymousResourceCollection
    {
        $customers = Customer::query()
            ->search($request->searchTerm())
            ->ofStatus($request->status())
            ->sorted($request->sortColumn(), $request->sortDirection())
            ->paginate($request->perPage())
            ->withQueryString();

        return CustomerResource::collection($customers);
    }

    /**
     * Create a customer
     *
     * @apiResource status=201 App\Http\Resources\CustomerResource
     *
     * @apiResourceModel App\Models\Customer
     */
    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $customer = Customer::create($request->validated());

        return CustomerResource::make($customer)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * View a customer
     *
     * @urlParam id integer required The id of the customer. Example: 1
     *
     * @apiResource App\Http\Resources\CustomerResource
     *
     * @apiResourceModel App\Models\Customer
     *
     * @response 404 scenario="Customer not found" {"message": "Resource not found."}
     */
    public function show(Customer $customer): CustomerResource
    {
        return CustomerResource::make($customer);
    }

    /**
     * Update a customer
     *
     * Send only the fields you want to change; PUT and PATCH behave identically. An email that is
     * unchanged does not trip the unique rule.
     *
     * @urlParam id integer required The id of the customer. Example: 1
     *
     * @apiResource App\Http\Resources\CustomerResource
     *
     * @apiResourceModel App\Models\Customer
     *
     * @response 404 scenario="Customer not found" {"message": "Resource not found."}
     */
    public function update(UpdateCustomerRequest $request, Customer $customer): CustomerResource
    {
        $customer->update($request->validated());

        return CustomerResource::make($customer);
    }

    /**
     * Delete a customer
     *
     * The customer's services are deleted with them (ON DELETE CASCADE).
     *
     * @urlParam id integer required The id of the customer. Example: 1
     *
     * @response 200 {"message": "Customer deleted."}
     * @response 404 scenario="Customer not found" {"message": "Resource not found."}
     */
    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();

        return response()->json(['message' => 'Customer deleted.']);
    }
}
