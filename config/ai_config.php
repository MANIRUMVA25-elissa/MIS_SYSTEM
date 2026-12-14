
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| MIS SYSTEM PRO - OpenAI Configuration
|--------------------------------------------------------------------------
| The API key is read from the Windows environment.
| Never put the secret key directly in this file.
*/

define('OPENAI_MODEL', 'gpt-6.3-astra');

function getOpenAIKey(): string
{
    $key = getenv('OPENAI_API_KEY');

    return is_string($key) ? trim($key) : '';
}
