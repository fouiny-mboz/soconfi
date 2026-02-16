<?php

namespace App\Dto\User;

final class ListUserDto
{
    /** @param UserResponseDto[] $items */
    public function __construct(public array $items) {}
}
