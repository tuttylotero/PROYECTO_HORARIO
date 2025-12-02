<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Activity;

use Illuminate\Database\Eloquent\Model;
use App\Models\Activity;
use App\MoonShine\Resources\Activity\Pages\ActivityIndexPage;
use App\MoonShine\Resources\Activity\Pages\ActivityFormPage;
use App\MoonShine\Resources\Activity\Pages\ActivityDetailPage;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Contracts\Core\PageContract;

/**
 * @extends ModelResource<Activity, ActivityIndexPage, ActivityFormPage, ActivityDetailPage>
 */
class ActivityResource extends ModelResource
{
    protected string $model = Activity::class;

    protected string $title = 'Activities';
    public string $column = 'nombre';

    protected bool $withPolicy = true;
    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            ActivityIndexPage::class,
            ActivityFormPage::class,
            ActivityDetailPage::class,
        ];
    }
}
