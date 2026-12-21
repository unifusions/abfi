<?php


namespace App\Domains\AccessControl\Traits;

use App\Domains\AccessControl\Scopes\BaseOrganizationScope;
use App\Domains\AccessControl\Scopes\OrganizationScope;

trait HasOrganizationScope
{
    protected static function bootHasOrganizationScope(): void
    {
        static::addGlobalScope(new BaseOrganizationScope());
    }
}