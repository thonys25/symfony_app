<?php

namespace App\Entity;

use App\Repository\PostRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PostRepository::class)]
class Post
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(groups: ['post:item'])]
    private ?int $id = null;

    #[Assert\NotBlank(allowNull: false, normalizer: 'trim', message: "Это поле обязательно для заполнения")]
    #[Assert\Length(min: 3, max: 255, minMessage: "Минимальная длина 3 символа", maxMessage: "Максимальная длина 255 символов")]
    #[ORM\Column(length: 255)]
    #[Groups(groups: ['post:item'])]
    private ?string $title = null;

    #[Assert\NotBlank(allowNull: true, normalizer: 'trim')]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(groups: ['post:item'])]
    private ?string $description = null;

    #[Assert\NotBlank(allowNull: true, normalizer: 'trim')]
    #[ORM\Column(type: Types::TEXT)]
    #[Groups(groups: ['post:item'])]
    private ?string $content = null;

    #[Assert\Type(type: \DateTimeImmutable::class)]
    #[ORM\Column(nullable: true)]
    #[Groups(groups: ['post:item'])]
    private ?\DateTimeImmutable $publishedAt = null;

    #[Assert\NotNull]
    #[Assert\Type(type: 'integer')]
    #[ORM\Column(type: Types::SMALLINT)]
    #[Groups(groups: ['post:item'])]
    private ?int $status = null;

    #[ORM\ManyToOne(inversedBy: 'posts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(groups: ['post:item'])]
    private ?Category $category = null;

    /**
     * @var Collection<int, Tag>
     */
    #[ORM\ManyToMany(targetEntity: Tag::class, inversedBy: 'posts')]
    #[Groups(groups: ['post:item'])]
    private Collection $tags;

    public function __construct()
    {
        $this->tags = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getPublishedAt(): ?\DateTimeImmutable
    {
        return $this->publishedAt;
    }

    public function setPublishedAt(?\DateTimeImmutable $publishedAt): static
    {
        $this->publishedAt = $publishedAt;

        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(int $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }

    /**
     * @return Collection<int, Tag>
     */
    public function getTags(): Collection
    {
        return $this->tags;
    }

    public function addTag(Tag $tag): static
    {
        if (!$this->tags->contains($tag)) {
            $this->tags->add($tag);
        }

        return $this;
    }

    public function removeTag(Tag $tag): static
    {
        $this->tags->removeElement($tag);

        return $this;
    }

    public function toggleTag (Tag $tag): static {
        if($this->tags->contains($tag)) {
            $this->removeTag($tag);
        }else{
            $this->addTag($tag);
        }
        return $this;
    }
}
