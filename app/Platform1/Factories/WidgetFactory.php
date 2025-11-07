<?php
declare(strict_types=1);

namespace App\Platform1\Factories;

use App\Platform1\Client;
use App\Platform1\Models\Widget;
use Illuminate\Pagination\LengthAwarePaginator;

class WidgetFactory
{
    public function __construct(protected Client $client)
    {

    }

    public function create(): Widget
    {
        return app()->make(Widget::class);
    }

    public function paginate(int $page = 1, int $perPage = 50, array $filters = []): LengthAwarePaginator
    {
        $result = $this->client->get('/widgets', [
            'page' => $page,
            'per_page' => $perPage,
            'filters' => $filters,
        ]);
        $items = array_map(function ($item) {
            return $this->create()->populateFromApi($item);
        }, $result->items);
        return new LengthAwarePaginator($items, $result->total, $result->per_page, $result->page);
    }
}
