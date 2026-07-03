<?php

function calculatePerformanceRating($tasksCompleted, $attendance, $customerSatisfaction)
{
    $finalScore =
        ($tasksCompleted * 0.50) +
        ($attendance * 0.20) +
        ($customerSatisfaction * 0.30);

    if ($finalScore >= 90) {
        $rating = "Excellent";
    } elseif ($finalScore >= 75) {
        $rating = "Good";
    } elseif ($finalScore >= 60) {
        $rating = "Average";
    } else {
        $rating = "Needs Improvement";
    }

    return [
        'score' => round($finalScore, 2),
        'rating' => $rating
    ];
}

//use case
$result = calculatePerformanceRating(90, 85, 95);

echo "Performance Score: {$result['score']}\n";
echo "Rating: {$result['rating']}\n";