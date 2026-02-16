<?php

namespace App\Dto\User;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateUserDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Email]
        public readonly ?string $email,

        #[Assert\NotBlank]
        #[Assert\Length(min: 8)]
        public readonly ?string $password,

        #[Assert\NotBlank]
        #[Assert\Length(min: 2)]
        public readonly ?string $firstName,

        #[Assert\NotBlank]
        #[Assert\Length(min: 2)]
        public readonly ?string $lastName,
    ) {}
}