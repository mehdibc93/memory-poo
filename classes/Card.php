<?php
// classes/Card.php
class Card {
    private int $id;
    private string $image;
    private bool $flipped = false;
    private bool $matched = false;

    public function __construct(int $id, string $image) {
        $this->id = $id;
        $this->image = $image;
    }

    public function getId(): int { return $this->id; }
    public function getImage(): string { return $this->image; }
    public function isFlipped(): bool { return $this->flipped; }
    public function isMatched(): bool { return $this->matched; }

    public function flip(): void { $this->flipped = !$this->flipped; }
    public function setMatched(bool $v = true): void { $this->matched = $v; }
}
