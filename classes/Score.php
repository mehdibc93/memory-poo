<?php
// classes/Score.php
class Score {
    private int $userId;
    private int $score;
    private int $timeSeconds;
    private int $pairsCount;

    public function __construct(int $userId, int $score, int $timeSeconds, int $pairsCount) {
        $this->userId = $userId;
        $this->score = $score;
        $this->timeSeconds = $timeSeconds;
        $this->pairsCount = $pairsCount;
    }

    public function save(PDO $pdo) {
        $stmt = $pdo->prepare("INSERT INTO scores (user_id, score, time_seconds, pairs_count) VALUES (:uid, :score, :time, :pairs)");
        $stmt->execute([
            ':uid' => $this->userId,
            ':score' => $this->score,
            ':time' => $this->timeSeconds,
            ':pairs' => $this->pairsCount
        ]);
        return $pdo->lastInsertId();
    }
}
