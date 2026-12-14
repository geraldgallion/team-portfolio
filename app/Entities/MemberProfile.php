<?php

namespace App\Entities;

class MemberProfile
{
    private string $name;
    private string $role;
    private string $bio;
    private array $skills;
    private string $photo;

    public function __construct(string $name, string $role, string $bio, array $skills, string $photo = '')
    {
        $this->name   = $name;
        $this->role   = $role;
        $this->bio    = $bio;
        $this->skills = $skills;
        $this->photo  = $photo;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function getBio(): string
    {
        return $this->bio;
    }

    public function setBio(string $bio): void
    {
        $this->bio = $bio;
    }

    public function getSkills(): array
    {
        return $this->skills;
    }

    public function setSkills(array $skills): void
    {
        $this->skills = $skills;
    }

    public function getPhoto(): string
    {
        return $this->photo;
    }

    public function setPhoto(string $photo): void
    {
        $this->photo = $photo;
    }
}