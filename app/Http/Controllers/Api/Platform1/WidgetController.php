<?php

namespace App\Http\Controllers\Api\Platform1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Platform1\WidgetResource;
use App\Platform1\Factories\WidgetFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class WidgetController extends Controller
{
    public function index(WidgetFactory $factory, Request $request): ResourceCollection
    {
        $page = $factory->paginate(
            page: $request->input('page', 1),
            perPage: $request->input('per_page', 25)
        );
        return WidgetResource::collection($page);
    }
}
