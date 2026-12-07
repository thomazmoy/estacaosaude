<?php

declare(strict_types=1);

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Models\Permission;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    /**
     * @var array<int, string>
     */
    protected array $permissionSlugsToSync = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->permissionSlugsToSync = [];

        foreach ($data as $key => $value) {
            if (str_starts_with($key, 'perm_')) {
                if ($value) {
                    $this->permissionSlugsToSync[] = str_replace('__', '.', substr($key, 5));
                }
                unset($data[$key]);
            }
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $permissionIds = Permission::whereIn('slug', $this->permissionSlugsToSync)->pluck('id');
        $this->record->permissions()->sync($permissionIds);
    }
}
