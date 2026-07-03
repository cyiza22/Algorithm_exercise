<?php

function ScholarshipEligibility($academicScore, $attendance, $communityServiceHours)
{
    // Cap community service hours at 100
    $communityServiceScore = min($communityServiceHours, 100);

    $finalScore =
        ($academicScore * 0.60) +
        ($attendance * 0.25) +
        ($communityServiceScore * 0.15);

    $eligible = $finalScore >= 80 ? "Eligible" : "Not Eligible";

    return [
        'score' => round($finalScore, 2),
        'status' => $eligible
    ];
}

//use case
$result = ScholarshipEligibility(85, 90, 80);

echo "Scholarship Score: {$result['score']}\n";
echo "Status: {$result['status']}\n";