<?php
namespace src\contracts;

interface LLMInterface
{

    public function explainCode(string $code);    
}