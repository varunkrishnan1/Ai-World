<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $prompt = $_POST['prompt'];

    // Your OpenAI API integration to generate image based on $prompt
    // Example: Replace this with your actual API call or image generation logic
    $apiKey = 'your openai api key here';
    $url = 'https://api.openai.com/v1/images/generations';

    $data = [
        'prompt' => $prompt,
        'n' => 1,
        'size' => '256x256'
    ];

    $options = [
        'http' => [
            'header'  => "Content-type: application/json\r\n" .
                         "Authorization: Bearer $apiKey\r\n",
            'method'  => 'POST',
            'content' => json_encode($data),
        ],
    ];

    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);

    if ($result === FALSE) {
        echo json_encode(['error' => 'Error generating image']);
        exit();
    }

    $responseData = json_decode($result, true);

    if (isset($responseData['data'][0]['url'])) {
        $imageUrl = $responseData['data'][0]['url'];

        // Download the image and save to 'images' folder
        $imageContents = file_get_contents($imageUrl);
        $fileName = 'image_' . time() . '.png'; // Generate unique filename
        $filePath = 'images/' . $fileName;

        $saveResult = file_put_contents($filePath, $imageContents);

        if ($saveResult !== false) {
            echo json_encode(['imageUrl' => $imageUrl, 'filename' => $fileName]);
        } else {
            echo json_encode(['error' => 'Failed to save image']);
        }
    } else {
        echo json_encode(['error' => 'No image URL found in response']);
    }
}
