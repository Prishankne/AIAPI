<?php
namespace src\services;
use src\contracts\LLMInterface;


class LLMService
{
    private LLMInterface $llm;

    public function __construct(LLMInterface $llm)
    {
        $this->llm = $llm;
    }

    public function explainOptimized(string $code): array
    {
       
        $explainedCode=$this->llm->explainCode(trim($code));
        $highlightCode=$this->highlightCode(trim($code));

        $_SESSION['history'][]=[
                                'code'=>$code,
                                'explained'=>$explainedCode,
                                'highlightCode'=>$highlightCode
                                ];

        return ['explained'=>$explainedCode, 'highlightCode'=>$highlightCode];
    }

    private function highlightCode(string $code): array
    {
            $lines = explode("\n", $code);
            $highlights = [];


            foreach ($lines as $i => $line) {
            if (str_contains($line, 'function')) {
            $highlights[] = "Function detected: " . trim($line);
            }
            if (str_contains($line, 'for') || str_contains($line, 'while')) {
            $highlights[] = "Loop detected: " . trim($line);
            }
            if (str_contains($line, 'if')) {
            $highlights[] = "Condition detected: " . trim($line);
            }
            }


            return $highlights;
    }
}