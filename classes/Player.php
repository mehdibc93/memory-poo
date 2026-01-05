<?php
// classes/Player.php
class Player {
    private ?int $id;
    private string $username;
    private ?string $displayName;

    public function __construct(?int $id, string $username, ?string $displayName = null) {
        $this->id = $id;
        $this->username = $username;
        $this->displayName = $displayName ?? $username;
    }

    public function getId(): ?int { return $this->id; }
    public function getUsername(): string { return $this->username; }
    public function getDisplayName(): string { return $this->displayName; }
}
