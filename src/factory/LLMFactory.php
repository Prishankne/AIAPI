<?php
namespace src\factory;
use src\contracts\LLMInterface;
use src\external\OpenAIClient;


class LLMFactory
{

   public static function create($config):LLMInterface
   {

        switch($config['provider'])
        {
            case 'claude':  return new OpenAIClient($config['api_key'],$config['llm_url'],$config['model']);
            default : throw new \Exception('unsupported LLM provider');
        }

   }

}