<?php

namespace App\Enums;

enum Permissions: string
{
    // Users
    case VIEW_USERS   = 'view users';
    case CREATE_USERS = 'create users';
    case EDIT_USERS   = 'edit users';
    case DELETE_USERS = 'delete users';

    // Roles
    case VIEW_ROLES   = 'view roles';
    case CREATE_ROLES = 'create roles';
    case EDIT_ROLES   = 'edit roles';
    case DELETE_ROLES = 'delete roles';

    // Permissions
    case VIEW_PERMISSIONS   = 'view permissions';
    case CREATE_PERMISSIONS = 'create permissions';
    case EDIT_PERMISSIONS   = 'edit permissions';
    case DELETE_PERMISSIONS = 'delete permissions';

    // Articles
    case VIEW_ARTICLES   = 'view articles';
    case CREATE_ARTICLES = 'create articles';
    case EDIT_ARTICLES   = 'edit articles';
    case DELETE_ARTICLES = 'delete articles';

    /**
     * Helper to get all string values for seeding or validation.
     * * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}