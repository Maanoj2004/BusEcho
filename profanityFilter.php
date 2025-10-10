<?php
function checkProfanityWithAI($text) {
    $apiKey = getenv("HF_API_KEY");
    $model = "unitary/toxic-bert"; // Toxicity model

    $url = "https://api-inference.huggingface.co/models/" . $model;

    $headers = [
        "Authorization: Bearer " . $apiKey,
        "Content-Type: application/json"
    ];

    $data = ["inputs" => $text];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        error_log("HuggingFace API error: " . curl_error($ch));
        curl_close($ch);
        return null;
    }

    curl_close($ch);

    $json = json_decode($response, true);

    if (!is_array($json)) {
        return null;
    }

   if (!is_array($json) || !isset($json[0]) || !is_array($json[0])) {
        error_log("Unexpected API response: " . $response);
        return null;
    }

    foreach ($json[0] as $labelData) {
        if (isset($labelData["label"], $labelData["score"]) &&
            $labelData["label"] === "toxic" &&
            $labelData["score"] > 0.7) {
            return true; // 🚨 Block toxic review
        }
    }
    return false;
}

?>
