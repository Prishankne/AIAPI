<?php 
session_start();
require 'bootstrap.php';


use src\factory\LLMFactory;
use src\services\LLMService;


$config=require __DIR__ . '/config/config.php';

$response=null;

if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD']=='POST')
{

    $code=$_POST['code'];
    $LLMClient=LLMFactory::create($config['llm']);
    $llmservice=new LLMService($LLMClient);
    $response=$llmservice->explainOptimized($code);
}


include 'public/home.php';
?>