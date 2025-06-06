<?php

namespace Modules\Common\Models;

use App\Models\Authorization\RolItem;

class AdminPermission
{
    public static function createGroup(string $key, string $text, int $index = 0): ListBarGrupo
    {
        $exists = ListBarGrupo::findByKey($key);
        if ($exists) {
            throw new \Exception("El grupo de permiso con clave '{$key}' ya existe.");
        }

        if ($index === 0 || $index < 0) {
            $index = ListBarGrupo::max('Indice');
            if ($index === null) {
                $index = 1;
            } else {
                $index++;
            }
        }

        $idGrupo = ListBarGrupo::max('IdListGrupo');
        $idGrupo = $idGrupo ? $idGrupo + 1 : 1;

        return ListBarGrupo::create([
            'IdListGrupo' => $idGrupo,
            'Clave' => $key,
            'Texto' => $text,
            'Indice' => $index,
        ]);
    }

    public static function deleteGroup(string $key): bool
    {
        $grupo = ListBarGrupo::findByKey($key);

        if (!$grupo) {
            return false;
        }

        return $grupo->delete();
    }

    public static function createItem(string $key, string $text, int $index = 0): ListBarItem
    {
        $parts = explode('.', $key);

        if (count($parts) !== 2) {
            throw new \Exception("Error: key must contain both group and item parts separated by a dot.");
        }

        [$groupKey, $itemKey] = $parts;

        $group = ListBarGrupo::findByKey($groupKey);
        if (!$group) {
            throw new \Exception("Error: group with key '{$groupKey}' not found.");
        }

        $exists = ListBarItem::key($key)->first();

        if ($exists) {
            throw new \Exception("Error: item with key '{$key}' already exists.");
        }

        if ($index === 0 || $index < 0) {
            $index = ListBarItem::where('IdListGrupo', $group->IdListGrupo)->max('Indice');

            if ($index === null) {
                $index = 1;
            } else {
                $index++;
            }
        }

        $data = [
            'Texto' => $text,
            'Clave' => $itemKey,
            'IdListGrupo' => $group->IdListGrupo,
            'Indice' => $index,
            'KeyIcon' => '',
        ];

        return ListBarItem::create($data);
    }

    public static function deleteItem(string $key, bool $force = false): bool
    {
        $item = ListBarItem::key($key)->first();

        if(!$item) {
            return false;
        }

        // handle deletion of roles linked to this item
        if(!$force) {
            $hasRoles = RolItem::where('IdListItem', $item->IdListItem)->exists();
            if ($hasRoles) {
                throw new \Exception("Error: cannot delete item '{$key}' because it is linked to roles.");
            }
        }else {
            RolItem::where('IdListItem', $item->IdListItem)->delete();
        }

        return $item->delete();
    }
}
