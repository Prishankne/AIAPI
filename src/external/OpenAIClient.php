<?php
namespace src\external;
use src\contracts\LLMInterface;


class OpenAIClient implements LLMInterface
{
    private string $apiKey;
    private string $url;
    private string $model;

    public function __construct(string $apiKey,string $url,string $model)
    {
        $this->apiKey = $apiKey;
        $this->url = $url;
        $this->model = $model;

    }

    public function apiCall($prompt)
    {
         $data = [
            "model" => $this->model,
            "messages" => $prompt,
            'max_tokens'=>500
        ];

        $ch = curl_init($this->url);

        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $this->apiKey,
            "anthropic-version: 2023-06-01"
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);$response = curl_exec($ch);

        if ($response === false) {
            die('Curl error: ' . curl_error($ch));
        }
        curl_close($ch);

        $result = json_decode($response, true);
        return $result["choises"][0]["message"][0]["content"] ?? "No response";

    }

    public function explainCode($code)
    {
        
        $prompt = "Explain code.  '{$code}'";
       
        return $this->apiCall($prompt);
      
    }

}