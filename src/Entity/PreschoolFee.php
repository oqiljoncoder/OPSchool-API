<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Put;
use App\Controller\GetPreschoolFeeAction;
use App\Repository\PreschoolFeeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PreschoolFeeRepository::class)]
#[ApiResource(
    operations:[
        new Get(),
        new GetCollection(
            controller: GetPreschoolFeeAction::class,
            name: 'getSchoolFee',
        ),
        new Post(
            uriTemplate: 'school-fees',
            security: "is_granted('ROLE_ADMIN')"
        ),
        new Delete(
            security: "is_granted('ROLE_ADMIN')"
        ),
        new Put(
            security: "is_granted('ROLE_ADMIN')"
        )
    ]
)]
class PreschoolFee
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $monthly = null;

    #[ORM\Column]
    private ?int $yearly = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMonthly(): ?int
    {
        return $this->monthly;
    }

    public function setMonthly(int $monthly): static
    {
        $this->monthly = $monthly;

        return $this;
    }

    public function getYearly(): ?int
    {
        return $this->yearly;
    }

    public function setYearly(int $yearly): static
    {
        $this->yearly = $yearly;

        return $this;
    }
}
