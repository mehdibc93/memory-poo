<?php
// classes/Game.php
require_once __DIR__ . '/../classes/Card.php';

class Game {
    private array $deck = []; // Card[]
    private int $pairs;
    private int $moves = 0;
    private int $matches = 0;
    private int $startTime;
    private ?int $endTime = null;

    public function __construct(int $pairs = 6) {
        $this->pairs = max(3, min(12, $pairs));
        $this->init();
    }

    private function init() {
        // Build deck with pairs of images (image filenames or identifiers)
        $images = $this->getAvailableImages();
        shuffle($images);
        $images = array_slice($images, 0, $this->pairs);

        $cards = [];
        $id = 0;
        foreach ($images as $img) {
            $cards[] = new Card($id++, $img);
            $cards[] = new Card($id++, $img);
        }
        shuffle($cards);
        $this->deck = $cards;
        $this->moves = 0;
        $this->matches = 0;
        $this->startTime = time();
    }

    private function getAvailableImages(): array {
        // If you have card_images table, pull from DB; otherwise use images folder
        $folder = __DIR__ . '/../public/assets/images/cards';
        if (is_dir($folder)) {
            $files = array_values(array_filter(scandir($folder), function($f) use($folder) {
                return !in_array($f, ['.', '..']) && preg_match('/\.(png|jpg|jpeg|gif)$/i', $f);
            }));
            return $files;
        }
        // fallback: simple emojis
        return ['🍎','🍌','🍇','🍓','🍍','🍑','🍒','🥝','🍉','🍋','🥭','🍐'];
    }

    public function getDeck(): array {
        return $this->deck;
    }

    public function flipCard(int $cardId): ?Card {
        foreach ($this->deck as $card) {
            if ($card->getId() === $cardId) {
                $card->flip();
                return $card;
            }
        }
        return null;
    }

    public function tryMatch(int $id1, int $id2): bool {
        $c1 = null; $c2 = null;
        foreach ($this->deck as $card) {
            if ($card->getId() === $id1) $c1 = $card;
            if ($card->getId() === $id2) $c2 = $card;
        }
        if (!$c1 || !$c2) return false;
        $this->moves++;
        if ($c1->getImage() === $c2->getImage()) {
            $c1->setMatched(true);
            $c2->setMatched(true);
            $this->matches++;
            if ($this->matches === $this->pairs) {
                $this->endTime = time();
            }
            return true;
        } else {
            // flip back after client delay
            $c1->flip();
            $c2->flip();
            return false;
        }
    }

    public function getMoves(): int { return $this->moves; }
    public function getTimeElapsed(): int {
        return ($this->endTime ?? time()) - $this->startTime;
    }
    public function isFinished(): bool {
        return $this->matches === $this->pairs;
    }

    // Serialize minimal deck for JSON
    public function serializeDeck(): array {
        return array_map(function(Card $c){
            return [
                'id' => $c->getId(),
                'image' => $c->getImage(),
                'flipped' => $c->isFlipped(),
                'matched' => $c->isMatched()
            ];
        }, $this->deck);
    }
}
