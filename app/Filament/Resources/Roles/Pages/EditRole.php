<?php

declare(strict_types=1);

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Models\Permission;
use App\Models\Role;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    /**
     * @var array<int, string>
     */
    protected array $permissionSlugsToSync = [];

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->hidden(fn (Role $record): bool => (bool) $record->is_system),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $activePermSlugs = $this->record->permissions()->pluck('slug')->toArray();

        foreach (Permission::where('slug', '!=', 'roles.manage')->get() as $perm) {
            $key = 'perm_'.str_replace('.', '__', $perm->slug);
            $isActive = in_array($perm->slug, $activePermSlugs, true);

            if (! $isActive && str_contains($perm->slug, '.')) {
                [$prefix, $action] = explode('.', $perm->slug, 2);
                if (in_array("{$prefix}.manage", $activePermSlugs, true)) {
                    $isActive = true;
                }
            }

            $data[$key] = $isActive;
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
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

    protected function afterSave(): void
    {
        $permissionIds = Permission::whereIn('slug', $this->permissionSlugsToSync)->pluck('id');
        $this->record->permissions()->sync($permissionIds);
    }
}
