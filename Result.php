<?php
// Same questions array (must match index.php)
include 'index.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $score = 0;
    $total = count($questions);
    $userAnswers = $_POST['answers'];

    echo "<h2>Quiz Result</h2>";

    foreach ($questions as $number => $q) {

        $correct = $q['answer'];
        $userAnswer = $userAnswers[$number];

        if ($userAnswer == $correct) {
            $score++;
            echo "<p>Q$number: Correct ✅</p>";
        } else {
            echo "<p>Q$number: Wrong ❌ (Correct Answer: $correct)</p>";
        }
    }

    echo "<h3>Your Score: $score / $total</h3>";

    $percentage = ($score / $total) * 100;

    if ($percentage >= 80) {
        echo "<h3>Excellent Performance! 🎉</h3>";
    } elseif ($percentage >= 50) {
        echo "<h3>Good Job 👍</h3>";
    } else {
        echo "<h3>Keep Practicing 💪</h3>";
    }
}
?>
