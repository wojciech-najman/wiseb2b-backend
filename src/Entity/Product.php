<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use App\Support\Utils\MoneyFormatter;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Money\Currency;
use Money\Money;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Positive;
use Symfony\Component\Validator\Constraints\Valid;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[UniqueEntity('externalId')]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[NotBlank]
    #[Positive]
    #[ORM\Column(nullable: true)]
    private ?int $externalId = null;

    #[NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $category = null;

    #[NotBlank]
    #[Positive]
    #[ORM\Column]
    private ?int $priceGross = null;

    #[NotBlank]
    #[Choice(choices: ['PLN'], message: 'Please select a valid currency.')]
    #[ORM\Column(length: 3)]
    private ?string $currency = null;

    #[ORM\Column]
    private DateTimeImmutable $createdAt;

    #[NotBlank]
    #[Valid]
    #[ORM\ManyToOne(inversedBy: 'products')]
    private ?DiscountRule $discount = null;

    public function __construct()
    {
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getExternalId(): ?int
    {
        return $this->externalId;
    }

    public function setExternalId(?int $externalId): static
    {
        $this->externalId = $externalId;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getPriceGross(): ?int
    {
        return $this->priceGross;
    }

    public function getFormattedPriceGross(): ?string
    {
        return $this->priceGross ? MoneyFormatter::format(new Money($this->priceGross, new Currency($this->currency))) : null;
    }

    public function setPriceGross(int $priceGross): static
    {
        $this->priceGross = $priceGross;

        return $this;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(string $currency): static
    {
        $this->currency = $currency;

        return $this;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getDiscount(): ?DiscountRule
    {
        return $this->discount;
    }

    public function setDiscount(?DiscountRule $discount): static
    {
        $this->discount = $discount;

        return $this;
    }
}
