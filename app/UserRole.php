<?php

namespace App;

enum UserRole: string
{
    case ADMIN = 'admin';
    case MANAGER = 'manager';
    case USER = 'user';

    /**
     * Get all available roles.
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get role label for display.
     */
    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Administrator',
            self::MANAGER => 'Project Manager',
            self::USER => 'Team Member',
        };
    }

    /**
     * Check if role has admin privileges.
     */
    public function isAdmin(): bool
    {
        return $this === self::ADMIN;
    }

    /**
     * Check if role has manager privileges.
     */
    public function isManager(): bool
    {
        return $this === self::MANAGER;
    }

    /**
     * Check if role is regular user.
     */
    public function isUser(): bool
    {
        return $this === self::USER;
    }

    /**
     * Check if role can manage projects.
     */
    public function canManageProjects(): bool
    {
        return $this === self::ADMIN || $this === self::MANAGER;
    }

    /**
     * Check if role can manage users.
     */
    public function canManageUsers(): bool
    {
        return $this === self::ADMIN;
    }
}
