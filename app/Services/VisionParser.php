<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use OpenAI;

class VisionParser
{
    protected $client;
    protected $imageManager;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY', 'mock'));
        $this->imageManager = new ImageManager(new Driver());
    }

    public function compressImage(string $path): string
    {
        // Compress down to max 1200px width/height and 70% quality to save tokens/bandwidth
        $image = $this->imageManager->read($path);
        
        $image->scaleDown(1200, 1200);
        
        $compressedPath = $path . '_compressed.jpg';
        $image->toJpeg(70)->save($compressedPath);
        
        return $compressedPath;
    }

    public function parseReceipt(string $imagePath): array
    {
        if (env('OPENAI_API_KEY', 'mock') === 'mock') {
            return [
                'vendor' => 'Mock Coffee Shop',
                'date' => '2026-07-29',
                'total' => 15.50,
                'items' => [
                    ['description' => 'Latte', 'price' => 5.50],
                    ['description' => 'Sandwich', 'price' => 10.00],
                ]
            ];
        }

        $base64Image = base64_encode(file_get_contents($imagePath));

        $prompt = "You are a highly accurate invoice parser. Extract the 'vendor', 'date' (YYYY-MM-DD), 'total' (float), " .
                  "and 'items' (array of objects with 'description' and 'price'). Return ONLY valid JSON.";

        try {
            $result = $this->client->chat()->create([
                'model' => 'gpt-4-vision-preview', // Or gpt-4o
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => $prompt],
                            [
                                'type' => 'image_url',
                                'image_url' => [
                                    'url' => "data:image/jpeg;base64,{$base64Image}",
                                    'detail' => 'low'
                                ]
                            ]
                        ]
                    ]
                ],
                'max_tokens' => 500,
            ]);

            // Clean up possible markdown fences
            $jsonResponse = str_replace(['```json', '```'], '', $result->choices[0]->message->content);
            return json_decode(trim($jsonResponse), true);
            
        } catch (\Exception $e) {
            throw new \Exception("Vision AI failed: " . $e->getMessage());
        }
    }
}
